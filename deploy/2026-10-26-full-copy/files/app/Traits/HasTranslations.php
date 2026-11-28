<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

trait HasTranslations
{
    private const LOCALE_PRIORITY = ['en', 'nl', 'de', 'fr', 'ar', 'tr'];

    /** Language order of values stored as a plain list, e.g. ["Folding glass wall", "Glazen vouwwand", ...]. */
    private const LIST_LOCALE_ORDER = ['en', 'nl', 'ar', 'de', 'fr', 'tr'];

    public function initializeHasTranslations()
    {
        if (! property_exists($this, 'translatable')) {
            $this->translatable = [];
        }
    }

    public function getAttributeValue($key)
    {
        if ($this->isTranslatable($key)) {
            $value = $this->translate($key);

            // a text field must render as text, even when the stored JSON is nested or double-encoded
            return is_array($value) && ! $this->hasCast($key) ? $this->flattenTranslation($value) : $value;
        }

        return parent::getAttributeValue($key);
    }

    public function setAttribute($key, $value)
    {
        if ($this->isTranslatable($key)) {
            if (! is_array($value)) {
                $data = $this->localePayloadFor($key);
                $data[App::getLocale()] = $value;

                return $this->storePayload($key, $data);
            }

            return $this->storePayload($key, $value);
        }

        return parent::setAttribute($key, $value);
    }

    public function getTranslation(string $key, ?string $locale = null): mixed
    {
        $locale ??= App::getLocale();
        $raw = $this->getRawOriginal($key);
        $data = $this->payloadFor($key, $raw);

        if (! $this->isLocaleMap($data)) {
            if ($data === [] && is_string($raw) && $raw !== '' && ! $this->hasCast($key) && json_decode($raw) === null) {
                return $raw; // legacy plain-text value
            }

            return $data === [] ? ($this->hasCast($key) ? [] : '') : $data;
        }

        foreach (array_unique(array_merge([$locale], self::LOCALE_PRIORITY, config('app.locales', []))) as $candidate) {
            if (isset($data[$candidate]) && $data[$candidate] !== '' && $data[$candidate] !== []) {
                return $data[$candidate];
            }
        }

        return $this->hasCast($key) ? [] : '';
    }

    public function getTranslations(string $key): array
    {
        return $this->payloadFor($key, $this->getRawOriginal($key));
    }

    private function isTranslatable($key): bool
    {
        return in_array($key, $this->translatable ?? [], true);
    }

    private function storePayload(string $key, array $value)
    {
        $this->attributes[$key] = json_encode($value, JSON_UNESCAPED_UNICODE);

        return $this;
    }

    private function translate($key): mixed
    {
        $raw = $this->attributes[$key] ?? null;
        $data = $this->payloadFor($key, $raw);

        if ($data === []) {
            // Legacy plain-text value (stored before the field became translatable).
            if (is_string($raw) && $raw !== '' && ! $this->hasCast($key) && json_decode($raw) === null) {
                return $raw;
            }

            return $this->hasCast($key) ? [] : '';
        }

        if (! $this->isLocaleMap($data)) {
            return $data;
        }

        $locale = App::getLocale();

        foreach (array_merge([$locale], self::LOCALE_PRIORITY, config('app.locales', [])) as $candidate) {
            if (isset($data[$candidate]) && $data[$candidate] !== '' && $data[$candidate] !== []) {
                return $data[$candidate];
            }
        }

        return $this->hasCast($key) ? [] : '';
    }

    /** Pick the best text out of a nested/odd payload, e.g. {"nl": {"en": "..."}} or ["..."]. */
    private function flattenTranslation(mixed $value): string
    {
        if (is_string($value) && str_starts_with(ltrim($value), '{')) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : $value;
        }

        if (! is_array($value)) {
            return is_scalar($value) ? (string) $value : '';
        }

        foreach (array_unique(array_merge([App::getLocale()], self::LOCALE_PRIORITY, config('app.locales', []))) as $candidate) {
            if (filled($value[$candidate] ?? null)) {
                return $this->flattenTranslation($value[$candidate]);
            }
        }

        $first = collect($value)->first(fn ($v) => filled($v));

        return $first === null ? '' : $this->flattenTranslation($first);
    }

    private function localePayloadFor(string $key): array
    {
        return $this->payloadFor($key, $this->attributes[$key] ?? null);
    }

    /**
     * Decoded payload of a field; a text field stored as a plain list of strings
     * (one per language, in LIST_LOCALE_ORDER) is read as a {locale: text} map.
     */
    private function payloadFor(string $key, $raw): array
    {
        $data = $this->decodePayload($raw);

        if (! $this->hasCast($key) && $data !== [] && array_is_list($data)
            && count($data) <= count(self::LIST_LOCALE_ORDER)
            && collect($data)->every(fn ($v) => is_string($v) || $v === null)) {
            return array_combine(array_slice(self::LIST_LOCALE_ORDER, 0, count($data)), $data);
        }

        return $data;
    }

    private function decodePayload($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        if (! is_string($raw) || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function isLocaleMap(array $value): bool
    {
        if ($value === []) {
            return false;
        }

        $locales = array_merge(self::LOCALE_PRIORITY, config('app.locales', []));
        $hasKnownLocale = false;

        // Accept extra locale codes (e.g. "es" from imported data) as long as
        // every key looks like a locale and at least one is a supported one.
        foreach (array_keys($value) as $key) {
            if (! is_string($key) || ! preg_match('/^[a-z]{2}(?:[_-][A-Za-z]{2})?$/', $key)) {
                return false;
            }
            $hasKnownLocale = $hasKnownLocale || in_array($key, $locales, true);
        }

        return $hasKnownLocale;
    }
}