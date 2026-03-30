<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Location;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Grab some locations for assignment
        $itRoom   = Location::where('name', 'IT Room')->first();
        $eng      = Location::where('name', 'Engineering')->first();
        $finance  = Location::where('name', 'Finance')->first();
        $exec     = Location::where('name', 'Executive Suite')->first();
        $remote   = Location::where('name', 'Remote / WFH')->first();

        $accounts = [
            // ── Super Admin ───────────────────────────────────────────
            [
                'name'        => 'Super Admin',
                'email'       => 'superadmin@assetflow.test',
                'password'    => 'password',
                'role'        => 'super-admin',
                'department'  => 'IT',
                'job_title'   => 'System Administrator',
                'phone'       => '+1 555 000 0001',
                'location_id' => $itRoom?->id,
                'is_active'   => true,
            ],

            // ── IT Admin ──────────────────────────────────────────────
            [
                'name'        => 'Alice Carter',
                'email'       => 'itadmin@assetflow.test',
                'password'    => 'password',
                'role'        => 'it-admin',
                'department'  => 'IT',
                'job_title'   => 'IT Manager',
                'phone'       => '+1 555 000 0002',
                'location_id' => $itRoom?->id,
                'is_active'   => true,
            ],

            // ── IT Technician ─────────────────────────────────────────
            [
                'name'        => 'Bob Martinez',
                'email'       => 'technician@assetflow.test',
                'password'    => 'password',
                'role'        => 'it-technician',
                'department'  => 'IT',
                'job_title'   => 'IT Support Technician',
                'phone'       => '+1 555 000 0003',
                'location_id' => $itRoom?->id,
                'is_active'   => true,
            ],

            // ── General Users ─────────────────────────────────────────
            [
                'name'        => 'Carol Singh',
                'email'       => 'user@assetflow.test',
                'password'    => 'password',
                'role'        => 'user',
                'department'  => 'Engineering',
                'job_title'   => 'Senior Software Engineer',
                'phone'       => '+1 555 000 0004',
                'location_id' => $eng?->id,
                'is_active'   => true,
            ],
            [
                'name'        => 'David Lee',
                'email'       => 'david.lee@assetflow.test',
                'password'    => 'password',
                'role'        => 'user',
                'department'  => 'Finance',
                'job_title'   => 'Finance Analyst',
                'phone'       => '+1 555 000 0005',
                'location_id' => $finance?->id,
                'is_active'   => true,
            ],
            [
                'name'        => 'Emma Wilson',
                'email'       => 'emma.wilson@assetflow.test',
                'password'    => 'password',
                'role'        => 'user',
                'department'  => 'Design',
                'job_title'   => 'Product Designer',
                'phone'       => '+1 555 000 0006',
                'location_id' => $remote?->id,
                'is_active'   => true,
            ],
            [
                'name'        => 'Frank O\'Brien',
                'email'       => 'frank.obrien@assetflow.test',
                'password'    => 'password',
                'role'        => 'user',
                'department'  => 'Executive',
                'job_title'   => 'Chief Executive Officer',
                'phone'       => '+1 555 000 0007',
                'location_id' => $exec?->id,
                'is_active'   => true,
            ],
            [
                'name'        => 'Grace Kim',
                'email'       => 'grace.kim@assetflow.test',
                'password'    => 'password',
                'role'        => 'user',
                'department'  => 'Engineering',
                'job_title'   => 'DevOps Engineer',
                'phone'       => '+1 555 000 0008',
                'location_id' => $remote?->id,
                'is_active'   => true,
            ],
        ];

        foreach ($accounts as $data) {
            $role = $data['role'];
            unset($data['role']);
            $data['password']           = Hash::make($data['password']);
            $data['email_verified_at']  = now();

            $user = User::updateOrCreate(['email' => $data['email']], $data);
            $user->syncRoles([$role]);
        }

        $this->command->info('✓ Users seeded.');
        $this->command->newLine();
        $this->command->line('  <fg=cyan>Login credentials (all passwords: <fg=yellow>password</>):</>');
        $this->command->newLine();
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['super-admin',   'superadmin@assetflow.test',  'password'],
                ['it-admin',      'itadmin@assetflow.test',     'password'],
                ['it-technician', 'technician@assetflow.test',  'password'],
                ['user',          'user@assetflow.test',        'password'],
            ]
        );
    }
}
