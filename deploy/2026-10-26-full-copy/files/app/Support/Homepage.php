<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

/**
 * Homepage content managed on the "Homepage" editor (settings group "homepage").
 * Texts are stored per language; anything left empty falls back to lang/{locale}/frontend.php (home.*).
 */
class Homepage
{
    public const LOCALES = ['en', 'nl', 'ar', 'de', 'fr', 'tr'];

    /** Editor sections: key => [label, fields]. Field: name => type (text|textarea). */
    public const SECTIONS = [
        'hero' => ['Hero (shown when there are no slides)', [
            'hero_tag' => 'text', 'hero_default_title' => 'text', 'hero_default_desc' => 'textarea', 'hero_discover' => 'text',
        ]],
        'about' => ['About section', [
            'about_tagline' => 'text', 'about_title' => 'text', 'about_text_1' => 'textarea', 'about_text_2' => 'textarea',
            'about_text_3' => 'textarea', 'stats_countries' => 'text', 'stats_designs' => 'text', 'more_about' => 'text',
        ]],
        'products' => ['Products section', [
            'products_tagline' => 'text', 'products_title' => 'text', 'top_selling' => 'text',
        ]],
        'steps' => ['How it works', [
            'steps_tagline' => 'text', 'steps_title' => 'text',
            'step1_title' => 'text', 'step1_text' => 'textarea', 'step2_title' => 'text', 'step2_text' => 'textarea',
            'step3_title' => 'text', 'step3_text' => 'textarea', 'step4_title' => 'text', 'step4_text' => 'textarea',
        ]],
        'gallery' => ['Projects gallery', [
            'gallery_tagline' => 'text', 'gallery_title' => 'text',
        ]],
        'testimonials' => ['Testimonials', [
            'testimonials_tagline' => 'text', 'testimonials_title' => 'text',
        ]],
        'reviews' => ['Google / Trustpilot reviews', [
            'reviews_tagline' => 'text', 'reviews_title' => 'text',
        ]],
        'social' => ['Social media', [
            'social_tagline' => 'text', 'social_title' => 'text',
        ]],
        'cta' => ['Call to action', [
            'cta_tagline' => 'text', 'cta_title' => 'text', 'cta_desc' => 'textarea',
            'cta_quote_button' => 'text', 'cta_whatsapp_button' => 'text',
        ]],
    ];

    public const TOGGLES = [
        'show_about' => true, 'show_products' => true, 'show_steps' => true, 'show_gallery' => true,
        'show_testimonials' => true, 'show_reviews' => true, 'show_social' => false, 'show_cta' => true,
    ];

    /** Built-in pictures used until the admin uploads their own. */
    public const DEFAULT_IMAGES = [
        'about_image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1000',
        'products_images' => [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=800',
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800',
            'https://images.unsplash.com/photo-1523217582562-09d0def993a6?q=80&w=800',
        ],
        'gallery_images' => [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1000',
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800',
            'https://images.unsplash.com/photo-1523217582562-09d0def993a6?q=80&w=800',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800',
        ],
    ];

    private static ?array $values = null;

    public static function textFields(): array
    {
        return collect(self::SECTIONS)->flatMap(fn (array $section) => $section[1])->all();
    }

    public static function all(): array
    {
        return self::$values ??= Setting::where('group', 'homepage')->get()
            ->mapWithKeys(fn (Setting $s) => [$s->name => self::decode($s->payload)])
            ->all();
    }

    public static function flush(): void
    {
        self::$values = null;
    }

    public static function raw(string $key, mixed $default = null): mixed
    {
        return self::all()[$key] ?? $default;
    }

    /** Text in the current language → English → built-in translation. */
    public static function text(string $key, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $value = self::raw($key);
        if (is_array($value)) {
            $text = $value[$locale] ?? null;
            if (filled($text)) {
                return (string) $text;
            }
        } elseif (is_string($value) && filled($value)) {
            return $value;
        }

        return self::defaultText($key, $locale);
    }

    public static function defaultText(string $key, string $locale): string
    {
        $text = trans("frontend.home.$key", [], $locale);

        return is_string($text) && $text !== "frontend.home.$key" ? $text : '';
    }

    public static function show(string $key): bool
    {
        return (bool) self::raw($key, self::TOGGLES[$key] ?? true);
    }

    public static function stat(string $key, string $default): string
    {
        return (string) (self::raw($key) ?: $default);
    }

    public static function image(string $key): string
    {
        $path = self::raw($key);

        return filled($path) && is_string($path) ? self::url($path) : (self::DEFAULT_IMAGES[$key] ?? '');
    }

    /** Uploaded list, or the built-in pictures. */
    public static function images(string $key): array
    {
        $paths = array_values(array_filter((array) self::raw($key, [])));

        return $paths ? array_map([self::class, 'url'], $paths) : (self::DEFAULT_IMAGES[$key] ?? []);
    }

    public static function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) (self::raw('whatsapp_number') ?: Setting::get('whatsapp', 'business_number', '') ?: Setting::get('general', 'site_phone', '')));

        return $number !== '' ? 'https://wa.me/' . $number : null;
    }

    public static function url(string $path): string
    {
        return str_starts_with($path, 'http') ? $path : Storage::disk('public')->url($path);
    }

    private static function decode(mixed $value): mixed
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_bool($decoded))) {
                return $decoded;
            }
        }

        return $value;
    }
}
