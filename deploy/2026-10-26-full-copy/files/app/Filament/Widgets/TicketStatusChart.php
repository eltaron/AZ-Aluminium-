<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\ChartWidget;

class TicketStatusChart extends ChartWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 1;

    public function getHeading(): string
    {
        return 'Tickets by Status';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $open = Ticket::where('status', 'open')->count();
        $inProgress = Ticket::where('status', 'in_progress')->count();
        $resolved = Ticket::where('status', 'resolved')->count();
        $closed = Ticket::where('status', 'closed')->count();

        return [
            'datasets' => [
                [
                    'data' => [$open, $inProgress, $resolved, $closed],
                    'backgroundColor' => ['#ef4444', '#f59e0b', '#10b981', '#6b7280'],
                    'borderColor' => ['#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                ],
            ],
            'labels' => ['Open', 'In Progress', 'Resolved', 'Closed'],
        ];
    }
}
