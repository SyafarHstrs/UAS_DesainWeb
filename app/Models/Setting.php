<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_group', 'setting_key', 'value',
    ];

    public static function getValue(string $group, string $key, mixed $default = null): mixed
    {
        try {
            $setting = static::query()->where('setting_group', $group)->where('setting_key', $key)->first();
        } catch (Throwable) {
            return $default;
        }

        if (! $setting || $setting->value === null) {
            return $default;
        }

        $decoded = json_decode($setting->value, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : $setting->value;
    }

    /**
     * @return array<string, mixed>
     */
    public static function getGroup(string $group, array $defaults = []): array
    {
        try {
            $rows = static::query()->where('setting_group', $group)->pluck('value', 'setting_key');
        } catch (Throwable) {
            return $defaults;
        }

        $result = $defaults;

        foreach ($rows as $key => $value) {
            $decoded = json_decode((string) $value, true);
            $result[$key] = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
        }

        return $result;
    }

    public static function setValue(string $group, string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['setting_group' => $group, 'setting_key' => $key],
            ['value' => is_array($value) ? json_encode($value) : $value]
        );
    }
}
