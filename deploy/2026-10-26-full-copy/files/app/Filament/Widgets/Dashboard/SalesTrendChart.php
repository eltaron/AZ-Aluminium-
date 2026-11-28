<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Invoice;
use App\Models\Quote;
use Filament\Widgets\ChartWidget;

/** Quoted, won and invoiced amounts per month over the last 12 months. */
class SalesTrendChart extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 2];

    protected static ?string $maxHeight = '300px';

    public function getHeading(): string
    {
        return admin_t('Sales over the last 12 months');
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $months = collect(range(11, 0))->map(fn ($i) => now()->subMonthsNoOverflow($i)->startOfMonth());
        $sum = fn ($query, string $column, $m) => round((float) (clone $query)->whereYear($column, $m->year)->whereMonth($column, $m->month)->sum('total'), 2);

        return [
            'datasets' => [
                ['label' => admin_t('Quoted'), 'data' => $months->map(fn ($m) => $sum(Quote::query(), 'created_at', $m))->all(),
                    'borderColor' => '#94a3b8', 'backgroundColor' => 'rgba(148, 163, 184, .15)', 'fill' => true, 'tension' => .35],
                ['label' => admin_t('Won'), 'data' => $months->map(fn ($m) => $sum(Quote::whereIn('status', ['accepted', 'completed', 'in_execution', 'under_review']), 'accepted_at', $m))->all(),
                    'borderColor' => '#10b981', 'backgroundColor' => 'rgba(16, 185, 129, .12)', 'fill' => true, 'tension' => .35],
                ['label' => admin_t('Invoiced'), 'data' => $months->map(fn ($m) => $sum(Invoice::query(), 'issue_date', $m))->all(),
                    'borderColor' => '#3b82f6', 'backgroundColor' => 'rgba(59, 130, 246, .12)', 'fill' => true, 'tension' => .35],
            ],
            'labels' => $months->map(fn ($m) => $m->locale(app()->getLocale())->translatedFormat('M Y'))->all(),
        ];
    }
}
