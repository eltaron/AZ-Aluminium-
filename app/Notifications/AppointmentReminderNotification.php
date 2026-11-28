<?php
namespace App\Notifications;

use App\Models\Appointment;
use App\Models\Customer;
use App\Notifications\Concerns\BuildsFilamentPayload;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppointmentReminderNotification extends Notification
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(public Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_appointment_reminder', $notifiable instanceof Customer ? ['database'] : ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage(
            'staff_appointment_reminder',
            \App\Support\EmailTemplates::appointmentVars($this->appointment, $notifiable),
            \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\AppointmentResource::class, $this->appointment),
            $notifiable,
        );
    }

    public function toArray(object $notifiable): array
    {
        $typeLabels = ['survey' => 'Site Survey', 'installation' => 'Installation', 'inspection' => 'Inspection'];
        $typeLabel = $typeLabels[$this->appointment->type] ?? $this->appointment->type;

        return $this->filamentDatabasePayload([
            'title' => admin_t('Appointment Reminder'),
            'message' => "Your {$typeLabel} appointment is scheduled for {$this->appointment->scheduled_at->format('d M Y, H:i')}.",
            'appointment_id' => $this->appointment->id,
            'type' => $this->appointment->type,
            'scheduled_at' => $this->appointment->scheduled_at->toIso8601String(),
            'location' => $this->appointment->location,
            'icon' => 'heroicon-o-calendar',
            'iconColor' => 'warning',
        ]);
    }
}
