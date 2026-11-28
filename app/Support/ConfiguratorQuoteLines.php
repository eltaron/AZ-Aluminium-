<?php

namespace App\Support;

use App\Filament\Resources\QuoteResource;
use App\Models\ConfiguratorOption;
use App\Models\Quote;
use App\Models\QuoteItem;
use Illuminate\Support\Facades\DB;

/**
 * Turns a website configurator request into quote lines: the veranda itself (size, base price)
 * followed by one line per chosen quote product with its variant, sub-option, specifications
 * and price — the same lines the admin builds by hand, so they can be edited the same way.
 */
class ConfiguratorQuoteLines
{
    /** @return array<int, array<string, mixed>> line attributes (without quote_id) */
    public static function build(array $configuratorData, ?string $baseName, string $locale, float $vatRate): array
    {
        $width = (float) ($configuratorData['width'] ?? 0);
        $depth = (float) ($configuratorData['depth'] ?? 0);
        $height = (float) ($configuratorData['height'] ?? 0);
        // older requests have no "dimensions": they were width × depth with an area
        $area = array_key_exists('dimensions', $configuratorData)
            ? (float) ($configuratorData['area'] ?? 0)
            : (float) ($configuratorData['area'] ?? round($width * $depth, 2));
        $size = \App\Support\Dimensions::label($width ?: null, $depth ?: null, $height ?: null);

        $lines = [[
            'display_type' => QuoteItem::TYPE_PRODUCT,
            'product_name' => $baseName ?: __('quote_pdf.configured_veranda', [], $locale),
            'description' => $size !== '' ? $size . ($area > 0 ? ' (' . static::number($area) . ' m²)' : '') : null,
            'unit_price' => round((float) ($configuratorData['base_price'] ?? 0), 2),
            'options' => array_filter(['width' => $width ?: null, 'depth' => $depth ?: null, 'height' => $height ?: null, 'area' => $area ?: null]),
        ]];

        foreach ($configuratorData['selections'] ?? [] as $slug => $selection) {
            if (! is_array($selection)) {
                continue;
            }
            $option = ! empty($selection['option_id']) ? ConfiguratorOption::with('group')->find($selection['option_id']) : null;
            $sub = ! empty($selection['sub_option_id']) ? ConfiguratorOption::find($selection['sub_option_id']) : null;
            $group = $option?->group;

            $lines[] = [
                'display_type' => QuoteItem::TYPE_PRODUCT,
                'configurator_group_id' => $group?->id,
                'product_name' => $group ? \App\Models\ConfiguratorGroup::pickLocale($group->getTranslations('name'), $locale) : ($selection['group_name'] ?? ''),
                'description' => $group
                    ? QuoteResource::lineDescription($group, $option, $sub, 0, 0, $locale)
                    : trim(($selection['option_name'] ?? '') . (! empty($selection['sub_option_name']) ? ' — ' . $selection['sub_option_name'] : '')),
                'unit_price' => round((float) ($selection['price_adjustment'] ?? 0), 2),
                'options' => array_filter([
                    'variant_id' => $option?->id,
                    'sub_option_id' => $sub?->id,
                    'width' => $width ?: null,
                    'depth' => $depth ?: null,
                    'height' => $height ?: null,
                    // the customer's choice as sent, for the PDF and the portal
                    'selections' => [$slug => $selection],
                ]),
            ];
        }

        return array_map(fn (array $line) => $line + [
            'quantity' => 1,
            'unit' => 'piece',
            'discount_percent' => 0,
            'tax_rate' => $vatRate,
            'purchase_price' => 0,
            'subtotal' => $line['unit_price'],
        ], $lines);
    }

    public static function create(Quote $quote, array $configuratorData, ?string $baseName, string $locale, float $vatRate, int $startSort = 0): void
    {
        foreach (static::build($configuratorData, $baseName, $locale, $vatRate) as $i => $line) {
            QuoteItem::create($line + ['quote_id' => $quote->id, 'sort_order' => $startSort + $i]);
        }
    }

    /** The single combined line of an older website request, if the quote still has one. */
    public static function combinedLine(Quote $quote): ?QuoteItem
    {
        $lines = $quote->items()->get();
        $combined = $lines->filter(fn (QuoteItem $item) => $item->isProductLine()
            && ! $item->configurator_group_id
            && ! empty($item->options['selections'])
            && count($item->options['selections']) > 1);

        return $combined->count() === 1 ? $combined->first() : null;
    }

    /** Replace the combined line by one line per chosen product (same total). */
    public static function split(Quote $quote): bool
    {
        $line = static::combinedLine($quote);
        if (! $line) {
            return false;
        }
        $data = $line->options + ($quote->configurator_data ?? []);
        // older requests: base price = line price minus the chosen extras
        if (! isset($data['base_price'])) {
            $data['base_price'] = (float) $line->unit_price - collect($data['selections'])->sum(fn ($s) => (float) ($s['price_adjustment'] ?? 0));
        }
        $locale = $quote->customer?->language ?: app()->getLocale();
        $vatRate = (float) $line->tax_rate ?: (float) \App\Models\ConfiguratorSetting::getValue('vat_rate', 21);

        DB::transaction(function () use ($quote, $line, $data, $locale, $vatRate) {
            $sort = (int) $line->sort_order;
            // keep the lines after it in order
            $quote->items()->where('id', '!=', $line->id)->where('sort_order', '>', $sort)
                ->increment('sort_order', count($data['selections']));
            $line->delete();
            static::create($quote, $data, $line->product_name, $locale, $vatRate, $sort);
        });

        return true;
    }

    private static function size(float $width, float $depth): string
    {
        if ($width <= 0) {
            return '';
        }

        return static::number($width) . ' m' . ($depth > 0 ? ' × ' . static::number($depth) . ' m' : '');
    }

    private static function number(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', ''), '0'), ',');
    }
}
