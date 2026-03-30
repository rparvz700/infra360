<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permissions ────────────────────────────────────────────────
        $permissions = [
            // Assets
            'assets.view',
            'assets.create',
            'assets.edit',
            'assets.delete',
            'assets.import',
            'assets.export',
            'assets.assign',
            'assets.return',
            'assets.transfer',

            // Categories
            'categories.view',
            'categories.create',
            'categories.edit',
            'categories.delete',

            // Attributes
            'attributes.view',
            'attributes.create',
            'attributes.edit',
            'attributes.delete',

            // Stock Statuses
            'stock-statuses.view',
            'stock-statuses.create',
            'stock-statuses.edit',
            'stock-statuses.delete',

            // Vendors
            'vendors.view',
            'vendors.create',
            'vendors.edit',
            'vendors.delete',

            // Locations
            'locations.view',
            'locations.create',
            'locations.edit',
            'locations.delete',

            // Users
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.toggle-active',

            // Audit log
            'audit-log.view',

            // Settings
            'settings.view',
            'settings.edit',

            // User portal (own assets/tickets)
            'portal.view',
            'tickets.create',
            'tickets.view-own',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ── Roles ──────────────────────────────────────────────────────

        // Super Admin — gets every permission automatically via Gate::before
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // IT Admin — full access except settings
        $itAdmin = Role::firstOrCreate(['name' => 'it-admin', 'guard_name' => 'web']);
        $itAdmin->syncPermissions([
            'assets.view','assets.create','assets.edit','assets.delete',
            'assets.import','assets.export','assets.assign','assets.return','assets.transfer',
            'categories.view','categories.create','categories.edit','categories.delete',
            'attributes.view','attributes.create','attributes.edit','attributes.delete',
            'stock-statuses.view','stock-statuses.create','stock-statuses.edit','stock-statuses.delete',
            'vendors.view','vendors.create','vendors.edit','vendors.delete',
            'locations.view','locations.create','locations.edit','locations.delete',
            'users.view','users.create','users.edit','users.delete','users.toggle-active',
            'audit-log.view',
            'portal.view','tickets.create','tickets.view-own',
        ]);

        // IT Technician — can manage assets/assignments but not users/settings
        $itTech = Role::firstOrCreate(['name' => 'it-technician', 'guard_name' => 'web']);
        $itTech->syncPermissions([
            'assets.view','assets.create','assets.edit',
            'assets.export','assets.assign','assets.return','assets.transfer',
            'categories.view',
            'attributes.view',
            'stock-statuses.view',
            'vendors.view',
            'locations.view',
            'users.view',
            'audit-log.view',
            'portal.view','tickets.create','tickets.view-own',
        ]);

        // General User — own portal only
        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user->syncPermissions([
            'portal.view',
            'tickets.create',
            'tickets.view-own',
        ]);

        $this->command->info('✓ Roles & permissions seeded.');
        $this->command->table(
            ['Role', 'Permissions'],
            [
                ['super-admin',   'All permissions'],
                ['it-admin',      implode(', ', $itAdmin->permissions->pluck('name')->take(5)->toArray()).' …'],
                ['it-technician', implode(', ', $itTech->permissions->pluck('name')->take(5)->toArray()).' …'],
                ['user',          'portal.view, tickets.create, tickets.view-own'],
            ]
        );
    }
}
