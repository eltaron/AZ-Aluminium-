<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AdminSetLocale
{
    /**
     * Locales offered in the admin panel. Turkish is supported, Spanish is not.
     *
     * @var array<int, string>
     */
    public const SUPPORTED = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];

    public function handle(Request $request, Closure $next): mixed
    {
        $locale = $request->hasSession()
            ? $request->session()->get('locale')
            : null;

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = $request->cookie('filament_language_switcher_locale');
        }

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = config('app.locale', 'en');
        }

        App::setLocale($locale);

        // remember the panel language for notifications sent to this admin later
        $user = $request->user();
        if ($user && $user->getAttribute('locale') !== $locale && array_key_exists('locale', $user->getAttributes())) {
            $user->forceFill(['locale' => $locale])->saveQuietly();
        }

        return $next($request);
    }
}
