<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Products'), Product::count())
                ->icon('heroicon-o-cube')
                ->color('primary'),
            Stat::make(admin_t('Active'), Product::where('is_active', true)->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(admin_t('Inactive'), Product::where('is_active', false)->count())
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
