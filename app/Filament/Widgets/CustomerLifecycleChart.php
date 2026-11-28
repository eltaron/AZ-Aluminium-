<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use Filament\Widgets\ChartWidget;

class CustomerLifecycleChart extends ChartWidget
{
    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = 1;

    public function getHeading(): string
    {
        return 'Customer Lifecycle';
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $stages = ['lead', 'contacted', 'qualified', 'quoted', 'negotiating', 'won', 'lost'];
        $counts = [];
        foreach ($stages as $stage) {
            $counts[] = Customer::where('lifecycle_stage', $stage)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => admin_t('Customers'),
                    'data' => $counts,
                    'backgroundColor' => ['#9ca3af', '#60a5fa', '#8b5cf6', '#f59e0b', '#f97316', '#10b981', '#ef4444'],
                ],
            ],
            'labels' => ['Lead', 'Contacted', 'Qualified', 'Quoted', 'Negotiating', 'Won', 'Lost'],
        ];
    }
}
