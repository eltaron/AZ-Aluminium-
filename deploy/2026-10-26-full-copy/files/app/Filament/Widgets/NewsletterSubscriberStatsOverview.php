<?php

namespace App\Filament\Widgets;

use App\Models\NewsletterSubscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsletterSubscriberStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Subscribers'), NewsletterSubscriber::count())
                ->icon('heroicon-o-megaphone')
                ->color('primary'),
        ];
    }
}
