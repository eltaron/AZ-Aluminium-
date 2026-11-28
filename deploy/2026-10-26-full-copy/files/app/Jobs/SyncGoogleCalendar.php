<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\CalendarService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncGoogleCalendar implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Appointment $appointment, public string $action = 'create') {}

    public function handle(CalendarService $calendarService): void
    {
        match ($this->action) {
            'create' => $calendarService->createCalendarEvent($this->appointment),
            'update' => $calendarService->updateCalendarEvent($this->appointment),
            'delete' => $calendarService->deleteCalendarEvent($this->appointment),
            default => null,
        };
    }
}
