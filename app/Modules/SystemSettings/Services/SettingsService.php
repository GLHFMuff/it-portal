<?php

namespace App\Modules\SystemSettings\Services;

use App\Modules\ActivityLogs\Services\ActivityLogger;
use App\Modules\SystemSettings\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingsService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('system_settings.all', 300, function () {
            return SystemSetting::query()->pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }

    public function setMany(array $pairs, int $actorId): void
    {
        DB::transaction(function () use ($pairs, $actorId): void {
            foreach ($pairs as $key => $value) {
                SystemSetting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) $value, 'updated_by' => $actorId]
                );
            }
        });

        Cache::forget('system_settings.all');

        $this->logger->log(
            'system_settings',
            'updated',
            'Updated system settings: '.implode(', ', array_keys($pairs)),
            properties: ['keys' => array_keys($pairs)],
            actorId: $actorId
        );
    }
}
