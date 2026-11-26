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
    ];

    /**
     * In-memory request cache to avoid duplicate queries within the same request lifecycle.
     */
    protected static ?array $runtimeCache = null;

    /**
     * Retrieve all settings loaded once and cached.
     */
    public static function allCached(): array
    {
        if (static::$runtimeCache !== null) {
            return static::$runtimeCache;
        }

        try {
            return static::$runtimeCache = Cache::rememberForever('app_settings_map', function () {
                return static::pluck('value', 'key')->toArray();
            });
        } catch (\Throwable $e) {
            // Fallback if cache or database is warming up
            return static::$runtimeCache = static::pluck('value', 'key')->toArray();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();
        if (!array_key_exists($key, $settings) || $settings[$key] === null) {
            return $default;
        }

        $val = $settings[$key];
        $decoded = json_decode($val, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $val;
    }

    public static function set(string $key, mixed $value): void
    {
        $encoded = is_array($value) || is_object($value) ? json_encode($value) : (string) $value;
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $encoded]
        );

        // Invalidate both in-memory and persistent cache
        static::$runtimeCache = null;
        try {
            Cache::forget('app_settings_map');
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
