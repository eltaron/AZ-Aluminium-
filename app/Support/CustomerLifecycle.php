<?php

namespace App\Support;

use App\Models\Customer;
use Illuminate\Support\Number;

class CustomerLifecycle
{
    public static function stageKeys(): array
    {
        return array_keys(config('customer_lifecycle.stages', []));
    }

    public static function stageLabelFor(string $key, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $stages = config('customer_lifecycle.stages', []);

        if (! isset($stages[$key])) {
            return $key;
        }

        return $stages[$key]['label'][$locale] ?? $stages[$key]['label']['en'] ?? $key;
    }

    public static function stageColor(string $key): string
    {
        return config("customer_lifecycle.stages.{$key}.color", '#9ca3af');
    }

    public static function priorityKeys(): array
    {
        return array_keys(config('customer_lifecycle.priorities', []));
    }

    public static function priorityLabelFor(string $key, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $priorities = config('customer_lifecycle.priorities', []);

        if (! isset($priorities[$key])) {
            return $key;
        }

        return $priorities[$key]['label'][$locale] ?? $priorities[$key]['label']['en'] ?? $key;
    }

    public static function priorityColor(string $key): string
    {
        return config("customer_lifecycle.priorities.{$key}.color", '#6b7280');
    }

    public static function customerValue(Customer $customer): float
    {
        return (float) ($customer->orders_sum_total ?? 0) + (float) ($customer->quotes_sum_total ?? 0);
    }

    public static function formatValue(Customer $customer): string
    {
        $currency = strtoupper($customer->currency ?? 'EUR');

        return Number::currency(self::customerValue($customer), $currency);
    }

    public static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    public static function rgba(string $hex, float $alpha = 1): string
    {
        [$r, $g, $b] = self::hexToRgb($hex);

        return sprintf('rgba(%d, %d, %d, %s)', $r, $g, $b, rtrim(rtrim(number_format($alpha, 2, '.', ''), '0'), '.'));
    }
}
