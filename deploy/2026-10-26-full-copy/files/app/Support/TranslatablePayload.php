<?php

namespace App\Support;

class TranslatablePayload
{
    public const LOCALES = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];

    public static function locales(): array
    {
        $configured = config('app.locales', []);

        return is_array($configured) && $configured !== [] ? array_values($configured) : self::LOCALES;
    }

    public static function isLocaleMap(mixed $value): bool
    {
        if (! is_array($value) || $value === []) {
            return false;
        }

        foreach (array_keys($value) as $key) {
            if (! is_string($key) || ! in_array($key, self::locales(), true)) {
                return false;
            }
        }

        return true;
    }

    public static function decode(mixed $raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function normalize(mixed $raw, string $fallbackLocale = 'en'): array
    {
        $decoded = self::decode($raw);

        if ($decoded === []) {
            return [];
        }

        if (self::isLocaleMap($decoded)) {
            return array_filter(
                $decoded,
                fn ($value) => is_array($value) ? $value !== [] : $value !== null && $value !== ''
            );
        }

        return [self::resolveFallbackLocale($fallbackLocale) => $decoded];
    }

    public static function forLocale(mixed $raw, string $locale): mixed
    {
        $normalized = self::normalize($raw, $locale);

        return $normalized[$locale] ?? $normalized['en'] ?? [];
    }

    public static function resolveFallbackLocale(?string $locale = null): string
    {
        $locale = $locale ?: (app()->getLocale() ?: 'en');

        return in_array($locale, self::locales(), true) ? $locale : 'en';
    }

    public static function localeLabels(): array
    {
        return [
            'en' => 'EN',
            'ar' => 'AR',
            'nl' => 'NL',
            'de' => 'DE',
            'fr' => 'FR',
            'tr' => 'TR',
        ];
    }
}