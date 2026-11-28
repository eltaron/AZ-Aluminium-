<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectStatusChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    public function getHeading(): string
    {
        return 'Projects by Status';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $planned = Project::where('status', 'planned')->count();
        $inProgress = Project::where('status', 'in_progress')->count();
        $completed = Project::where('status', 'completed')->count();
        $onHold = Project::where('status', 'on_hold')->count();

        return [
            'datasets' => [
                [
                    'data' => [$planned, $inProgress, $completed, $onHold],
                    'backgroundColor' => ['#3b82f6', '#f59e0b', '#10b981', '#64748b'],
                    'borderColor' => ['#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                ],
            ],
            'labels' => ['Planned', 'In Progress', 'Completed', 'On Hold'],
        ];
    }
}
