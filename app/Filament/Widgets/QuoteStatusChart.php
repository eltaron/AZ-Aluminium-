<?php

namespace App\Filament\Widgets;

use App\Models\Quote;
use Filament\Widgets\ChartWidget;

class QuoteStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    public function getHeading(): string
    {
        return 'Quotes by Status';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $draft = Quote::where('status', 'draft')->count();
        $pending = Quote::where('status', 'pending')->count();
        $sent = Quote::where('status', 'sent')->count();
        $viewed = Quote::where('status', 'viewed')->count();
        $accepted = Quote::where('status', 'accepted')->count();
        $rejected = Quote::where('status', 'rejected')->count();

        return [
            'datasets' => [
                [
                    'data' => [$draft, $pending, $sent, $viewed, $accepted, $rejected],
                    'backgroundColor' => ['#6b7280', '#f59e0b', '#3b82f6', '#eab308', '#10b981', '#ef4444'],
                    'borderColor' => ['#ffffff', '#ffffff', '#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                ],
            ],
            'labels' => ['Draft', 'Pending', 'Sent', 'Viewed', 'Accepted', 'Rejected'],
        ];
    }
}
