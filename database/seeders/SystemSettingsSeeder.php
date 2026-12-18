<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'portal.name', 'value' => 'IT Operations Portal', 'group' => 'general', 'type' => 'string'],
            ['key' => 'portal.organization', 'value' => 'Internal IT Department', 'group' => 'general', 'type' => 'string'],
            ['key' => 'portal.timezone', 'value' => 'UTC', 'group' => 'general', 'type' => 'string'],
            ['key' => 'attachments.max_size_mb', 'value' => '25', 'group' => 'attachments', 'type' => 'integer'],
        ];

        $now = now();
        foreach ($defaults as $setting) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, ['updated_at' => $now, 'created_at' => $now])
            );
        }
    }
}
