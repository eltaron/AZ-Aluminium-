<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InvoiceStatsOverview extends StatsOverviewWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Invoices'), Invoice::count())
                ->icon('heroicon-o-document-text')
                ->color('primary'),
            Stat::make(admin_t('Paid'), Invoice::where('status', 'paid')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(admin_t('Pending'), Invoice::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make(admin_t('Overdue'), Invoice::where('status', 'overdue')->count())
                ->icon('heroicon-o-exclamation-circle')
                ->color('danger'),
        ];
    }
}
