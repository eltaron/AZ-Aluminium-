<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Users'), User::count())
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make(admin_t('Admins'), User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->count())
                ->icon('heroicon-o-shield-check')
                ->color('warning'),
            Stat::make(admin_t('Employees'), User::whereHas('roles', fn($q) => $q->where('name', 'employee'))->count())
                ->icon('heroicon-o-user-group')
                ->color('info'),
        ];
    }
}
