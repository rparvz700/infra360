<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'app.name',               'value' => 'AssetFlow',             'group' => 'general', 'type' => 'string'],
            ['key' => 'app.tagline',             'value' => 'IT Asset Management',   'group' => 'general', 'type' => 'string'],
            ['key' => 'app.timezone',            'value' => 'UTC',                   'group' => 'general', 'type' => 'string'],
            ['key' => 'app.date_format',         'value' => 'M j, Y',                'group' => 'general', 'type' => 'string'],
            ['key' => 'app.currency',            'value' => 'USD',                   'group' => 'general', 'type' => 'string'],

            // Assets
            ['key' => 'assets.tag_format',       'value' => '{PREFIX}{YYMMDD}{SEQ}', 'group' => 'assets',  'type' => 'string'],
            ['key' => 'assets.seq_padding',      'value' => '5',                     'group' => 'assets',  'type' => 'integer'],
            ['key' => 'assets.warranty_alert_days', 'value' => '30',                 'group' => 'assets',  'type' => 'integer'],

            // Notifications
            ['key' => 'notify.warranty_expiry',  'value' => '1',                     'group' => 'notifications', 'type' => 'boolean'],
            ['key' => 'notify.new_assignment',   'value' => '1',                     'group' => 'notifications', 'type' => 'boolean'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        $this->command->info('✓ Settings seeded.');
    }
}
