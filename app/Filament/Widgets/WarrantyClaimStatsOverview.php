<?php

namespace App\Filament\Widgets;

use App\Models\WarrantyClaim;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WarrantyClaimStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Claims'), WarrantyClaim::count())
                ->icon('heroicon-o-document-text')
                ->color('primary'),
            Stat::make(admin_t('Open'), WarrantyClaim::where('status', 'open')->count())
                ->icon('heroicon-o-exclamation-circle')
                ->color('warning'),
        ];
    }
}
