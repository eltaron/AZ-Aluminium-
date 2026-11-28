<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProjectStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Projects'), Project::count())
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('primary'),
            Stat::make(admin_t('In Progress'), Project::where('status', 'in_progress')->count())
                ->icon('heroicon-o-play')
                ->color('info'),
            Stat::make(admin_t('Completed'), Project::where('status', 'completed')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(admin_t('On Hold'), Project::where('status', 'on_hold')->count())
                ->icon('heroicon-o-pause')
                ->color('warning'),
        ];
    }
}
