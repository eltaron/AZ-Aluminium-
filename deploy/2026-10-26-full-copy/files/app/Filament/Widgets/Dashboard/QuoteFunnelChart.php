<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Quote;
use App\Support\EmailTemplates;
use Filament\Widgets\ChartWidget;

/** Where the quotes are now (all statuses, translated). */
class QuoteFunnelChart extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 1];

    protected static ?string $maxHeight = '300px';

    private const COLORS = [
        'draft' => '#94a3b8', 'pending' => '#f59e0b', 'sent' => '#3b82f6', 'viewed' => '#06b6d4', 'active' => '#6366f1',
        'negotiating' => '#f97316', 'under_review' => '#a855f7', 'accepted' => '#10b981', 'in_execution' => '#14b8a6',
        'completed' => '#059669', 'rejected' => '#ef4444', 'expired' => '#64748b', 'cancelled' => '#9ca3af',
    ];

    public function getHeading(): string
    {
        return admin_t('Quotes by status');
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $counts = Quote::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status')
            ->sortKeysUsing(fn ($a, $b) => array_search($a, array_keys(self::COLORS)) <=> array_search($b, array_keys(self::COLORS)));

        return [
            'datasets' => [[
                'data' => $counts->values()->all(),
                'backgroundColor' => $counts->keys()->map(fn ($s) => self::COLORS[$s] ?? '#cbd5e1')->all(),
                'borderWidth' => 0,
            ]],
            'labels' => $counts->keys()->map(fn ($s) => EmailTemplates::status($s))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['position' => 'bottom']], 'cutout' => '62%', 'scales' => ['x' => ['display' => false], 'y' => ['display' => false]]];
    }
}
