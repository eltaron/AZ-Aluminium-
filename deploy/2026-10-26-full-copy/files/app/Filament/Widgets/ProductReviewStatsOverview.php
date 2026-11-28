<?php

namespace App\Filament\Widgets;

use App\Models\ProductReview;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductReviewStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Reviews'), ProductReview::count())
                ->icon('heroicon-o-star')
                ->color('primary'),
            Stat::make(admin_t('Pending Approval'), ProductReview::where('is_approved', false)->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
        ];
    }
}
