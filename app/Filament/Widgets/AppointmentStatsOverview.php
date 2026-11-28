<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $total = Appointment::count();
        $today = Appointment::whereDate('scheduled_at', today())->count();
        $upcoming = Appointment::whereDate('scheduled_at', '>=', today())->where('status', 'scheduled')->count();
        $completed = Appointment::where('status', 'completed')->whereMonth('completed_at', now()->month)->count();

        return [
            Stat::make(admin_t('Total Appointments'), $total)
                ->icon('heroicon-o-calendar-days')
                ->color('primary'),
            Stat::make(admin_t('Today'), $today)
                ->icon('heroicon-o-calendar')
                ->color('info'),
            Stat::make(admin_t('Upcoming'), $upcoming)
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make(admin_t('Completed (This Month)'), $completed)
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
