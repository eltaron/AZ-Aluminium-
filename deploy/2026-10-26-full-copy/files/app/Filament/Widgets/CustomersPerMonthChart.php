<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use Filament\Widgets\LineChartWidget;

class CustomersPerMonthChart extends LineChartWidget
{
    protected int|string|array $columnSpan = 2;

    public function getHeading(): string
    {
        return 'New Customers per Month';
    }

    protected function getData(): array
    {
        $months = collect(range(1, 12))->map(fn ($m) =>
            Customer::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $m)->count()
        );

        return [
            'datasets' => [
                [
                    'label' => admin_t('Customers'),
                    'data' => $months->values()->toArray(),
                    'borderColor' => '#1b405e',
                    'backgroundColor' => 'rgba(27, 64, 94, 0.1)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => collect(range(1, 12))->map(fn ($m) => \Carbon\Carbon::create()->month($m)->format('M'))->toArray(),
        ];
    }
}
