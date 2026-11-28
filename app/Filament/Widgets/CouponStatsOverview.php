<?php

namespace App\Filament\Widgets;

use App\Models\Coupon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CouponStatsOverview extends StatsOverviewWidget
{
    protected static ?string $pollingInterval = null;
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Coupons'), Coupon::count())
                ->icon('heroicon-o-ticket')
                ->color('primary'),
            Stat::make(admin_t('Active'), Coupon::where('is_active', true)->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
