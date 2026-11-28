<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Project;
use App\Models\Quote;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MainDashboardStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $pendingQuotes = Quote::where('status', 'pending')->count();

        return [
            Stat::make(admin_t('Total Revenue'), number_format($totalRevenue, 0) . ' €')
                ->icon('heroicon-o-banknotes')
                ->description(admin_t('Completed orders'))
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('success'),

            Stat::make(admin_t('Total Orders'), Order::count())
                ->icon('heroicon-o-shopping-cart')
                ->description(Order::where('status', 'completed')->count() . ' completed')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('primary'),

            Stat::make(admin_t('Active Projects'), Project::where('status', 'in_progress')->count())
                ->icon('heroicon-o-wrench-screwdriver')
                ->description(Project::count() . ' total projects')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('warning'),

            Stat::make(admin_t('Pending Quotes'), $pendingQuotes)
                ->icon('heroicon-o-document-text')
                ->description(Quote::count() . ' total quotes')
                ->descriptionIcon('heroicon-o-queue-list')
                ->color('danger'),
        ];
    }
}
