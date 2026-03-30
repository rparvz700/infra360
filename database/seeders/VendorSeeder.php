<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name'           => 'Dell Technologies',
                'slug'           => 'dell-technologies',
                'email'          => 'enterprise@dell.com',
                'phone'          => '+1-800-289-3355',
                'website'        => 'https://www.dell.com',
                'contact_person' => 'James Whitfield',
                'address'        => 'One Dell Way, Round Rock, TX 78682',
                'is_active'      => true,
            ],
            [
                'name'           => 'Apple Inc.',
                'slug'           => 'apple-inc',
                'email'          => 'business@apple.com',
                'phone'          => '+1-800-275-2273',
                'website'        => 'https://www.apple.com/business',
                'contact_person' => 'Sarah Chen',
                'address'        => 'One Apple Park Way, Cupertino, CA 95014',
                'is_active'      => true,
            ],
            [
                'name'           => 'Lenovo',
                'slug'           => 'lenovo',
                'email'          => 'enterprise@lenovo.com',
                'phone'          => '+1-866-426-0911',
                'website'        => 'https://www.lenovo.com/us/en/business',
                'contact_person' => 'Michael Park',
                'address'        => '1009 Think Place, Morrisville, NC 27560',
                'is_active'      => true,
            ],
            [
                'name'           => 'HP Inc.',
                'slug'           => 'hp-inc',
                'email'          => 'hpenterprise@hp.com',
                'phone'          => '+1-800-752-0900',
                'website'        => 'https://www.hp.com',
                'contact_person' => 'Linda Torres',
                'is_active'      => true,
            ],
            [
                'name'           => 'Cisco Systems',
                'slug'           => 'cisco-systems',
                'email'          => 'sales@cisco.com',
                'phone'          => '+1-800-553-6387',
                'website'        => 'https://www.cisco.com',
                'contact_person' => 'David Kim',
                'is_active'      => true,
            ],
            [
                'name'           => 'Microsoft',
                'slug'           => 'microsoft',
                'email'          => 'volume@microsoft.com',
                'phone'          => '+1-800-642-7676',
                'website'        => 'https://www.microsoft.com',
                'contact_person' => 'Amanda Brooks',
                'is_active'      => true,
            ],
            [
                'name'           => 'Logitech',
                'slug'           => 'logitech',
                'email'          => 'business@logitech.com',
                'phone'          => '+1-646-454-3200',
                'website'        => 'https://www.logitech.com',
                'contact_person' => 'Tom Nguyen',
                'is_active'      => true,
            ],
        ];

        foreach ($vendors as $data) {
            Vendor::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $this->command->info('✓ Vendors seeded ('.count($vendors).').');
    }
}
