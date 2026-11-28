<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\LineChartWidget;

class OrdersChart extends LineChartWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 2;

    public function getHeading(): string
    {
        return 'Orders per Month';
    }

    protected function getData(): array
    {
        $months = collect(range(1, 12))->map(function ($month) {
            return Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $month)
                ->count();
        });

        $labels = collect(range(1, 12))->map(function ($month) {
            return \Carbon\Carbon::create()->month($month)->format('M');
        });

        return [
            'datasets' => [
                [
                    'label' => admin_t('Orders'),
                    'data' => $months->values()->toArray(),
                    'borderColor' => '#1b405e',
                    'backgroundColor' => 'rgba(27, 64, 94, 0.1)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels->values()->toArray(),
        ];
    }
}
