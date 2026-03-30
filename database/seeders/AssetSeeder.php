<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\StockStatus;
use App\Models\Vendor;
use App\Models\Location;
use App\Models\User;
use App\Services\AssetService;
use App\Services\AssignmentService;
use Carbon\Carbon;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $assetService      = app(AssetService::class);
        $assignmentService = app(AssignmentService::class);

        // Resolve statuses
        $newStock   = StockStatus::where('slug', StockStatus::NEW_STOCK)->first();
        $userEnd    = StockStatus::where('slug', StockStatus::USER_END)->first();
        $reuseStock = StockStatus::where('slug', StockStatus::REUSE_STOCK)->first();
        $repair     = StockStatus::where('slug', StockStatus::REPAIR)->first();

        // Resolve categories
        $laptopCat   = AssetCategory::where('name', 'Laptops')->first();
        $desktopCat  = AssetCategory::where('name', 'Desktops')->first();
        $phoneCat    = AssetCategory::where('name', 'Smartphones')->first();
        $monitorCat  = AssetCategory::where('name', 'Monitors')->first();
        $switchCat   = AssetCategory::where('name', 'Switches')->first();
        $tabletCat   = AssetCategory::where('name', 'Tablets')->first();
        $serverCat   = AssetCategory::where('name', 'Rack Servers')->first();
        $softwareCat = AssetCategory::where('name', 'Software & Licenses')->first();

        // Resolve vendors
        $dell      = Vendor::where('slug', 'dell-technologies')->first();
        $apple     = Vendor::where('slug', 'apple-inc')->first();
        $lenovo    = Vendor::where('slug', 'lenovo')->first();
        $hp        = Vendor::where('slug', 'hp-inc')->first();
        $cisco     = Vendor::where('slug', 'cisco-systems')->first();
        $microsoft = Vendor::where('slug', 'microsoft')->first();

        // Resolve locations
        $itRoom  = Location::where('name', 'IT Room')->first();
        $eng     = Location::where('name', 'Engineering')->first();
        $finance = Location::where('name', 'Finance')->first();
        $exec    = Location::where('name', 'Executive Suite')->first();
        $storage = Location::where('name', 'Storage')->first();
        $remote  = Location::where('name', 'Remote / WFH')->first();
        $srvrm   = Location::where('name', 'Server Room')->first();

        // Resolve users
        $carol  = User::where('email', 'carol.singh@assetflow.test')->first()
                  ?? User::where('email', 'user@assetflow.test')->first();
        $david  = User::where('email', 'david.lee@assetflow.test')->first();
        $emma   = User::where('email', 'emma.wilson@assetflow.test')->first();
        $frank  = User::where('email', 'frank.obrien@assetflow.test')->first();
        $grace  = User::where('email', 'grace.kim@assetflow.test')->first();
        $admin  = User::where('email', 'itadmin@assetflow.test')->first();

        // ── Helper: Create + optionally assign ────────────────────────
        $make = function (array $data, ?User $assignTo = null) use ($assetService, $assignmentService) {
            $attributes = $data['attributes'] ?? [];
            unset($data['attributes']);

            $asset = $assetService->create($data, random_int(1, 8)); // random tag for uniqueness

            if ($attributes) {
                $asset->syncAttributeValues($attributes);
            }

            if ($assignTo) {
                $assignmentService->assign($asset, $assignTo->id, rand(1, 8), "Initial assignment to {$assignTo->name} during seeding.");
            }

            return $asset;
        };

        // ─────────────────────────────────────────────────────────────
        // LAPTOPS
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'Dell Latitude 5540',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $eng?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'Latitude 5540',
            'serial_number'   => 'DLL-5540-001',
            'purchase_date'   => Carbon::parse('2023-06-15'),
            'purchase_cost'   => 1249.00,
            'warranty_expiry' => Carbon::parse('2026-06-15'),
            'attributes'      => ['RAM' => '16', 'Storage' => '512', 'Processor' => 'Intel Core i7-1365U', 'Operating System' => 'Windows 11', 'Screen Size' => '15.6', 'Condition' => 'Excellent'],
        ], $carol);

        $make([
            'name'            => 'Dell Latitude 5540 #2',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $finance?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'Latitude 5540',
            'serial_number'   => 'DLL-5540-002',
            'purchase_date'   => Carbon::parse('2023-06-15'),
            'purchase_cost'   => 1249.00,
            'warranty_expiry' => Carbon::parse('2026-06-15'),
            'attributes'      => ['RAM' => '16', 'Storage' => '512', 'Processor' => 'Intel Core i7-1365U', 'Operating System' => 'Windows 11', 'Condition' => 'Good'],
        ], $david);

        $make([
            'name'            => 'Apple MacBook Pro 14"',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $apple?->id,
            'location_id'     => $remote?->id,
            'manufacturer'    => 'Apple',
            'model'           => 'MacBook Pro 14-inch (M3)',
            'serial_number'   => 'FVTG2LL/A',
            'purchase_date'   => Carbon::parse('2024-01-10'),
            'purchase_cost'   => 1999.00,
            'warranty_expiry' => Carbon::parse('2025-01-10'),
            'attributes'      => ['RAM' => '18', 'Storage' => '512', 'Processor' => 'Apple M3 Pro', 'Operating System' => 'macOS Sonoma', 'Screen Size' => '14.2', 'Condition' => 'Excellent'],
        ], $emma);

        $make([
            'name'            => 'Apple MacBook Pro 16"',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $apple?->id,
            'location_id'     => $exec?->id,
            'manufacturer'    => 'Apple',
            'model'           => 'MacBook Pro 16-inch (M3 Max)',
            'serial_number'   => 'FVTG3LL/A',
            'purchase_date'   => Carbon::parse('2024-02-01'),
            'purchase_cost'   => 3499.00,
            'warranty_expiry' => Carbon::parse('2025-02-01'),
            'attributes'      => ['RAM' => '36', 'Storage' => '1024', 'Processor' => 'Apple M3 Max', 'Operating System' => 'macOS Sonoma', 'Screen Size' => '16.2', 'Condition' => 'Excellent'],
        ], $frank);

        $make([
            'name'            => 'Lenovo ThinkPad X1 Carbon',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $lenovo?->id,
            'location_id'     => $remote?->id,
            'manufacturer'    => 'Lenovo',
            'model'           => 'ThinkPad X1 Carbon Gen 11',
            'serial_number'   => 'LNV-X1C-001',
            'purchase_date'   => Carbon::parse('2023-09-01'),
            'purchase_cost'   => 1599.00,
            'warranty_expiry' => Carbon::parse('2026-09-01'),
            'attributes'      => ['RAM' => '32', 'Storage' => '1024', 'Processor' => 'Intel Core i7-1365U', 'Operating System' => 'Ubuntu 22.04', 'Screen Size' => '14', 'Condition' => 'Good'],
        ], $grace);

        // Spare / new stock laptops
        $make([
            'name'            => 'Dell Latitude 5540 (Spare)',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $newStock?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $storage?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'Latitude 5540',
            'serial_number'   => 'DLL-5540-003',
            'purchase_date'   => Carbon::parse('2024-03-01'),
            'purchase_cost'   => 1199.00,
            'warranty_expiry' => Carbon::parse('2027-03-01'),
            'attributes'      => ['RAM' => '16', 'Storage' => '256', 'Processor' => 'Intel Core i5-1345U', 'Operating System' => 'Windows 11', 'Condition' => 'Excellent'],
        ]);

        $make([
            'name'            => 'HP EliteBook 840 G10',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $reuseStock?->id,
            'vendor_id'       => $hp?->id,
            'location_id'     => $itRoom?->id,
            'manufacturer'    => 'HP',
            'model'           => 'EliteBook 840 G10',
            'serial_number'   => 'HP-840G10-001',
            'purchase_date'   => Carbon::parse('2022-04-10'),
            'purchase_cost'   => 1099.00,
            'warranty_expiry' => Carbon::parse('2025-04-10'),
            'attributes'      => ['RAM' => '16', 'Storage' => '512', 'Processor' => 'Intel Core i5-1345U', 'Operating System' => 'Windows 11', 'Condition' => 'Fair'],
        ]);

        $make([
            'name'            => 'Dell Latitude 5530 (In Repair)',
            'category_id'     => $laptopCat?->id,
            'stock_status_id' => $repair?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $itRoom?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'Latitude 5530',
            'serial_number'   => 'DLL-5530-001',
            'purchase_date'   => Carbon::parse('2022-01-20'),
            'purchase_cost'   => 1050.00,
            'warranty_expiry' => Carbon::parse('2024-01-20'), // expired
            'notes'           => 'Screen hinge broken. Awaiting replacement part from Dell.',
            'attributes'      => ['RAM' => '8', 'Storage' => '256', 'Processor' => 'Intel Core i5-1235U', 'Operating System' => 'Windows 10', 'Condition' => 'Poor'],
        ]);

        // ─────────────────────────────────────────────────────────────
        // SMARTPHONES
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'iPhone 15 Pro — Carol Singh',
            'category_id'     => $phoneCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $apple?->id,
            'location_id'     => $eng?->id,
            'manufacturer'    => 'Apple',
            'model'           => 'iPhone 15 Pro',
            'serial_number'   => 'APPPH-001',
            'purchase_date'   => Carbon::parse('2023-10-15'),
            'purchase_cost'   => 999.00,
            'warranty_expiry' => Carbon::parse('2024-10-15'),
            'attributes'      => ['Storage' => '256', 'OS' => 'iOS 17', 'MDM Enrolled' => '1'],
        ], $carol);

        $make([
            'name'            => 'iPhone 15 — David Lee',
            'category_id'     => $phoneCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $apple?->id,
            'location_id'     => $finance?->id,
            'manufacturer'    => 'Apple',
            'model'           => 'iPhone 15',
            'serial_number'   => 'APPPH-002',
            'purchase_date'   => Carbon::parse('2023-10-15'),
            'purchase_cost'   => 799.00,
            'warranty_expiry' => Carbon::parse('2024-10-15'),
            'attributes'      => ['Storage' => '128', 'OS' => 'iOS 17', 'MDM Enrolled' => '1'],
        ], $david);

        $make([
            'name'            => 'Samsung Galaxy S24 Ultra',
            'category_id'     => $phoneCat?->id,
            'stock_status_id' => $newStock?->id,
            'vendor_id'       => null,
            'location_id'     => $storage?->id,
            'manufacturer'    => 'Samsung',
            'model'           => 'Galaxy S24 Ultra',
            'serial_number'   => 'SAM-S24U-001',
            'purchase_date'   => Carbon::parse('2024-04-01'),
            'purchase_cost'   => 1299.00,
            'warranty_expiry' => Carbon::parse('2026-04-01'),
            'attributes'      => ['Storage' => '512', 'OS' => 'Android 14', 'MDM Enrolled' => '0'],
        ]);

        // ─────────────────────────────────────────────────────────────
        // MONITORS
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'Dell U2723D UltraSharp',
            'category_id'     => $monitorCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $eng?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'U2723D',
            'serial_number'   => 'DLMON-001',
            'purchase_date'   => Carbon::parse('2023-07-01'),
            'purchase_cost'   => 599.00,
            'warranty_expiry' => Carbon::parse('2026-07-01'),
            'attributes'      => ['Screen Size' => '27', 'Resolution' => '2560x1440 (QHD)', 'Panel Type' => 'IPS', 'Refresh Rate' => '60'],
        ], $carol);

        $make([
            'name'            => 'LG 27UK850-W 4K',
            'category_id'     => $monitorCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => null,
            'location_id'     => $exec?->id,
            'manufacturer'    => 'LG',
            'model'           => '27UK850-W',
            'serial_number'   => 'LGMON-001',
            'purchase_date'   => Carbon::parse('2022-11-01'),
            'purchase_cost'   => 449.00,
            'warranty_expiry' => Carbon::parse('2025-11-01'),
            'attributes'      => ['Screen Size' => '27', 'Resolution' => '3840x2160 (4K)', 'Panel Type' => 'IPS', 'Refresh Rate' => '60'],
        ], $frank);

        $make([
            'name'            => 'Dell P2422H (Spare)',
            'category_id'     => $monitorCat?->id,
            'stock_status_id' => $reuseStock?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $storage?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'P2422H',
            'serial_number'   => 'DLMON-002',
            'purchase_date'   => Carbon::parse('2021-03-01'),
            'purchase_cost'   => 229.00,
            'warranty_expiry' => Carbon::parse('2024-03-01'),
            'attributes'      => ['Screen Size' => '24', 'Resolution' => '1920x1080 (FHD)', 'Panel Type' => 'IPS', 'Refresh Rate' => '60'],
        ]);

        // ─────────────────────────────────────────────────────────────
        // NETWORKING
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'Cisco Catalyst 9200 48-Port',
            'category_id'     => $switchCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $cisco?->id,
            'location_id'     => $itRoom?->id,
            'manufacturer'    => 'Cisco',
            'model'           => 'Catalyst 9200L-48P-4G',
            'serial_number'   => 'CSC-SW-001',
            'purchase_date'   => Carbon::parse('2022-08-10'),
            'purchase_cost'   => 4200.00,
            'warranty_expiry' => Carbon::parse('2027-08-10'),
            'attributes'      => ['Ports' => '48', 'Speed' => '1Gbps', 'Managed' => '1', 'VLAN Support' => '1', 'IP Address' => '10.0.0.2'],
        ]);

        $make([
            'name'            => 'Cisco Catalyst 9200 48-Port (Branch)',
            'category_id'     => $switchCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $cisco?->id,
            'location_id'     => Location::where('name', 'IT Closet')->first()?->id,
            'manufacturer'    => 'Cisco',
            'model'           => 'Catalyst 9200L-48P-4G',
            'serial_number'   => 'CSC-SW-002',
            'purchase_date'   => Carbon::parse('2022-08-10'),
            'purchase_cost'   => 4200.00,
            'warranty_expiry' => Carbon::parse('2027-08-10'),
            'attributes'      => ['Ports' => '48', 'Speed' => '1Gbps', 'Managed' => '1', 'VLAN Support' => '1', 'IP Address' => '10.1.0.2'],
        ]);

        // ─────────────────────────────────────────────────────────────
        // SERVERS
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'Dell PowerEdge R750',
            'category_id'     => $serverCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $srvrm?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'PowerEdge R750',
            'serial_number'   => 'DLLSRV-001',
            'purchase_date'   => Carbon::parse('2022-05-01'),
            'purchase_cost'   => 12500.00,
            'warranty_expiry' => Carbon::parse('2027-05-01'),
            'notes'           => 'Primary production application server. Rack Unit 12.',
            'attributes'      => ['RAM' => '256', 'Storage' => '8', 'CPU Sockets' => '2', 'RAID Config' => 'RAID 10', 'iDRAC IP' => '10.0.0.10', 'OS' => 'Ubuntu 22.04', 'Rack Unit' => 'U12'],
        ]);

        $make([
            'name'            => 'Dell PowerEdge R750 (Backup)',
            'category_id'     => $serverCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $srvrm?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'PowerEdge R750',
            'serial_number'   => 'DLLSRV-002',
            'purchase_date'   => Carbon::parse('2022-05-01'),
            'purchase_cost'   => 12500.00,
            'warranty_expiry' => Carbon::parse('2027-05-01'),
            'notes'           => 'Backup/DR server. Rack Unit 14.',
            'attributes'      => ['RAM' => '128', 'Storage' => '4', 'CPU Sockets' => '2', 'RAID Config' => 'RAID 5', 'iDRAC IP' => '10.0.0.11', 'OS' => 'Ubuntu 22.04', 'Rack Unit' => 'U14'],
        ]);

        // ─────────────────────────────────────────────────────────────
        // SOFTWARE
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'Microsoft 365 Business Premium',
            'category_id'     => $softwareCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $microsoft?->id,
            'location_id'     => null,
            'manufacturer'    => 'Microsoft',
            'model'           => 'M365 Business Premium',
            'serial_number'   => null,
            'purchase_date'   => Carbon::parse('2024-01-01'),
            'purchase_cost'   => 2160.00,
            'notes'           => 'Annual subscription. Covers 30 seats.',
            'attributes'      => ['License Key' => 'M365-XXXX-XXXX-XXXX', 'License Type' => 'Subscription', 'Seats' => '30', 'Expiry Date' => '2025-01-01', 'Version' => '2024'],
        ]);

        $make([
            'name'            => 'Adobe Creative Cloud (All Apps)',
            'category_id'     => $softwareCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => null,
            'location_id'     => null,
            'manufacturer'    => 'Adobe',
            'model'           => 'Creative Cloud All Apps',
            'serial_number'   => null,
            'purchase_date'   => Carbon::parse('2024-04-01'),
            'purchase_cost'   => 599.88,
            'notes'           => 'Annual subscription for Design team. 3 seats.',
            'attributes'      => ['License Type' => 'Subscription', 'Seats' => '3', 'Expiry Date' => '2025-04-01'],
        ], $emma);

        // ─────────────────────────────────────────────────────────────
        // TABLETS
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'iPad Pro 12.9"',
            'category_id'     => $tabletCat?->id,
            'stock_status_id' => $userEnd?->id,
            'vendor_id'       => $apple?->id,
            'location_id'     => $exec?->id,
            'manufacturer'    => 'Apple',
            'model'           => 'iPad Pro 12.9-inch (M2)',
            'serial_number'   => 'APPTAB-001',
            'purchase_date'   => Carbon::parse('2023-12-01'),
            'purchase_cost'   => 1099.00,
            'warranty_expiry' => Carbon::parse('2025-12-01'),
            'attributes'      => ['Storage' => '256', 'OS' => 'iPadOS 17', 'Cellular' => '1'],
        ], $frank);

        // ─────────────────────────────────────────────────────────────
        // DESKTOPS
        // ─────────────────────────────────────────────────────────────
        $make([
            'name'            => 'Dell OptiPlex 7010',
            'category_id'     => $desktopCat?->id,
            'stock_status_id' => $newStock?->id,
            'vendor_id'       => $dell?->id,
            'location_id'     => $storage?->id,
            'manufacturer'    => 'Dell',
            'model'           => 'OptiPlex 7010 SFF',
            'serial_number'   => 'DLLDT-001',
            'purchase_date'   => Carbon::parse('2024-04-10'),
            'purchase_cost'   => 799.00,
            'warranty_expiry' => Carbon::parse('2027-04-10'),
            'attributes'      => ['RAM' => '16', 'Storage' => '512', 'Processor' => 'Intel Core i5-13500', 'Operating System' => 'Windows 11', 'Form Factor' => 'Mini PC'],
        ]);

        $this->command->info('✓ Assets seeded.');
    }
}
