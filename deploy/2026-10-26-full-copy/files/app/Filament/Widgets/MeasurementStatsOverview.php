<?php

namespace App\Filament\Widgets;

use App\Models\Measurement;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MeasurementStatsOverview extends StatsOverviewWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Measurements'), Measurement::count())
                ->icon('heroicon-o-document-text')
                ->color('primary'),
            Stat::make(admin_t('This Month'), Measurement::whereMonth('created_at', now()->month)->count())
                ->icon('heroicon-o-calendar')
                ->color('success'),
        ];
    }
}
