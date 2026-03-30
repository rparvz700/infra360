<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockStatus;

class StockStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'name'        => 'New Stock',
                'slug'        => StockStatus::NEW_STOCK,
                'color'       => '#00d4ff',
                'description' => 'Brand new, never deployed asset waiting to be assigned.',
                'is_system'   => true,
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'name'        => 'User End',
                'slug'        => StockStatus::USER_END,
                'color'       => '#00e5a0',
                'description' => 'Currently deployed and assigned to a user.',
                'is_system'   => true,
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Vendor End',
                'slug'        => StockStatus::VENDOR_END,
                'color'       => '#ff9a3c',
                'description' => 'Sent to vendor for repair, maintenance or evaluation.',
                'is_system'   => true,
                'is_active'   => true,
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Reuse Stock',
                'slug'        => StockStatus::REUSE_STOCK,
                'color'       => '#ffd166',
                'description' => 'Returned from a user, cleaned and ready for re-assignment.',
                'is_system'   => true,
                'is_active'   => true,
                'sort_order'  => 4,
            ],
            [
                'name'        => 'In Repair',
                'slug'        => StockStatus::REPAIR,
                'color'       => '#ff4d6d',
                'description' => 'Currently undergoing repair in-house.',
                'is_system'   => true,
                'is_active'   => true,
                'sort_order'  => 5,
            ],
            // Non-system extras
            [
                'name'        => 'Retired',
                'slug'        => 'retired',
                'color'       => '#6B7280',
                'description' => 'End-of-life. No longer in service.',
                'is_system'   => false,
                'is_active'   => true,
                'sort_order'  => 6,
            ],
            [
                'name'        => 'Lost / Stolen',
                'slug'        => 'lost-stolen',
                'color'       => '#a78bfa',
                'description' => 'Asset reported missing or stolen.',
                'is_system'   => false,
                'is_active'   => true,
                'sort_order'  => 7,
            ],
        ];

        foreach ($statuses as $data) {
            StockStatus::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $this->command->info('✓ Stock statuses seeded ('.count($statuses).').');
    }
}
