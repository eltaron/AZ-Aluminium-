<?php

namespace App\Filament\Support;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Sidebar badge counts run on every admin page. They are cached (file store, so a cache
 * hit costs no database query) and invalidated as soon as a record of the model changes.
 */
class NavigationBadge
{
    private const TTL = 300;

    /** @param  class-string<Model>  $model */
    public static function remember(string $model, string $name, Closure $count): ?string
    {
        $store = Cache::store('file');
        $version = (string) $store->get(self::versionKey($model), '0');

        $value = $store->remember("nav-badge:{$model}:{$name}:v{$version}", self::TTL, fn () => ($c = $count()) === null || $c === false ? '' : (string) $c);

        return $value === '' ? null : $value;
    }

    /** Called when a record is saved or deleted. */
    public static function forget(Model $model): void
    {
        $store = Cache::store('file');
        // A fresh random token (not a counter) can never collide with an older cached count.
        $store->forever(self::versionKey($model::class), bin2hex(random_bytes(6)));
    }

    private static function versionKey(string $model): string
    {
        return 'nav-badge-version:' . $model;
    }
}
