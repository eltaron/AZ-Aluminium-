<?php

namespace App\Filament\Plugins;

use App\Http\Middleware\AdminSetLocale;
use Filament\Contracts\Plugin;
use Filament\Panel;

class AdminLocalePlugin implements Plugin
{
    public function getId(): string
    {
        return 'admin-locale';
    }

    public function register(Panel $panel): void
    {
        $panel->middleware([AdminSetLocale::class], isPersistent: true);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
