<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CustomerStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $newThisMonth = Customer::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        return [
            Stat::make(admin_t('Total Customers'), Customer::count())
                ->icon('heroicon-o-building-office')
                ->color('primary'),
            Stat::make(admin_t('New This Month'), $newThisMonth)
                ->icon('heroicon-o-user-plus')
                ->color('success'),
        ];
    }
}
