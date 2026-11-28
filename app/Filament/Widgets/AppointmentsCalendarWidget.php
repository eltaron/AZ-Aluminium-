<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use Filament\Widgets\Widget;

class AppointmentsCalendarWidget extends Widget
{
    protected static string $view = 'filament.widgets.appointments-calendar';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 9;

    public function getHeading(): string
    {
        return 'Appointments Calendar';
    }

    public function getAppointments(): array
    {
        return Appointment::with(['customer', 'assignedTo'])->get()->map(function ($appointment) {
            return [
                'id' => $appointment->id,
                'title' => $appointment->customer?->company_name ?? 'Appointment #' . $appointment->id . ' (' . ucfirst($appointment->type ?? 'general') . ')',
                'start' => $appointment->scheduled_at?->toIso8601String(),
                'end' => $appointment->completed_at?->toIso8601String(),
                'customer' => $appointment->customer?->company_name ?? 'N/A',
                'assigned_to' => $appointment->assignedTo?->name ?? 'Unassigned',
                'type' => $appointment->type ?? 'general',
                'color' => match ($appointment->type ?? 'general') {
                    'survey' => '#3b82f6',
                    'installation' => '#10b981',
                    'inspection' => '#f59e0b',
                    'maintenance' => '#6b7280',
                    default => '#6b7280',
                },
            ];
        })->toArray();
    }

    public function checkConflict($startTime, $endTime, $assignedTo): array
    {
        $conflicts = Appointment::where('assigned_to', $assignedTo)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime]);
            })->get();

        return ['has_conflict' => $conflicts->isNotEmpty(), 'conflicts' => $conflicts->toArray()];
    }
}
