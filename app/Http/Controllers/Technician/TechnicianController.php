<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TechnicianController extends Controller
{
    private function getUser()
    {
        $user = Auth::user();
        if (!$user) abort(403);
        return $user;
    }

    public function startAppointment(Request $request, Appointment $appointment)
    {
        $user = $this->getUser();
        if ($appointment->assigned_to !== $user->id) abort(403);

        $appointment->update([
            'status' => 'in_progress',
            'started_at' => now(),
            'notes' => $request->input('note', $appointment->notes),
        ]);

        return response()->json(['success' => true, 'message' => __('frontend.messages.visit_started')]);
    }

    public function completeAppointment(Request $request, Appointment $appointment)
    {
        $user = $this->getUser();
        if ($appointment->assigned_to !== $user->id) abort(403);

        $appointment->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => __('frontend.messages.appointment_completed')]);
    }

    public function reportIssue(Request $request, Appointment $appointment)
    {
        $user = $this->getUser();
        if ($appointment->assigned_to !== $user->id) abort(403);

        $request->validate([
            'issue_type' => 'nullable|string|max:255',
            'description' => 'required|string|max:5000',
        ]);

        $appointment->update([
            'notes' => trim(($appointment->notes ?? '') . "\n[ISSUE: {$request->issue_type}] {$request->description}"),
            'status' => 'issue_reported',
        ]);

        return response()->json(['success' => true, 'message' => __('frontend.messages.issue_reported')]);
    }

    public function updateProjectProgress(Request $request, Project $project)
    {
        $user = $this->getUser();
        if ($project->assigned_to !== $user->id) abort(403);

        $request->validate(['progress' => 'required|integer|min:0|max:100']);

        $project->update(['progress' => $request->progress]);
        if ($request->progress >= 100) {
            $project->update(['status' => 'completed']);
        }

        return response()->json(['success' => true, 'message' => __('frontend.messages.progress_updated'), 'progress' => $request->progress]);
    }

    public function addProjectNote(Request $request, Project $project)
    {
        $user = $this->getUser();
        if ($project->assigned_to !== $user->id) abort(403);

        $request->validate(['note' => 'required|string|max:5000']);

        $raw = $project->getRawOriginal('notes');
        $notes = is_string($raw) && $raw !== '' ? (json_decode($raw, true) ?: []) : [];
        if (! is_array($notes)) {
            $notes = [];
        }
        $notes[] = ['text' => $request->note, 'created_at' => now()->toDateTimeString()];
        $project->update(['notes' => $notes]);

        return response()->json(['success' => true, 'message' => __('frontend.messages.note_saved')]);
    }

    public function replyTicket(Request $request, Ticket $ticket)
    {
        $user = $this->getUser();

        $request->validate(['message' => 'required|string|max:5000']);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        return response()->json(['success' => true, 'message' => __('frontend.messages.reply_sent')]);
    }

    public function markNotificationRead(Request $request, $id)
    {
        $user = $this->getUser();
        $notification = $user->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        $user = $this->getUser();
        $user->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }

    public function updateProfile(Request $request)
    {
        $user = $this->getUser();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'vehicle_plate' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:255',
        ]);

        $user->update($request->only(['name', 'phone', 'vehicle_plate', 'department']));

        return response()->json(['success' => true, 'message' => __('frontend.messages.profile_updated')]);
    }

    public function changePassword(Request $request)
    {
        $user = $this->getUser();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.current_password_is_incorrect')], 422);
        }

        $user->forceFill([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ])->save();

        return response()->json(['success' => true, 'message' => __('frontend.messages.password_updated_successfully')]);
    }

    public function updateNotifications(Request $request)
    {
        $user = $this->getUser();

        $preferences = [
            'appointments' => $request->boolean('appointments', true),
            'schedule_changes' => $request->boolean('schedule_changes', true),
            'project_updates' => $request->boolean('project_updates', true),
            'admin_messages' => $request->boolean('admin_messages', true),
            'weather_alerts' => $request->boolean('weather_alerts', true),
        ];

        $user->notification_preferences = $preferences;
        $user->save();

        return response()->json(['success' => true, 'message' => __('frontend.messages.notification_preferences_saved')]);
    }

    public function regenerateToken()
    {
        $user = $this->getUser();
        $token = 'az_tech_' . \Illuminate\Support\Str::random(32);
        $user->api_token = $token;
        $user->save();

        return response()->json(['success' => true, 'token' => $token, 'message' => __('frontend.messages.new_token_generated')]);
    }

    public function toggleTask(Request $request, Project $project)
    {
        $user = $this->getUser();
        if ($project->assigned_to !== $user->id) abort(403);

        $index = $request->input('index');
        $done = $request->boolean('done');

        $tasks = $project->tasks ?? $project->checklist ?? [];
        if (isset($tasks[$index])) {
            $tasks[$index]['done'] = $done;
            $tasks[$index]['completed'] = $done;
            $project->tasks = $tasks;
            $project->save();
        }

        return response()->json(['success' => true, 'message' => __('frontend.messages.task_updated')]);
    }

    public function addTask(Request $request, Project $project)
    {
        $user = $this->getUser();
        if ($project->assigned_to !== $user->id) abort(403);

        $request->validate(['task' => 'required|string|max:255']);

        $tasks = $project->tasks ?? $project->checklist ?? [];
        $tasks[] = [
            'name' => $request->task,
            'text' => $request->task,
            'done' => false,
            'completed' => false,
            'created_at' => now()->toIso8601String(),
        ];
        $project->tasks = $tasks;
        $project->save();

        return response()->json(['success' => true, 'message' => __('frontend.messages.task_added')]);
    }

    public function uploadPhoto(Request $request, Project $project)
    {
        $user = $this->getUser();
        if ($project->assigned_to !== $user->id) abort(403);

        $request->validate([
            'photo' => 'required|image|max:10240',
        ]);

        if ($request->hasFile('photo')) {
            $item = \App\Models\GalleryItem::create([
                'project_id' => $project->id,
                'title' => ['en' => 'Site photo'],
                'is_active' => true,
                'show_on_homepage' => false,
            ]);

            $media = $item->addMediaFromRequest('photo')->toMediaCollection('gallery_images');
            return response()->json(['success' => true, 'message' => __('frontend.messages.photo_uploaded'), 'url' => $media->getUrl()]);
        }

        return response()->json(['success' => false, 'message' => __('frontend.messages.no_photo_provided')], 422);
    }

    public function contactAdmin(Request $request)
    {
        $user = $this->getUser();

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $ticket = Ticket::create([
            'customer_id' => null,
            'subject' => '[Technician: ' . $user->name . '] ' . $request->subject,
            'description' => $request->message,
            'priority' => 'medium',
            'status' => 'open',
            'assigned_to' => $user->id,
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true, 'message' => __('frontend.messages.message_sent_to_admin_team')]);
    }
}
