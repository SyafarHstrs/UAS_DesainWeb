<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_group', 'setting_key', 'value',
    ];

    /** @var array<string, mixed> Memo per-request agar footer/layout tidak mengulang query Supabase. */
    protected static array $memo = [];

    public static function getValue(string $group, string $key, mixed $default = null): mixed
    {
        $cacheKey = $group.'.'.$key;
        if (array_key_exists($cacheKey, static::$memo)) {
            return static::$memo[$cacheKey] ?? $default;
        }

        try {
            $setting = static::query()->where('setting_group', $group)->where('setting_key', $key)->first();
        } catch (Throwable) {
            return $default;
        }

        $value = null;
        if ($setting && $setting->value !== null) {
            $decoded = json_decode($setting->value, true);
            $value = json_last_error() === JSON_ERROR_NONE ? $decoded : $setting->value;
        }

        return static::$memo[$cacheKey] = $value;
    }

    /**
     * @return array<string, mixed>
     */
    public static function getGroup(string $group, array $defaults = []): array
    {
        $cacheKey = 'group.'.$group;
        if (isset(static::$memo[$cacheKey])) {
            return array_merge($defaults, static::$memo[$cacheKey]);
        }

        try {
            // Cache file per grup (1 jam, di-invalidasi setValue): halaman Pengaturan
            // memuat 2 grup dan footer memuat 1 grup pada setiap request.
            $rows = app()->environment('testing')
                ? static::query()->where('setting_group', $group)->pluck('value', 'setting_key')
                : Cache::store('file')->remember(
                    "settings-group-{$group}",
                    3600,
                    fn () => static::query()->where('setting_group', $group)->pluck('value', 'setting_key')->all()
                );
            $rows = collect($rows);
        } catch (Throwable) {
            return $defaults;
        }

        $result = $defaults;

        foreach ($rows as $key => $value) {
            $decoded = json_decode((string) $value, true);
            $result[$key] = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
        }

        static::$memo[$cacheKey] = $result;
        foreach ($result as $key => $value) {
            static::$memo[$group.'.'.$key] = $value;
        }

        return $result;
    }

    public static function setValue(string $group, string $key, mixed $value): void
    {
        unset(static::$memo['group.'.$group], static::$memo[$group.'.'.$key]);
        if (! app()->environment('testing')) {
            Cache::store('file')->forget("settings-group-{$group}");
        }
        static::query()->updateOrCreate(
            ['setting_group' => $group, 'setting_key' => $key],
            ['value' => is_array($value) ? json_encode($value) : $value]
        );
    }
}
