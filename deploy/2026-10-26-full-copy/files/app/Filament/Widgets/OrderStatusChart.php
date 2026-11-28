<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected int|string|array $columnSpan = 1;

    public function getHeading(): string
    {
        return 'Orders by Status';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $statuses = ['pending', 'confirmed', 'in_production', 'completed', 'cancelled'];
        $counts = [];
        foreach ($statuses as $status) {
            $counts[] = Order::where('status', $status)->count();
        }

        return [
            'datasets' => [
                [
                    'data' => $counts,
                    'backgroundColor' => ['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#ef4444'],
                ],
            ],
            'labels' => ['Pending', 'Confirmed', 'In Production', 'Completed', 'Cancelled'],
        ];
    }
}
