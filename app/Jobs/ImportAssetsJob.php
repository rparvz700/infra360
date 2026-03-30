<?php

namespace App\Jobs;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\ImportLog;
use App\Models\Location;
use App\Models\StockStatus;
use App\Models\User;
use App\Models\Vendor;
use App\Services\AssetService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportAssetsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;  // 10 min for large files
    public int $tries   = 1;    // don't retry — partial imports are messy

    public function __construct(private ImportLog $log) {}

    // ── Handle ─────────────────────────────────────────────────────────────────

    public function handle(AssetService $assetService): void
    {
        $this->log->update(['status' => 'processing', 'started_at' => now()]);

        try {
            $rows = $this->parseFile();
        } catch (\Throwable $e) {
            $this->log->update([
                'status'       => 'failed',
                'completed_at' => now(),
                'errors'       => [['row' => 0, 'message' => 'Could not read file: ' . $e->getMessage()]],
            ]);
            return;
        }
 
        $options        = $this->log->options ?? [];
        $updateExisting = (bool) ($options['update_existing'] ?? false);
        $skipErrors     = (bool) ($options['skip_errors']     ?? true);

        $total    = count($rows);
        $imported = 0;
        $failed   = 0;
        $skipped  = 0;
        $errors   = [];

        $this->log->update(['total_rows' => $total]);

        // Pre-load lookup maps to avoid N+1 queries
        $categories = AssetCategory::active()->get()->keyBy(fn ($c) => strtolower($c->name))->union(
            AssetCategory::active()->get()->keyBy('id')
        );
        $statuses   = StockStatus::active()->get()->keyBy(fn ($s) => strtolower($s->name))->union(
            StockStatus::active()->get()->keyBy('id')
        );
        $vendors    = Vendor::active()->get()->keyBy(fn ($v) => strtolower($v->name))->union(
            Vendor::active()->get()->keyBy('id')
        );
        $locations  = Location::active()->get()->keyBy(fn ($l) => strtolower($l->name))->union(
            Location::active()->get()->keyBy('id')
        );
        $users      = User::active()->get()->keyBy(fn ($u) => strtolower($u->email))->union(
            User::active()->get()->keyBy('id')
        );

        foreach ($rows as $index => $row) {
            $rowNum = $index + 2; // spreadsheet row (1 = header)

            try {
                $data = $this->mapRow($row, $categories, $statuses, $vendors, $locations, $users);

                // Validate required fields
                if (empty($data['name'])) {
                    throw new \RuntimeException('Column "name" is required.');
                }
                if (empty($data['category_id'])) {
                    throw new \RuntimeException('Column "category" could not be resolved to a known category.');
                }
                if (empty($data['stock_status_id'])) {
                    throw new \RuntimeException('Column "stock_status" could not be resolved to a known status.');
                }

                // Update existing by asset_tag
                if ($updateExisting && ! empty($data['asset_tag'])) {
                    $existing = Asset::where('asset_tag', $data['asset_tag'])->first();
                    if ($existing) {
                        $assetService->update($existing, $data, $this->log->user_id);
                        $imported++;
                        // Flush progress every 10 rows
                        if ($imported % 10 === 0) {
                            $this->log->update(['imported_rows' => $imported, 'failed_rows' => $failed]);
                        }
                        continue;
                    }
                }

                $assetService->create($data, $this->log->user_id);
                $imported++;

                if ($imported % 10 === 0) {
                    $this->log->update(['imported_rows' => $imported, 'failed_rows' => $failed]);
                }

            } catch (\Throwable $e) {
                $failed++;
                $errors[] = ['row' => $rowNum, 'message' => $e->getMessage()];

                if (! $skipErrors) {
                    break;
                }
            }
        }

        $this->log->update([
            'status'        => $failed > 0 && $imported === 0 ? 'failed' : 'completed',
            'total_rows'    => $total,
            'imported_rows' => $imported,
            'failed_rows'   => $failed,
            'skipped_rows'  => $skipped,
            'errors'        => $errors,
            'completed_at'  => now(),
        ]);

        // Clean up the uploaded file
        Storage::disk('local')->delete($this->log->file_path);
    }

    // ── Parse uploaded file into array of assoc rows ────────────────────────────

    private function parseFile(): array
    {
        $path     = Storage::disk('local')->path($this->log->file_path);
        $ext      = strtolower(pathinfo($this->log->file_name, PATHINFO_EXTENSION));

        if ($ext === 'csv') {
            return $this->parseCsv($path);
        }

        // xlsx / xls via PhpSpreadsheet (pulled in by maatwebsite/excel)
        return $this->parseExcel($path);
    }

    private function parseCsv(string $path): array
    {
        $rows    = [];
        $headers = null;

        if (($handle = fopen($path, 'r')) === false) {
            throw new \RuntimeException('Cannot open CSV file.');
        }

        while (($line = fgetcsv($handle)) !== false) {
            if ($headers === null) {
                $headers = array_map('trim', $line);
                continue;
            }
            // Pad short rows to header length
            while (count($line) < count($headers)) {
                $line[] = '';
            }
            $rows[] = array_combine($headers, array_map('trim', $line));
        }

        fclose($handle);
        return $rows;
    }

    private function parseExcel(string $path): array
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        $sheet       = $spreadsheet->getActiveSheet();
        $data        = $sheet->toArray(null, true, true, false);

        if (empty($data)) return [];

        $headers = array_map('trim', array_shift($data));
        $rows    = [];

        foreach ($data as $line) {
            // Skip entirely empty rows
            if (empty(array_filter($line, fn ($v) => $v !== null && $v !== ''))) {
                continue;
            }
            while (count($line) < count($headers)) {
                $line[] = '';
            }
            $rows[] = array_combine($headers, array_map(fn ($v) => trim((string) $v), $line));
        }

        return $rows;
    }

    // ── Map a raw CSV row to Asset fillable fields ──────────────────────────────

    private function mapRow(array $row,$categories, $statuses, $vendors, $locations, $users): array {
        $mapping = $this->log->column_mapping ?? [];
        
        // Allow custom column name aliases via column_mapping option
        $get = function (string $field) use ($row, $mapping): string {
            $col = $mapping[$field] ?? $field;
            return trim((string) ($row[$col] ?? $row[$field] ?? ''));
        };

        // Resolve FK by name (case-insensitive) or numeric ID
        $resolve = function ($value, $collection) {
            if ($value === '') return null;
            $key = is_numeric($value) ? (int) $value : strtolower($value);
            return $collection->get($key)?->id;
        };
        //dd($resolve($get('category_id'), $categories));
        return [
            'name'                  => $get('name'),
            'asset_tag'             => $get('asset_tag') ?: null,
            'serial_number'         => $get('serial_number') ?: null,
            'manufacturer'          => $get('manufacturer') ?: null,
            'model'                 => $get('model') ?: null,
            'notes'                 => $get('notes') ?: null,
            'purchase_date'         => $this->parseDate($get('purchase_date')),
            'purchase_cost'         => $this->parseDecimal($get('purchase_cost')),
            'purchase_order_number' => $get('purchase_order_number') ?: null,
            'purchase_requisition_number' => $get('purchase_requisition_number') ?: null,
            'work_completion_certificate_number' => $get('work_completion_certificate_number') ?: null,
            'invoice_number'        => $get('invoice_number') ?: null,
            'warranty_expiry'       => $this->parseDate($get('warranty_expiry')),
            'eol_date'              => $this->parseDate($get('eol_date')),
            'expected_lifespan'     => $this->parseInt($get('expected_lifespan')),
            'is_active'             => true,
            'category_id'           => $resolve($get('category'), $categories),
            'stock_status_id'       => $resolve($get('stock_status'), $statuses),
            'vendor_id'             => $resolve($get('vendor'), $vendors),
            'location_id'           => $resolve($get('location'), $locations),
            'assigned_to'           => $resolve($get('assigned_to'), $users),
        ];
    }

    // ── Value helpers ──────────────────────────────────────────────────────────

    private function parseDate(string $value): ?string
    {
        if ($value === '') return null;
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function parseDecimal(string $value): ?float
    {
        if ($value === '') return null;
        $cleaned = preg_replace('/[^\d.]/', '', $value);
        return is_numeric($cleaned) ? (float) $cleaned : null;
    }

    private function parseInt(string $value): ?int
    {
        if ($value === '') return null;
        return is_numeric($value) ? (int) $value : null;
    }

    // ── On failure ─────────────────────────────────────────────────────────────

    public function failed(\Throwable $e): void
    {
        $this->log->update([
            'status'       => 'failed',
            'completed_at' => now(),
            'errors'       => [['row' => 0, 'message' => 'Job crashed: ' . $e->getMessage()]],
        ]);
    }
}