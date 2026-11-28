<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Customer;
use Carbon\Carbon;

class CalendarService
{
    public function createCalendarEvent(Appointment $appointment): void
    {
        if (!config('services.google.calendar_id')) {
            return;
        }

        try {
            $googleEvent = new \Spatie\GoogleCalendar\Event();
            $googleEvent->name = $appointment->title ?? 'Appointment #' . $appointment->id;
            $googleEvent->description = $appointment->notes ?? '';
            $googleEvent->startDateTime = Carbon::parse($appointment->start_time);
            $googleEvent->endDateTime = Carbon::parse($appointment->end_time ?? $appointment->start_time)->addHour();

            if ($appointment->customer) {
                $googleEvent->addAttendee([
                    'email' => $appointment->customer->email,
                    'name' => $appointment->customer->contact_name ?? $appointment->customer->company_name,
                ]);
            }

            $googleEvent->save();

            $appointment->update(['google_event_id' => $googleEvent->id]);
        } catch (\Exception $e) {
            \Log::error('Google Calendar sync failed: ' . $e->getMessage());
        }
    }

    public function updateCalendarEvent(Appointment $appointment): void
    {
        if (!$appointment->google_event_id) {
            $this->createCalendarEvent($appointment);
            return;
        }

        try {
            $googleEvent = \Spatie\GoogleCalendar\Event::find($appointment->google_event_id);
            if ($googleEvent) {
                $googleEvent->name = $appointment->title ?? 'Appointment #' . $appointment->id;
                $googleEvent->startDateTime = Carbon::parse($appointment->start_time);
                $googleEvent->endDateTime = Carbon::parse($appointment->end_time ?? $appointment->start_time)->addHour();
                $googleEvent->save();
            }
        } catch (\Exception $e) {
            \Log::error('Google Calendar update failed: ' . $e->getMessage());
        }
    }

    public function deleteCalendarEvent(Appointment $appointment): void
    {
        if (!$appointment->google_event_id) return;

        try {
            $googleEvent = \Spatie\GoogleCalendar\Event::find($appointment->google_event_id);
            if ($googleEvent) {
                $googleEvent->delete();
            }
        } catch (\Exception $e) {
            \Log::error('Google Calendar delete failed: ' . $e->getMessage());
        }
    }

    public function getCalendarEvents(Carbon $start, Carbon $end): array
    {
        try {
            return \Spatie\GoogleCalendar\Event::get($start, $end);
        } catch (\Exception $e) {
            \Log::error('Google Calendar fetch failed: ' . $e->getMessage());
            return [];
        }
    }
}
