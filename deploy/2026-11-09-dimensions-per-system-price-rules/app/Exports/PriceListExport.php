<?php

namespace App\Exports;

use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * A price list as an Excel sheet: the list of a system (width × depth) or of a quote product
 * (optionally per variant). With $template = true it contains example rows. The same layout
 * is read back by App\Imports\PriceListImport.
 *
 * price = base_price + price_per_unit × (m² | metres of width | metres of depth | nothing) — see price_unit.
 */
class PriceListExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithTitle, WithStrictNullComparison
{
    public const COLUMNS = ['variant', 'min_width', 'max_width', 'min_depth', 'max_depth', 'min_height', 'max_height', 'base_price', 'price_per_unit', 'price_unit'];

    public const NUMBERS = ['min_width', 'max_width', 'min_depth', 'max_depth', 'min_height', 'max_height', 'base_price', 'price_per_unit'];

    public function __construct(private ?int $productId = null, private bool $template = false, private ?int $groupId = null)
    {
    }

    public function headings(): array
    {
        return self::COLUMNS;
    }

    public function array(): array
    {
        if ($this->template) {
            return $this->templateRows();
        }

        return ConfiguratorPricing::query()
            ->with('option')
            ->when(
                $this->groupId,
                fn ($q) => $q->where('group_id', $this->groupId),
                fn ($q) => $q->whereNull('group_id')->when($this->productId, fn ($q) => $q->where('product_id', $this->productId), fn ($q) => $q->whereNull('product_id')),
            )
            ->orderBy('option_id')->orderBy('min_width')->orderBy('min_depth')->orderBy('min_height')
            ->get()
            ->map(fn (ConfiguratorPricing $tier) => [
                $tier->option ? self::variantName($tier->option) : '',
                (float) $tier->min_width, (float) $tier->max_width, (float) $tier->min_depth, (float) $tier->max_depth,
                (float) $tier->min_height, (float) $tier->max_height,
                (float) $tier->base_price, (float) $tier->price_per_m2, $tier->price_unit ?: 'm2',
            ])
            ->all();
    }

    private function templateRows(): array
    {
        $group = $this->groupId ? ConfiguratorGroup::with('options')->find($this->groupId) : null;
        if (! $group) {
            // system / veranda frame: price by width × depth
            return [
                ['', 2, 4, 2, 3, 0, 999, 2800, 0, 'm2'],
                ['', 2, 4, 3, 4, 0, 999, 3200, 0, 'm2'],
                ['', 4, 6, 2, 3, 0, 999, 3400, 0, 'm2'],
                ['', 4, 6, 3, 4, 0, 999, 3900, 150, 'm2'],
            ];
        }

        // quote product: one example block per variant (empty variant = applies to all variants)
        $rows = [['', 0, 99, 0, 99, 0, 999, (float) $group->sale_price, 0, 'piece']];
        foreach ($group->options->whereNull('parent_id')->take(6) as $option) {
            $name = self::variantName($option);
            $rows[] = [$name, 0, 4, 0, 99, 0, 999, 300, 120, 'width'];
            $rows[] = [$name, 4.01, 8, 0, 99, 0, 999, 450, 110, 'width'];
        }

        return $rows;
    }

    public static function variantName(ConfiguratorOption $option): string
    {
        $name = ConfiguratorGroup::pickLocale($option->getTranslations('name'));

        return $option->parent_id && $option->parent ? ConfiguratorGroup::pickLocale($option->parent->getTranslations('name')) . ' > ' . $name : $name;
    }

    public function title(): string
    {
        return 'Price list';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DCE6F1']]]];
    }
}
