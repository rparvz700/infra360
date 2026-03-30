<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('  ┌─────────────────────────────────────────┐');
        $this->command->info('  │   AssetFlow — Database Seeder           │');
        $this->command->info('  └─────────────────────────────────────────┘');
        $this->command->info('');

        $this->call([
            RolesAndPermissionsSeeder::class, // 1. Roles first — users need them
            SettingsSeeder::class,            // 2. App settings
            StockStatusSeeder::class,         // 3. Statuses — assets need them
            LocationSeeder::class,            // 4. Locations — users + assets need them
            VendorSeeder::class,              // 5. Vendors — assets need them
            AssetCategorySeeder::class,       // 6. Categories + attributes — assets need them
            UserSeeder::class,                // 7. Users with roles
            AssetSeeder::class,               // 8. Assets with assignments (needs everything above)
        ]);

        $this->command->info('');
        $this->command->info('  ✅  All done! Login with any of these accounts:');
        $this->command->info('');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['super-admin',   'superadmin@assetflow.test',  'password'],
                ['it-admin',      'itadmin@assetflow.test',     'password'],
                ['it-technician', 'technician@assetflow.test',  'password'],
                ['user',          'user@assetflow.test',        'password'],
            ]
        );
        $this->command->info('');
    }
}
