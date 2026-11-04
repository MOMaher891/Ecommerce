<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    public const CACHE_KEY = 'app_site_settings';

    /**
     * Get a setting by key with optional default fallback.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                return self::query()->pluck('value', 'key')->toArray();
            } catch (\Throwable) {
                return [];
            }
        });

        if (! array_key_exists($key, $settings)) {
            return $default;
        }

        $val = $settings[$key];

        if ($val === 'true' || $val === '1') {
            return true;
        }

        if ($val === 'false' || $val === '0') {
            return false;
        }

        return $val ?? $default;
    }

    /**
     * Set a setting value.
     */
    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): void
    {
        if (is_bool($value)) {
            $value = $value ? '1' : '0';
            $type = 'boolean';
        }

        self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'type' => $type,
            ]
        );

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Bulk save an array of settings.
     *
     * @param  array<string, mixed>  $settings
     */
    public static function setMany(array $settings, string $group = 'general'): void
    {
        foreach ($settings as $key => $value) {
            $type = is_bool($value) ? 'boolean' : (is_numeric($value) ? 'numeric' : 'string');
            $storedValue = is_bool($value) ? ($value ? '1' : '0') : $value;

            self::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $storedValue,
                    'group' => $group,
                    'type' => $type,
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }
}
