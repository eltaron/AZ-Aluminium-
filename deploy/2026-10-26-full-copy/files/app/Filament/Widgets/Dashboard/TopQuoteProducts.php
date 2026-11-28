<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\QuoteItem;
use Filament\Widgets\ChartWidget;

/** Products / systems with the highest quoted amount in the last 90 days. */
class TopQuoteProducts extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 1];

    protected static ?string $maxHeight = '300px';

    public function getHeading(): string
    {
        return admin_t('Top products (90 days)');
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $rows = QuoteItem::query()
            ->where(fn ($q) => $q->whereNull('display_type')->orWhere('display_type', 'product'))
            ->where('created_at', '>=', now()->subDays(90))
            ->selectRaw('product_name, SUM(subtotal) as amount')
            ->groupBy('product_name')
            ->orderByDesc('amount')
            ->limit(7)
            ->get();

        return [
            'datasets' => [[
                'label' => admin_t('Quoted amount'),
                'data' => $rows->map(fn ($r) => round((float) $r->amount, 2))->all(),
                'backgroundColor' => ['#1b405e', '#2563eb', '#0ea5e9', '#14b8a6', '#10b981', '#f59e0b', '#f97316'],
                'borderRadius' => 6,
            ]],
            'labels' => $rows->map(fn ($r) => \Illuminate\Support\Str::limit($r->product_name ?: '—', 22))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y', 'plugins' => ['legend' => ['display' => false]]];
    }
}
