<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\ProductCategory;
use Filament\Widgets\BarChartWidget;

class ProductsByCategoryChart extends BarChartWidget
{
    protected int|string|array $columnSpan = 2;

    public function getHeading(): string
    {
        return 'Products by Category';
    }

    protected function getData(): array
    {
        $categories = ProductCategory::withCount('products')->get();

        return [
            'datasets' => [
                [
                    'label' => admin_t('Products'),
                    'data' => $categories->pluck('products_count')->toArray(),
                    'backgroundColor' => '#1b405e',
                    'borderColor' => '#1b405e',
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }
}
