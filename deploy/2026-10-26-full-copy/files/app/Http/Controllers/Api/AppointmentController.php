<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Jobs\SyncGoogleCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Appointment::with(['customer', 'assignedTo']);
        if ($request->start) $query->where('start_time', '>=', $request->start);
        if ($request->end) $query->where('end_time', '<=', $request->end);
        if ($request->assigned_to) $query->where('assigned_to', $request->assigned_to);
        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $appointment = Appointment::create($request->validate([
            'customer_id' => 'required|exists:customers,id',
            'title' => 'required|max:255',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
            'type' => 'nullable|in:survey,installation,inspection',
        ]));

        if ($appointment->customer) {
            app(\App\Services\NotificationService::class)->customerNotice(
                $appointment->customer,
                'Appointment Scheduled',
                "Your appointment \"{$appointment->title}\" is scheduled for {$appointment->start_time->format('d M Y, H:i')}.",
                'appointment',
                url('/customer/appointments')
            );
        }

        SyncGoogleCalendar::dispatch($appointment, 'create');

        return response()->json($appointment, 201);
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $appointment->update($request->all());
        SyncGoogleCalendar::dispatch($appointment, 'update');
        return response()->json($appointment);
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        SyncGoogleCalendar::dispatch($appointment, 'delete');
        $appointment->delete();
        return response()->json(null, 204);
    }

    public function reschedule(Request $request, Appointment $appointment): JsonResponse
    {
        $appointment->update($request->validate(['start_time' => 'required|date', 'end_time' => 'nullable|date']));
        SyncGoogleCalendar::dispatch($appointment, 'update');
        return response()->json($appointment);
    }
}
