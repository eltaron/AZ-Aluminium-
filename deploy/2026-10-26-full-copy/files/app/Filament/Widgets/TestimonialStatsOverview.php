<?php

namespace App\Filament\Widgets;

use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TestimonialStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(admin_t('Total Testimonials'), Testimonial::count())
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('primary'),
        ];
    }
}
