<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RoleStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Roles'), \Spatie\Permission\Models\Role::count())
                ->icon('heroicon-o-key')
                ->color('primary'),
        ];
    }
}
