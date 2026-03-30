<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssetCategory;
use App\Models\CategoryAttribute;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        // ── Computers ─────────────────────────────────────────────────
        $computers = $this->cat('Computers', null, 'CPU-', '#3b82f6', 'cpu');

            $laptops = $this->cat('Laptops', $computers, 'LAP-', '#3b82f6', 'laptop');
            $this->attrs($laptops, [
                ['RAM',             'number', 'GB',  true,  true],
                ['Storage',         'number', 'GB',  true,  true],
                ['Processor',       'text',   null,  true,  true],
                ['Operating System','select', null,  true,  true, ['Windows 11','Windows 10','macOS Sonoma','macOS Ventura','Ubuntu 22.04','Ubuntu 20.04']],
                ['Screen Size',     'number', 'inch',false, false],
                ['Battery Cycle',   'number', null,  false, false],
                ['Condition',       'select', null,  false, true,  ['Excellent','Good','Fair','Poor']],
            ]);

            $desktops = $this->cat('Desktops', $computers, 'DSK-', '#6366f1', 'monitor');
            $this->attrs($desktops, [
                ['RAM',             'number', 'GB',  true,  true],
                ['Storage',         'number', 'GB',  true,  true],
                ['Processor',       'text',   null,  true,  true],
                ['Operating System','select', null,  true,  true, ['Windows 11','Windows 10','Ubuntu 22.04']],
                ['Form Factor',     'select', null,  false, false, ['Tower','Mini PC','All-in-One']],
            ]);

            $workstations = $this->cat('Workstations', $computers, 'WST-', '#8b5cf6', 'cpu');
            $this->attrs($workstations, [
                ['RAM',         'number', 'GB',  true,  true],
                ['Storage',     'number', 'TB',  true,  false],
                ['GPU',         'text',   null,  false, true],
                ['CPU Cores',   'number', null,  false, false],
            ]);

        // ── Mobile Devices ────────────────────────────────────────────
        $mobile = $this->cat('Mobile Devices', null, 'MOB-', '#ec4899', 'smartphone');

            $phones = $this->cat('Smartphones', $mobile, 'PHN-', '#ec4899', 'smartphone');
            $this->attrs($phones, [
                ['Storage',     'number', 'GB',  true,  true],
                ['OS',          'select', null,  true,  true, ['iOS 17','iOS 16','Android 14','Android 13']],
                ['IMEI',        'text',   null,  false, false],
                ['SIM Number',  'text',   null,  false, false],
                ['MDM Enrolled','boolean',null,  false, true],
            ]);

            $tablets = $this->cat('Tablets', $mobile, 'TAB-', '#f59e0b', 'tablet');
            $this->attrs($tablets, [
                ['Storage',     'number', 'GB',  true,  true],
                ['OS',          'select', null,  true,  true, ['iPadOS 17','iPadOS 16','Android 14']],
                ['Cellular',    'boolean',null,  false, true],
            ]);

        // ── Networking ────────────────────────────────────────────────
        $network = $this->cat('Networking', null, 'NET-', '#14b8a6', 'wifi');

            $switches = $this->cat('Switches', $network, 'SWT-', '#14b8a6', 'network');
            $this->attrs($switches, [
                ['Ports',       'number', null,  true,  true],
                ['Speed',       'select', null,  true,  true, ['100Mbps','1Gbps','10Gbps','25Gbps','40Gbps']],
                ['Managed',     'boolean',null,  false, true],
                ['VLAN Support','boolean',null,  false, false],
                ['IP Address',  'text',   null,  false, true],
            ]);

            $routers = $this->cat('Routers', $network, 'RTR-', '#0d9488', 'network');
            $this->attrs($routers, [
                ['IP Address',  'text',   null,  false, true],
                ['WAN Speed',   'number', 'Gbps',false, false],
                ['Firmware',    'text',   null,  false, false],
            ]);

            $aps = $this->cat('Access Points', $network, 'WAP-', '#0891b2', 'wifi');
            $this->attrs($aps, [
                ['SSID',        'text',   null,  false, true],
                ['Standard',    'select', null,  true,  true, ['WiFi 4 (802.11n)','WiFi 5 (802.11ac)','WiFi 6 (802.11ax)','WiFi 6E']],
                ['IP Address',  'text',   null,  false, true],
                ['Band',        'select', null,  false, false, ['2.4GHz','5GHz','Dual-band','Tri-band']],
            ]);

        // ── Peripherals ───────────────────────────────────────────────
        $periph = $this->cat('Peripherals', null, 'PRP-', '#6b7280', 'keyboard');

            $monitors = $this->cat('Monitors', $periph, 'MON-', '#475569', 'monitor');
            $this->attrs($monitors, [
                ['Screen Size', 'number', 'inch',true,  true],
                ['Resolution',  'select', null,  true,  true, ['1920x1080 (FHD)','2560x1440 (QHD)','3840x2160 (4K)','5120x2880 (5K)']],
                ['Panel Type',  'select', null,  false, false, ['IPS','VA','TN','OLED']],
                ['Refresh Rate','number', 'Hz',  false, false],
                ['Connection',  'multiselect',null,false,false, ['HDMI','DisplayPort','USB-C','DVI','VGA']],
            ]);

            $this->cat('Keyboards',  $periph, 'KBD-', '#6b7280', 'keyboard');
            $this->cat('Mice',       $periph, 'MSE-', '#6b7280', 'mouse');
            $this->cat('Headsets',   $periph, 'HST-', '#6b7280', 'headphones');
            $this->cat('Webcams',    $periph, 'CAM-', '#6b7280', 'camera');
            $this->cat('Docking Stations', $periph, 'DOC-', '#6b7280', 'monitor');

        // ── Servers & Storage ─────────────────────────────────────────
        $servers = $this->cat('Servers & Storage', null, 'SRV-', '#f97316', 'server');

            $rack = $this->cat('Rack Servers', $servers, 'RSV-', '#f97316', 'server');
            $this->attrs($rack, [
                ['RAM',         'number', 'GB',  true,  true],
                ['Storage',     'number', 'TB',  true,  true],
                ['CPU Sockets', 'number', null,  false, false],
                ['RAID Config', 'text',   null,  false, false],
                ['iDRAC IP',    'text',   null,  false, false],
                ['OS',          'text',   null,  false, true],
                ['Rack Unit',   'text',   null,  false, true],
            ]);

            $nas = $this->cat('NAS / Storage', $servers, 'NAS-', '#ea580c', 'hard-drive');
            $this->attrs($nas, [
                ['Capacity',    'number', 'TB',  true,  true],
                ['RAID Level',  'select', null,  false, true, ['RAID 0','RAID 1','RAID 5','RAID 6','RAID 10','JBOD']],
                ['IP Address',  'text',   null,  false, true],
            ]);

        // ── Software / Licenses ───────────────────────────────────────
        $software = $this->cat('Software & Licenses', null, 'SFT-', '#a78bfa', 'shield');
        $this->attrs($software, [
            ['License Key',     'text',   null,  true,  false],
            ['License Type',    'select', null,  true,  true,  ['Perpetual','Subscription','Volume','OEM']],
            ['Seats',           'number', null,  false, true],
            ['Expiry Date',     'date',   null,  false, true],
            ['Version',         'text',   null,  false, true],
            ['Vendor Contact',  'email',  null,  false, false],
        ]);

        // ── Printers & Scanners ───────────────────────────────────────
        $printing = $this->cat('Printers & Scanners', null, 'PRT-', '#84cc16', 'printer');
        $this->attrs($printing, [
            ['Type',            'select', null,  true,  true, ['Laser','Inkjet','Thermal','Dot Matrix','Scanner','MFP']],
            ['IP Address',      'text',   null,  false, true],
            ['Page Count',      'number', null,  false, false],
            ['Color',           'boolean',null,  false, true],
            ['Network',         'boolean',null,  false, true],
        ]);

        // ── Other ─────────────────────────────────────────────────────
        $this->cat('Other Equipment', null, 'OTH-', '#9ca3af', 'package');

        $this->command->info('✓ Asset categories seeded.');
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function cat(
        string  $name,
        ?AssetCategory $parent,
        string  $prefix,
        string  $color,
        string  $icon
    ): AssetCategory {
        return AssetCategory::create([
            'name'             => $name,
            'parent_id'        => $parent?->id,
            'asset_tag_prefix' => $prefix,
            'color'            => $color,
            'icon'             => $icon,
            'is_active'        => true,
        ]);
    }

    /**
     * @param array<array{0:string,1:string,2:string|null,3:bool,4:bool,5?:array<string>}> $attrs
     */
    private function attrs(AssetCategory $cat, array $attrs): void
    {
        foreach ($attrs as $i => $a) {
            [$name, $type, $unit, $required, $searchable, $options] = array_pad($a, 6, null);

            CategoryAttribute::create([
                'category_id'   => $cat->id,
                'name'          => $name,
                'type'          => $type,
                'unit'          => $unit,
                'is_required'   => $required,
                'is_searchable' => $searchable,
                'show_in_list'  => $searchable, // show searchable attrs in list
                'options'       => $options,
                'sort_order'    => $i + 1,
            ]);
        }
    }
}
