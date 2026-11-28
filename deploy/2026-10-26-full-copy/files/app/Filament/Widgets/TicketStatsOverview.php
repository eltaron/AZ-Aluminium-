<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TicketStatsOverview extends StatsOverviewWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Tickets'), Ticket::count())
                ->icon('heroicon-o-lifebuoy')
                ->color('primary'),
            Stat::make(admin_t('Open'), Ticket::where('status', 'open')->count())
                ->icon('heroicon-o-exclamation-circle')
                ->color('danger'),
            Stat::make(admin_t('In Progress'), Ticket::where('status', 'in_progress')->count())
                ->icon('heroicon-o-cog-6-tooth')
                ->color('warning'),
            Stat::make(admin_t('Resolved'), Ticket::where('status', 'resolved')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
