<?php

namespace App\Filament\Widgets;

use App\Models\Conversation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ConversationStatsOverview extends StatsOverviewWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Active Conversations'), Conversation::where('status', 'active')->count())
                ->icon('heroicon-o-inbox')
                ->color('primary'),
            Stat::make(admin_t('Leads'), Conversation::where('lifecycle_stage', 'lead')->count())
                ->icon('heroicon-o-user-plus')
                ->color('gray'),
            Stat::make(admin_t('Won'), Conversation::where('lifecycle_stage', 'won')->count())
                ->icon('heroicon-o-check-badge')
                ->color('success'),
        ];
    }
}
