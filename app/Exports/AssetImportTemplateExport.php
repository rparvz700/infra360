<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AssetImportTemplateExport implements FromArray, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    // ── Sheet title ────────────────────────────────────────────────────────────

    public function title(): string
    {
        return 'Asset Import Template';
    }

    // ── Column headings ────────────────────────────────────────────────────────

    public function headings(): array
    {
        return [
            'name',                  // A — Required
            'category',              // B — Required (name or ID)
            'stock_status',          // C — Required (name or ID)
            'serial_number',         // D
            'asset_tag',             // E — auto-generated if blank
            'manufacturer',          // F
            'model',                 // G
            'purchase_date',         // H — YYYY-MM-DD
            'purchase_cost',         // I
            'purchase_order_number', // J
            'purchase_requisition_number', // K
            'work_completion_certificate_number', // L
            'invoice_number',        // M
            'warranty_expiry',       // N — YYYY-MM-DD
            'eol_date',              // O — YYYY-MM-DD
            'expected_lifespan',     // P — years
            'vendor',                // Q — name or ID
            'location',              // R — name or ID
            'assigned_to',           // S — user email or ID
            'notes',                 // T
        ];
    }

    // ── One example row ────────────────────────────────────────────────────────

    public function array(): array
    {
        return [
            [
                'Dell Latitude 5530',   // name
                'Laptops',               // category
                'New Stock',            // stock_status
                'SN-EXAMPLE-001',       // serial_number
                '',                     // asset_tag (blank = auto)
                'Dell',                 // manufacturer
                'Latitude 5530',        // model
                '2024-01-15',           // purchase_date
                '1299.99',              // purchase_cost
                'PO-2024-001',          // purchase_order_number
                'PR-2024-001',          // purchase_requisition_number
                'WCC-2024-001',         // work_completion_certificate_number
                'INV-2024-001',         // invoice_number
                '2027-01-15',           // warranty_expiry
                '2029-01-15',           // eol_date
                '5',                    // expected_lifespan
                'Dell Technologies',    // vendor
                'HQ - Floor 2',         // location
                'user@company.com',     // assigned_to
                'Example import row',   // notes
            ],
        ];
    }

    // ── Styling ────────────────────────────────────────────────────────────────

    public function styles(Worksheet $sheet): void
    {
        $lastCol = 'R';

        // Header row — dark background, cyan text
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => '00D4FF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0F1629'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_MEDIUM,
                    'color'       => ['rgb' => '00D4FF'],
                ],
            ],
        ]);

        // Required columns (A, B, C) — accent top border indicator
        foreach (['A', 'B', 'C'] as $col) {
            $sheet->getStyle("{$col}1")->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '003344'],
                ],
                'borders' => [
                    'top' => [
                        'borderStyle' => Border::BORDER_THICK,
                        'color'       => ['rgb' => 'FF4D6D'],
                    ],
                ],
            ]);
        }

        // Example data row — subtle highlight
        $sheet->getStyle("A2:{$lastCol}2")->applyFromArray([
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '161D35'],
            ],
            'font' => [
                'color' => ['rgb' => '8899BB'],
                'italic' => true,
            ],
        ]);

        // Row height
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(2)->setRowHeight(22);
    }

    // ── Column widths ──────────────────────────────────────────────────────────

    public function columnWidths(): array
    {
        return [
            'A' => 30,  // name
            'B' => 20,  // category
            'C' => 20,  // stock_status
            'D' => 22,  // serial_number
            'E' => 16,  // asset_tag
            'F' => 18,  // manufacturer
            'G' => 20,  // model
            'H' => 16,  // purchase_date
            'I' => 16,  // purchase_cost
            'J' => 20,  // purchase_order_number
            'K' => 20,  // purchase_requisition_number
            'L' => 20,  // work_completion_certificate_number
            'M' => 20,  // invoice_number
            'N' => 16,  // warranty_expiry
            'O' => 14,  // eol_date
            'P' => 20,  // expected_lifespan
            'Q' => 22,  // vendor
            'R' => 24,  // location
            'S' => 28,  // assigned_to
            'T' => 36,  // notes
        ];
    }
}