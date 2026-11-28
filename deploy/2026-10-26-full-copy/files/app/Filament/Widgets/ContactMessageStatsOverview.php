<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContactMessageStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Messages'), ContactMessage::count())
                ->icon('heroicon-o-envelope')
                ->color('primary'),
            Stat::make(admin_t('Unread'), ContactMessage::where('is_read', false)->count())
                ->icon('heroicon-o-envelope-open')
                ->color('danger'),
        ];
    }
}
