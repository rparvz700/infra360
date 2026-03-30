<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // ── Head Office ────────────────────────────────────────────────
        $hq = Location::create([
            'name'      => 'Head Office',
            'type'      => 'building',
            'address'   => '1 Tech Park, Innovation Drive',
            'is_active' => true,
        ]);

        $floor1 = Location::create(['name' => 'Floor 1', 'type' => 'floor', 'parent_id' => $hq->id, 'is_active' => true]);
        $floor2 = Location::create(['name' => 'Floor 2', 'type' => 'floor', 'parent_id' => $hq->id, 'is_active' => true]);
        $floor3 = Location::create(['name' => 'Floor 3', 'type' => 'floor', 'parent_id' => $hq->id, 'is_active' => true]);

        // Floor 1 rooms
        foreach (['Reception', 'Meeting Room A', 'Meeting Room B', 'IT Room', 'Storage'] as $room) {
            Location::create(['name' => $room, 'type' => 'room', 'parent_id' => $floor1->id, 'is_active' => true]);
        }

        // Floor 2 rooms
        foreach (['Engineering', 'Product', 'Design Studio', 'QA Lab'] as $room) {
            Location::create(['name' => $room, 'type' => 'room', 'parent_id' => $floor2->id, 'is_active' => true]);
        }

        // Floor 3 rooms
        foreach (['Executive Suite', 'Finance', 'HR', 'Board Room', 'Server Room'] as $room) {
            Location::create(['name' => $room, 'type' => 'room', 'parent_id' => $floor3->id, 'is_active' => true]);
        }

        // ── Branch Office ──────────────────────────────────────────────
        $branch = Location::create([
            'name'      => 'Branch Office',
            'type'      => 'building',
            'address'   => '42 Commerce Street',
            'is_active' => true,
        ]);

        $bf1 = Location::create(['name' => 'Ground Floor', 'type' => 'floor', 'parent_id' => $branch->id, 'is_active' => true]);
        foreach (['Open Plan', 'Conference Room', 'IT Closet'] as $room) {
            Location::create(['name' => $room, 'type' => 'room', 'parent_id' => $bf1->id, 'is_active' => true]);
        }

        // ── Remote / WFH ──────────────────────────────────────────────
        Location::create([
            'name'        => 'Remote / WFH',
            'type'        => 'zone',
            'description' => 'Assets assigned to home-office workers',
            'is_active'   => true,
        ]);

        $this->command->info('✓ Locations seeded.');
    }
}
