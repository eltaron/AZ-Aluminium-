<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class InvoiceStatusChart extends ChartWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 1;

    public function getHeading(): string
    {
        return 'Invoices by Status';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $pending = Invoice::where('status', 'pending')->count();
        $paid = Invoice::where('status', 'paid')->count();
        $partial = Invoice::where('status', 'partial')->count();
        $overdue = Invoice::where('status', 'overdue')->count();
        $cancelled = Invoice::where('status', 'cancelled')->count();

        return [
            'datasets' => [
                [
                    'data' => [$pending, $paid, $partial, $overdue, $cancelled],
                    'backgroundColor' => ['#f59e0b', '#10b981', '#3b82f6', '#ef4444', '#6b7280'],
                    'borderColor' => ['#ffffff', '#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                ],
            ],
            'labels' => ['Pending', 'Paid', 'Partial', 'Overdue', 'Cancelled'],
        ];
    }
}
