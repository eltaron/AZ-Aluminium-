<?php

namespace App\Support;

use App\Models\ConfiguratorSetting;
use App\Models\Product;

/**
 * The size a customer enters on a quote page. Each system chooses which of width, depth and
 * height it asks for (any combination, or none) and their range; prices follow every one used.
 *
 * Stored on the system as products.dimensions:
 *   {"enabled": ["width", "height"], "width": {"min": 1, "max": 6, "step": 0.1, "default": 2}, ...}
 * null = the defaults of the quote page settings (configurator_settings).
 */
class Dimensions
{
    public const KEYS = ['width', 'depth', 'height'];

    /** Built-in fallbacks: min, max, step, default. */
    private const FALLBACK = [
        'width' => [2, 12, 0.5, 4],
        'depth' => [2, 6, 0.5, 3],
        'height' => [1, 4, 0.1, 2.5],
    ];

    /** English labels (translated with admin_t / the frontend files). */
    public const LABELS = ['width' => 'Width', 'depth' => 'Depth', 'height' => 'Height'];

    /** Defaults from the quote page settings: enabled_dimensions plus min_/max_/default_x and x_step. */
    public static function defaults(): array
    {
        $enabled = ConfiguratorSetting::getValue('enabled_dimensions', 'width,depth');
        $enabled = array_values(array_intersect(self::KEYS, array_map('trim', explode(',', (string) $enabled))));

        $config = ['enabled' => $enabled];
        foreach (self::KEYS as $key) {
            [$min, $max, $step, $default] = self::FALLBACK[$key];
            $config[$key] = [
                'min' => (float) ConfiguratorSetting::getValue("min_{$key}", $min),
                'max' => (float) ConfiguratorSetting::getValue("max_{$key}", $max),
                'step' => (float) ConfiguratorSetting::getValue("{$key}_step", $step),
                'default' => (float) ConfiguratorSetting::getValue("default_{$key}", $default),
            ];
        }

        return $config;
    }

    /** Full config of a system (its own, or the defaults when it has none). */
    public static function config(?Product $product): array
    {
        $defaults = self::defaults();
        $own = $product?->dimensions;
        if (! is_array($own) || ! array_key_exists('enabled', $own)) {
            return $defaults;
        }

        $config = ['enabled' => array_values(array_intersect(self::KEYS, (array) $own['enabled']))];
        foreach (self::KEYS as $key) {
            $row = [];
            foreach (['min', 'max', 'step', 'default'] as $field) {
                $value = $own[$key][$field] ?? null;
                $row[$field] = is_numeric($value) ? (float) $value : $defaults[$key][$field];
            }
            if ($row['max'] < $row['min']) {
                $row['max'] = $row['min'];
            }
            $row['step'] = $row['step'] > 0 ? $row['step'] : 0.1;
            $row['default'] = min(max($row['default'], $row['min']), $row['max']);
            $config[$key] = $row;
        }

        return $config;
    }

    /** Enabled dimension keys of a system. */
    public static function enabled(?Product $product): array
    {
        return self::config($product)['enabled'];
    }

    /**
     * Area used for "per m²" prices: width × depth when both are used, otherwise the product of
     * the two that are (e.g. width × height of a screen); a single dimension counts as is.
     */
    public static function area(?float $width, ?float $depth, ?float $height = null): float
    {
        if ($width !== null && $depth !== null) {
            return round($width * $depth, 4);
        }
        $used = array_values(array_filter([$width, $depth, $height], fn ($v) => $v !== null));

        return match (count($used)) {
            0 => 0.0,
            1 => (float) $used[0],
            default => round($used[0] * $used[1], 4),
        };
    }

    /** Volume used for "per m³" prices: the product of every dimension used. */
    public static function volume(?float $width, ?float $depth, ?float $height = null): float
    {
        $used = array_filter([$width, $depth, $height], fn ($v) => $v !== null);

        return $used ? round(array_product($used), 4) : 0.0;
    }

    /** "4 m × 3 m × 2,5 m" for the dimensions given (null = not used). */
    public static function label(?float $width, ?float $depth, ?float $height = null): string
    {
        $fmt = fn (float $v) => rtrim(rtrim(number_format($v, 2, ',', ''), '0'), ',') . ' m';

        return implode(' × ', array_map($fmt, array_filter([$width, $depth, $height], fn ($v) => $v !== null && $v > 0)));
    }

    /** Short labels per used dimension: "W 4 m · H 2,5 m" style is left to the views; this gives key => value. */
    public static function values(array $data): array
    {
        $out = [];
        foreach (self::KEYS as $key) {
            if (isset($data[$key]) && is_numeric($data[$key]) && (float) $data[$key] > 0) {
                $out[$key] = (float) $data[$key];
            }
        }

        return $out;
    }
}
