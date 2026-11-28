<?php

namespace App\Support;

use App\Filament\Resources\QuoteResource;
use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\Quote;
use App\Models\QuoteItem;
use Barryvdh\DomPDF\Facade\Pdf;

/** Builds the Odoo-style quotation PDF (used for download, preview and e-mail). */
class QuotePdf
{
    public const LOCALES = ['nl', 'en', 'de', 'fr', 'tr', 'ar'];

    /** Parts of the printout that can be switched on or off (key => English label for the admin). */
    public const SECTIONS = [
        'company' => 'Company name, address and logo',
        'customer' => 'Customer address',
        'meta' => 'Quotation date, expiration and salesperson',
        'descriptions' => 'Line descriptions',
        'details' => 'Product details and specifications',
        'images' => 'Product images',
        'unit_price' => 'Unit price column',
        'discount' => 'Discount column',
        'taxes' => 'Taxes column',
        'totals' => 'Totals',
        'payment_terms' => 'Payment terms',
        'terms' => 'Terms & conditions link',
        'notes' => 'Quotation notes',
        'signature' => 'Signature for approval',
        'footer' => 'Company footer (contact, VAT, IBAN)',
        'page_numbers' => 'Page numbers',
    ];

    /** Shown unless switched off. */
    public const DEFAULT_OFF = ['notes', 'signature'];

    public static function defaultSections(): array
    {
        return array_values(array_diff(array_keys(self::SECTIONS), self::DEFAULT_OFF));
    }

    /** Language of the printout: the one asked for, else the customer's, else Dutch. */
    public static function locale(Quote $quote, ?string $locale = null): string
    {
        foreach ([$locale, $quote->customer?->language, app()->getLocale()] as $candidate) {
            if (in_array($candidate, self::LOCALES, true)) {
                return $candidate;
            }
        }

        return 'nl';
    }

    /**
     * @param array<int, string>|null $sections keys of SECTIONS to show (null = the defaults)
     * @param array<string, mixed> $doc another document printed with this layout (see DocumentPdf): title, number, meta, totals, ...
     */
    public static function make(Quote $quote, ?string $locale = null, ?array $sections = null, array $doc = []): \Barryvdh\DomPDF\PDF
    {
        $quote->loadMissing(['items', 'customer', 'createdBy']);
        $locale = static::locale($quote, $locale);
        $allowed = array_keys($doc['sections'] ?? self::SECTIONS);
        $sections = $sections === null ? ($doc['default'] ?? static::defaultSections()) : array_values(array_intersect($sections, $allowed));

        $pdf = EmailTemplates::inLocale($locale, fn () => Pdf::loadView('pdf.quote', [
            'quote' => $quote,
            'locale' => $locale,
            'show' => array_fill_keys($sections, true),
            'lines' => static::lines($quote, $locale, $sections),
            'doc' => $doc,
        ])->setPaper('a4'));

        // Page numbers are drawn after rendering (no inline PHP needed in the template).
        $pdf->render();
        if (in_array('page_numbers', $sections, true)) {
            $dompdf = $pdf->getDomPDF();
            $canvas = $dompdf->getCanvas();
            $label = __('quote_pdf.page', [], $locale) . ' {PAGE_NUM} / {PAGE_COUNT}';
            $label = $locale === 'ar' ? '{PAGE_COUNT} / {PAGE_NUM} ' . ArabicShaper::shape(__('quote_pdf.page', [], $locale)) : $label;
            $x = $locale === 'ar' ? $canvas->get_width() - 110 : 40;
            $canvas->page_text($x, $canvas->get_height() - 30, $label,
                $dompdf->getFontMetrics()->getFont('DejaVu Sans'), 7.5, [0.45, 0.45, 0.45]);
        }

        return $pdf;
    }

    public static function filename(Quote $quote): string
    {
        return 'Quotation - ' . $quote->quote_number . '.pdf';
    }

