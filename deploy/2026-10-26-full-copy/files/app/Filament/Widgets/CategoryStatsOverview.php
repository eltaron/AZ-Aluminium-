<?php

namespace App\Filament\Widgets;

use App\Models\ProductCategory;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CategoryStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Categories'), ProductCategory::count())
                ->icon('heroicon-o-rectangle-group')
                ->color('primary'),
        ];
    }
}
