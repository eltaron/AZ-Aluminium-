<?php

namespace App\Filament\Widgets;

use App\Models\Supplier;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SupplierStatsOverview extends StatsOverviewWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Suppliers'), Supplier::count())
                ->icon('heroicon-o-truck')
                ->color('primary'),
            Stat::make(admin_t('Active'), Supplier::where('is_active', true)->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(admin_t('Inactive'), Supplier::where('is_active', false)->count())
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
