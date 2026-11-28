<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        return [
            Stat::make(admin_t('Total Orders'), Order::count())
                ->icon('heroicon-o-shopping-cart')
                ->color('primary'),
            Stat::make(admin_t('Pending'), Order::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make(admin_t('Completed'), Order::where('status', 'completed')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(admin_t('Revenue'), number_format($totalRevenue, 0) . ' €')
                ->icon('heroicon-o-banknotes')
                ->color('success'),
        ];
    }
}
