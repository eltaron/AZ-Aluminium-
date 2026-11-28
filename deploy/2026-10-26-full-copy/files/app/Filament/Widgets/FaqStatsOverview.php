<?php

namespace App\Filament\Widgets;

use App\Models\Faq;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FaqStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total FAQs'), Faq::count())
                ->icon('heroicon-o-question-mark-circle')
                ->color('primary'),
        ];
    }
}
