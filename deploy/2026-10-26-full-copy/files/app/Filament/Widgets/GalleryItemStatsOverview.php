<?php

namespace App\Filament\Widgets;

use App\Models\GalleryItem;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GalleryItemStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Items'), GalleryItem::count())
                ->icon('heroicon-o-photo')
                ->color('primary'),
            Stat::make(admin_t('Featured'), GalleryItem::where('is_featured', true)->count())
                ->icon('heroicon-o-star')
                ->color('warning'),
        ];
    }
}
