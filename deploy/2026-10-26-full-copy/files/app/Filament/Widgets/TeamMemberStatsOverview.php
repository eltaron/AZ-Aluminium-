<?php

namespace App\Filament\Widgets;

use App\Models\TeamMember;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TeamMemberStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Members'), TeamMember::count())
                ->icon('heroicon-o-user-group')
                ->color('primary'),
            Stat::make(admin_t('Active'), TeamMember::where('is_active', true)->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