    /**
     * The quote lines prepared for printing in $locale: product name, description, details and image.
     * Lines built from a quote product are re-written in the print language unless their text was
     * edited by hand (then the text is printed as written).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function lines(Quote $quote, string $locale, array $sections): array
    {
        $withDetails = in_array('details', $sections, true);
        $withImages = in_array('images', $sections, true);

        return $quote->items->sortBy([['sort_order', 'asc'], ['id', 'asc']])->values()
            ->map(function (QuoteItem $item) use ($locale, $withDetails, $withImages) {
                $line = [
                    'item' => $item,
                    'type' => $item->display_type ?: QuoteItem::TYPE_PRODUCT,
                    'name' => (string) $item->product_name,
                    'description' => (string) $item->description,
                    'variant' => null,
                    'details' => [],
                    'image' => null,
                ];
                if ($line['type'] !== QuoteItem::TYPE_PRODUCT) {
                    return $line;
                }

                $line['name'] = static::translateBaseName($line['name'], $locale);
                $group = $item->configurator_group_id ? ConfiguratorGroup::find($item->configurator_group_id) : null;
                if ($group) {
                    return static::quoteProductLine($line, $item, $group, $locale, $withDetails, $withImages);
                }

                // a website request line holding several choices
                $selections = $withDetails ? $item->normalizedSelections() : [];
                // the whole configuration in one line (older requests) or one choice of a request
                $whole = count($selections) > 1 || isset($item->options['base_price']) || empty($item->options['selections']);
                if ($selections && $whole) {
                    $veranda = __('quote_pdf.configured_veranda', [], $locale);
                    $line['variant'] = $line['name'] !== $veranda ? $veranda : null;
                }
                $line['details'] = collect($selections)->map(fn ($s) => [
                    // one choice per line: its name is already the line text
                    'title' => $whole || ! str_contains($line['description'], (string) $s['option_name'])
                        ? trim($s['group_name'] . ': ' . $s['option_name'] . (! empty($s['sub_option_name']) ? ' » ' . $s['sub_option_name'] : ''))
                        : null,
                    'specs' => $s['specs'] ?? [],
                ])->filter(fn ($d) => $d['title'] || $d['specs'])->values()->all();

                return $line;
            })->all();
    }

    private static function quoteProductLine(array $line, QuoteItem $item, ConfiguratorGroup $group, string $locale, bool $withDetails, bool $withImages): array
    {
        $options = $item->options ?? [];
        $variant = ! empty($options['variant_id']) ? ConfiguratorOption::find($options['variant_id']) : null;
        $sub = ($variant && ! empty($options['sub_option_id'])) ? ConfiguratorOption::where('parent_id', $variant->id)->find($options['sub_option_id']) : null;
        $width = (float) ($options['width'] ?? 0);
        $depth = (float) ($options['depth'] ?? 0);
        $height = isset($options['height']) ? (float) $options['height'] : null;
        $pick = fn ($model, string $field, string $l) => ConfiguratorGroup::pickLocale($model->getTranslations($field), $l);

        // name: translate when it is the product's own name in one of the languages
        $names = collect(self::LOCALES)->map(fn ($l) => trim($pick($group, 'name', $l)));
        if ($names->contains(trim($line['name']))) {
            $line['name'] = $pick($group, 'name', $locale);
        }

        // description: translate when it is the generated one (with or without the size)
        $generated = false;
        foreach (self::LOCALES as $l) {
            foreach ([[$width, $depth, $height], [0, 0, null]] as [$w, $d, $h]) {
                if (trim(QuoteResource::lineDescription($group, $variant, $sub, $w, $d, $l, $h)) === trim($line['description'])) {
                    $generated = [$w, $d, $h];
                    break 2;
                }
            }
        }
        if ($generated !== false) {
            if ($withDetails && $variant) {
                // the details block shows the variant and its characteristics: keep only size and product text
                $size = \App\Support\Dimensions::label($generated[0] ?: null, $generated[1] ?: null, $generated[2] ?: null);
                $line['description'] = trim($size . "\n" . trim($pick($group, 'description', $locale)));
            } else {
                $line['description'] = QuoteResource::lineDescription($group, $variant, $sub, $generated[0], $generated[1], $locale, $generated[2]);
            }
        }

        if ($withDetails && $variant) {
            $line['variant'] = $pick($variant, 'name', $locale) . ($sub ? ' » ' . $pick($sub, 'name', $locale) : '');
            $specs = collect($variant->attributeList($locale))->keyBy('label')
                ->merge(collect($sub?->attributeList($locale) ?? [])->keyBy('label'))->values();
            $technical = collect($variant->getVisibleTechnicalSpecsAttribute())->merge($sub?->getVisibleTechnicalSpecsAttribute() ?? [])
                ->map(fn ($spec) => ['label' => ConfiguratorGroup::pickLocale($spec['label'] ?? '', $locale), 'value' => ConfiguratorGroup::pickLocale($spec['value'] ?? '', $locale)]);
            $line['details'] = [[
                'title' => null,
                'specs' => ConfiguratorData::mergeSpecs($specs->all(), $technical->all()),
            ]];
        }

        if ($withImages) {
            foreach ([$sub, $variant, $group] as $model) {
                if ($model && ($path = static::localImage($model->image ?? null))) {
                    $line['image'] = $path;
                    break;
                }
            }
        }

        return $line;
    }

    /** The veranda line of a website request is named after the configured veranda in the request language. */
    private static function translateBaseName(string $name, string $locale): string
    {
        foreach (self::LOCALES as $l) {
            if ($name === __('quote_pdf.configured_veranda', [], $l)) {
                return __('quote_pdf.configured_veranda', [], $locale);
            }
        }

        return $name;
    }

    /** File path of an uploaded image (DomPDF reads local files, not URLs). */
    public static function localImage(?string $image): ?string
    {
        if (blank($image) || str_starts_with($image, 'http')) {
            return null;
        }
        foreach ([public_path('storage/' . ltrim($image, '/')), public_path(ltrim($image, '/'))] as $path) {
            if (is_file($path) && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'], true)) {
                return $path;
            }
        }

        return null;
    }

    private static function size(float $width, float $depth): string
    {
        $n = fn (float $v) => rtrim(rtrim(number_format($v, 2, ',', ''), '0'), ',');

        return $n($width) . ' m' . ($depth > 0 ? ' × ' . $n($depth) . ' m' : '');
    }
}
