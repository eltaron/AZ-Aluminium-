<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\LineChartWidget;

class RevenueChart extends LineChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 2;

    public function getHeading(): string
    {
        return 'Monthly Revenue (€)';
    }

    protected function getData(): array
    {
        $months = collect(range(1, 12))->map(function ($month) {
            return Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $month)
                ->where('status', 'completed')
                ->sum('total');
        });

        $labels = collect(range(1, 12))->map(function ($month) {
            return \Carbon\Carbon::create()->month($month)->format('M');
        });

        return [
            'datasets' => [
                [
                    'label' => admin_t('Revenue'),
                    'data' => $months->values()->toArray(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels->values()->toArray(),
        ];
    }
}
