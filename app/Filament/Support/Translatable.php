<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Get;
use Illuminate\Database\Eloquent\Model;

/**
 * Helpers for admin fields stored per site language by App\Traits\HasTranslations.
 */
class Translatable
{
    public const LOCALES = ['en' => 'EN', 'nl' => 'NL', 'ar' => 'AR', 'de' => 'DE', 'fr' => 'FR', 'tr' => 'TR'];

    /**
     * One tab per site language; $fields receives the locale and returns that tab's components.
     */
    public static function tabs(string $name, Closure $fields): Tabs
    {
        return Tabs::make($name)
            ->tabs(collect(self::LOCALES)->map(
                fn (string $label, string $locale) => Tabs\Tab::make($label)->schema($fields($locale))
            )->values()->all())
            ->columnSpanFull();
    }

    /** Language names as shown in Odoo's translation dialog. */
    public const LOCALE_NAMES = [
        'ar' => 'Arabic / العربية', 'nl' => 'Dutch / Nederlands', 'en' => 'English',
        'fr' => 'French / Français', 'de' => 'German / Deutsch', 'tr' => 'Turkish / Türkçe',
    ];

    /** Locale whose value is edited inline (the admin's language when it is a site language). */
    public static function mainLocale(): string
    {
        return array_key_exists(app()->getLocale(), self::LOCALES) ? app()->getLocale() : 'en';
    }

    /**
     * Odoo-style translation button next to a field: shows the current language code and
     * opens a dialog with the value in every site language.
     */
    public static function translateAction(string $field, string $label, bool $multiline = false): \Filament\Forms\Components\Actions\Action
    {
        return \Filament\Forms\Components\Actions\Action::make('translate_' . str_replace('.', '_', $field))
            ->label(strtoupper(self::mainLocale()))
            ->icon('heroicon-m-language')
            ->color('gray')
            ->tooltip(admin_t('Translations'))
            ->modalHeading(admin_t('Translate') . ': ' . $label)
            ->modalWidth('2xl')
            ->modalSubmitActionLabel(admin_t('Save'))
            ->fillForm(fn (Get $get) => ['translations' => array_merge(array_fill_keys(array_keys(self::LOCALE_NAMES), null), (array) $get($field))])
            ->form(collect(self::LOCALE_NAMES)->map(fn (string $name, string $locale) => $multiline
                ? \Filament\Forms\Components\Textarea::make('translations.' . $locale)->label($name)->rows(4)->autosize()
                : \Filament\Forms\Components\TextInput::make('translations.' . $locale)->label($name)->maxLength(255)
            )->values()->all())
            ->action(fn (array $data, \Filament\Forms\Set $set, Get $get) => $set($field, array_merge((array) $get($field), array_map(fn ($v) => $v ?? '', $data['translations'] ?? []))));
    }

    /**
     * Hidden fields for the languages edited only in the translation dialog: Filament saves
     * only values that belong to a form component, so these keep the other translations.
     */
    public static function hiddenTranslations(string $field): array
    {
        return collect(array_keys(self::LOCALES))
            ->reject(fn (string $locale) => $locale === self::mainLocale())
            ->map(fn (string $locale) => \Filament\Forms\Components\Hidden::make($field . '.' . $locale))
            ->values()
            ->all();
    }

    /** Required only while every language is still empty ("fill in at least one language"). */
    public static function requiredInAnyLocale(string $field): Closure
    {
        return fn (Get $get) => collect(array_keys(self::LOCALES))->every(fn ($l) => blank($get($field . '.' . $l)));
    }

    /**
     * Turn stored values into per-language arrays for the form. Plain values saved before a
     * field was translatable are placed under $legacyLocale; per-language maps are kept.
     *
     * @param  array<string, string>  $fields  field => locale for legacy plain values
     */
    public static function fill(array $data, Model $record, array $fields): array
    {
        foreach ($fields as $field => $legacyLocale) {
            $raw = $record->getRawOriginal($field);
            if ($raw === null || $raw === '') {
                continue;
            }
            $decoded = is_string($raw) ? json_decode($raw, true) : $raw;
            if (! is_array($decoded)) {
                $data[$field] = [$legacyLocale => $raw];
            } elseif (self::isLocaleMap($decoded)) {
                $data[$field] = $decoded;
            } else {
                $data[$field] = [$legacyLocale => $decoded];
            }
        }

        return $data;
    }

    /**
     * Any stored translatable value as a flat locale => text map: unwraps JSON encoded twice
     * ({"nl": "{\"en\": ...}"}) and nested arrays; plain text goes under $legacyLocale.
     *
     * @return array<string, string>
     */
    public static function normalizeLocaleMap(mixed $value, string $legacyLocale = 'nl'): array
    {
        $value = self::decodeJson($value);
        if (! is_array($value)) {
            return filled($value) ? [$legacyLocale => (string) $value] : [];
        }
        if (! self::isLocaleMap($value)) {
            $text = \App\Models\ConfiguratorGroup::pickLocale($value, $legacyLocale);

            return $text !== '' ? [$legacyLocale => $text] : [];
        }
        // a single language wrapping a whole map: the map was encoded twice
        if (count($value) === 1) {
            $inner = self::decodeJson(reset($value));
            if (is_array($inner) && self::isLocaleMap($inner)) {
                return self::normalizeLocaleMap($inner, $legacyLocale);
            }
        }

        $map = [];
        foreach ($value as $locale => $text) {
            $map[$locale] = \App\Models\ConfiguratorGroup::pickLocale($text, $locale);
        }

        return $map;
    }

    private static function decodeJson(mixed $value): mixed
    {
        while (is_string($value) && in_array(substr(ltrim($value), 0, 1), ['{', '[', '"'], true)) {
            $decoded = json_decode($value, true);
            if ($decoded === null) {
                break;
            }
            $value = $decoded;
        }

        return $value;
    }

    private static function isLocaleMap(array $value): bool
    {
        if ($value === []) {
            return false;
        }
        foreach (array_keys($value) as $key) {
            if (! is_string($key) || ! preg_match('/^[a-z]{2}$/', $key)) {
                return false;
            }
        }

        return (bool) array_intersect(array_keys($value), array_keys(self::LOCALES));
    }
}
