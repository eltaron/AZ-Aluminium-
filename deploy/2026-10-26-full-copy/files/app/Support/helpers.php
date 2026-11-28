<?php

use Illuminate\Support\Facades\Lang;

if (! function_exists('admin_t')) {
    /**
     * Translate an admin panel UI label.
     *
     * The English source string is used as the translation key inside the
     * "admin_ui" translation group, so components can stay readable while
     * still being fully localised. Falls back to the original English string
     * when no translation is available.
     */
    function admin_t(string $text): string
    {
        static $groups = [];

        $group = function (string $locale) use (&$groups): array {
            if (! array_key_exists($locale, $groups)) {
                $groups[$locale] = Lang::get('admin_ui', [], $locale) ?: [];
            }

            return $groups[$locale];
        };

        $locale = app()->getLocale();
        $lines = $group($locale);
        if (array_key_exists($text, $lines) && $lines[$text] !== '') {
            return $lines[$text];
        }

        $fallback = config('app.fallback_locale', 'en');
        if ($fallback !== $locale) {
            $fallbackLines = $group($fallback);
            if (array_key_exists($text, $fallbackLines) && $fallbackLines[$text] !== '') {
                return $fallbackLines[$text];
            }
        }

        return $text;
    }
}
