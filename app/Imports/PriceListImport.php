<?php

namespace App\Imports;

use App\Exports\PriceListExport;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Reads a price list sheet (see PriceListExport for the layout) for a system ($productId, null = general list)
 * or a quote product ($groupId). Every row is validated first; nothing is written when a row is wrong.
 * Older files with a "price_per_m2" column and no variant / price_unit columns are still accepted.
 */
class PriceListImport implements WithHeadingRow
{
    /** @var array<int, string> Row number => problem */
    public array $errors = [];

    public int $imported = 0;

    public function __construct(private ?int $productId, private bool $replace = true, private ?int $groupId = null)
    {
    }

    public function import(string $path): bool
    {
        $rows = Excel::toArray($this, $path)[0] ?? [];
        $variants = $this->groupId ? $this->variantLookup() : [];
        $tiers = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // heading row is line 1
            $row['price_per_unit'] ??= $row['price_per_m2'] ?? null;

            $values = [];
            foreach (PriceListExport::NUMBERS as $column) {
                $raw = $row[$column] ?? null;
                $values[$column] = is_string($raw) ? str_replace([' ', ','], ['', '.'], trim($raw)) : $raw;
            }
            $variant = trim((string) ($row['variant'] ?? ''));
            $unit = Str::lower(trim((string) ($row['price_unit'] ?? ''))) ?: 'm2';

            if ($variant === '' && collect($values)->every(fn ($v) => $v === null || $v === '')) {
                continue; // empty line
            }
            // empty cells: no rate, no lower limit, no upper limit
            foreach (['price_per_unit' => 0, 'min_width' => 0, 'min_depth' => 0, 'min_height' => 0, 'max_width' => 999, 'max_depth' => 999, 'max_height' => 999] as $column => $empty) {
                if ($values[$column] === null || $values[$column] === '') {
                    $values[$column] = $empty;
                }
            }
            foreach ($values as $column => $value) {
                if (! is_numeric($value) || $value < 0) {
                    $this->errors[$line] = "\"{$column}\" must be a number ≥ 0";
                    continue 2;
                }
            }
            if ($values['min_width'] > $values['max_width'] || $values['min_depth'] > $values['max_depth'] || $values['min_height'] > $values['max_height']) {
                $this->errors[$line] = 'min must not be greater than max';
                continue;
            }
            $unit = ['m²' => 'm2', 'meter' => 'width', 'metre' => 'width', 'stuk' => 'piece', 'fixed' => 'piece'][$unit] ?? $unit;
            if (! array_key_exists($unit, ConfiguratorPricing::UNITS)) {
                $this->errors[$line] = '"price_unit" must be one of: ' . implode(', ', array_keys(ConfiguratorPricing::UNITS));
                continue;
            }

            $optionId = null;
            if ($variant !== '') {
                if (! $this->groupId) {
                    $this->errors[$line] = 'a system price list has no variants; leave "variant" empty';
                    continue;
                }
                $optionId = $variants[$this->normalize($variant)] ?? null;
                if (! $optionId) {
                    $this->errors[$line] = "unknown variant \"{$variant}\"";
                    continue;
                }
            }

            $tiers[] = [
                'min_width' => (float) $values['min_width'],
                'max_width' => (float) $values['max_width'],
                'min_depth' => (float) $values['min_depth'],
                'max_depth' => (float) $values['max_depth'],
                'min_height' => (float) $values['min_height'],
                'max_height' => (float) $values['max_height'],
                'base_price' => (float) $values['base_price'],
                'price_per_m2' => (float) $values['price_per_unit'],
                'price_unit' => $unit,
                'product_id' => $this->groupId ? null : $this->productId,
                'group_id' => $this->groupId,
                'option_id' => $optionId,
            ];
        }

        if (! $tiers && ! $this->errors) {
            $this->errors[0] = 'the file contains no price rows';
        }
        if ($this->errors) {
            return false;
        }

        DB::transaction(function () use ($tiers) {
            if ($this->replace) {
                ConfiguratorPricing::query()
                    ->when(
                        $this->groupId,
                        fn ($q) => $q->where('group_id', $this->groupId),
                        fn ($q) => $q->whereNull('group_id')->when($this->productId, fn ($q) => $q->where('product_id', $this->productId), fn ($q) => $q->whereNull('product_id')),
                    )
                    ->delete();
            }
            foreach ($tiers as $tier) {
                ConfiguratorPricing::create($tier);
            }
        });
        $this->imported = count($tiers);

        return true;
    }

    /** Variant names in every language ("Parent > Sub" for sub-options) => option id. */
    private function variantLookup(): array
    {
        $map = [];
        $options = ConfiguratorOption::with('parent')->where('group_id', $this->groupId)->get();
        foreach ($options as $option) {
            foreach (array_filter($option->getTranslations('name')) as $name) {
                if ($option->parent_id && $option->parent) {
                    foreach (array_filter($option->parent->getTranslations('name')) as $parentName) {
                        $map[$this->normalize($parentName . ' > ' . $name)] = $option->id;
                    }
                } else {
                    $map[$this->normalize($name)] = $option->id;
                }
            }
        }

        return $map;
    }

    private function normalize(string $name): string
    {
        return Str::lower(preg_replace('/\s*>\s*/', '>', preg_replace('/\s+/', ' ', trim($name))));
    }
}
