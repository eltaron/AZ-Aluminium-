<?php

namespace App\Filament\Widgets;

use App\Models\Quote;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuoteStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Quotes'), Quote::count())
                ->icon('heroicon-o-document-text')
                ->color('primary'),
            Stat::make(admin_t('Pending'), Quote::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make(admin_t('Accepted'), Quote::where('status', 'accepted')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(admin_t('Rejected'), Quote::where('status', 'rejected')->count())
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
