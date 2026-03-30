<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AssetsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private array $filters = []) {}

    // ── Query ──────────────────────────────────────────────────────────────────

    public function query()
    {
        return Asset::with(['category', 'stockStatus', 'vendor', 'location', 'assignedUser'])
            ->when($this->filters['search'] ?? null, fn ($q, $s) =>
                $q->where(fn ($sq) =>
                    $sq->where('name', 'like', "%{$s}%")
                       ->orWhere('asset_tag', 'like', "%{$s}%")
                       ->orWhere('serial_number', 'like', "%{$s}%")
                )
            )
            ->when($this->filters['category_id'] ?? null, fn ($q, $v) => $q->where('category_id', $v))
            ->when($this->filters['status_id']   ?? null, fn ($q, $v) => $q->where('stock_status_id', $v))
            ->when($this->filters['location_id'] ?? null, fn ($q, $v) => $q->where('location_id', $v))
            ->when($this->filters['vendor_id']   ?? null, fn ($q, $v) => $q->where('vendor_id', $v))
            ->when(($this->filters['assigned'] ?? null) === 'yes', fn ($q) => $q->assigned())
            ->when(($this->filters['assigned'] ?? null) === 'no',  fn ($q) => $q->unassigned())
            ->orderBy('asset_tag');
    }

    // ── Sheet title ────────────────────────────────────────────────────────────

    public function title(): string
    {
        return 'Assets ' . now()->format('Y-m-d');
    }

    // ── Column headings ────────────────────────────────────────────────────────

    public function headings(): array
    {
        return [
            'PR Number',
            'Category',
            'Name',
            'Asset Tag',
            'Notes',
            'Stock Status',
            'Vendor',
            'Serial Number',
            'Purchase Order Number',
            'Work Completion Certificate Number',
            'Manufacturer',
            'Model',
            'Location',
            'Assigned To',
            'Purchase Date',
            'Purchase Cost',
            'Invoice Number',
            'Warranty Expiry',
            'EOL Date',
            'Expected Lifespan',
            'Active',
            'Created At',
        ];
    }

    // ── Row mapping ────────────────────────────────────────────────────────────

    public function map($asset): array
    {
        return [

            $asset->purchase_requisition_number,
            //requestor user
            //parent asset
            //item code
            $asset->category?->name,
            $asset->name,
            $asset->asset_tag,
            $asset->notes,
            //recieve date
            $asset->stockStatus?->name,
            //delivery date....?
            //return date....?
            $asset->vendor?->name,
            $asset->serial_number,
            $asset->purchase_order_number,
            $asset->work_completion_certificate_number,
            $asset->manufacturer,
            $asset->model,
            $asset->location?->full_path,
            $asset->assignedUser?->name,
            $asset->purchase_date?->format('Y-m-d'),
            $asset->purchase_cost,
            $asset->invoice_number,
            $asset->warranty_expiry?->format('Y-m-d'),
            $asset->eol_date?->format('Y-m-d'),
            $asset->expected_lifespan,
            $asset->is_active ? 'Yes' : 'No',
            $asset->created_at->format('Y-m-d H:i'),
            //attachment
        ];
    }

    // ── Styling ────────────────────────────────────────────────────────────────

    public function styles(Worksheet $sheet): array
    {
        // Header row style
        return [
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size'  => 11,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0F1629'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'bottom' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                        'color'       => ['rgb' => '00D4FF'],
                    ],
                ],
            ],
        ];
    }
}