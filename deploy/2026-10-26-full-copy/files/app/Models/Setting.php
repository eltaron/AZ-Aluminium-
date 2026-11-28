<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array { return ['payload' => 'json', 'locked' => 'boolean']; }

    public static function get(string $group, string $name, mixed $default = null): mixed
    {
        $setting = static::where('group', $group)->where('name', $name)->first();
        return $setting?->payload ?? $default;
    }

    public static function set(string $group, string $name, mixed $value, bool $locked = false): void
    {
        static::updateOrCreate(
            ['group' => $group, 'name' => $name],
            ['payload' => $value, 'locked' => $locked]
        );
    }

    public static function getLocale(string $group, string $name, mixed $default = null): mixed
    {
        $value = static::get($group, $name, $default);
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            }
        }
        if (is_array($value)) {
            $locale = app()->getLocale();
            return $value[$locale] ?? $value['en'] ?? $default;
        }
        return $value;
    }
}
