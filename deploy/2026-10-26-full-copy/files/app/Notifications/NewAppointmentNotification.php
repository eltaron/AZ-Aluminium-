<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Models\Customer;
use App\Notifications\Concerns\BuildsFilamentPayload;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(public Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('appointment_scheduled', ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = $notifiable instanceof Customer
            ? url('/customer/appointments')
            : \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\AppointmentResource::class, $this->appointment);

        return \App\Support\EmailTemplates::mailMessage(
            'appointment_scheduled',
            \App\Support\EmailTemplates::appointmentVars($this->appointment, $notifiable),
            $url,
            $notifiable,
        );
    }

    public function toArray(object $notifiable): array
    {
        $typeLabels = [
            'survey' => 'Site Survey',
            'installation' => 'Installation',
            'inspection' => 'Inspection',
            'maintenance' => 'Maintenance',
        ];
        $typeLabel = $typeLabels[$this->appointment->type] ?? ucfirst($this->appointment->type);

        return $this->filamentDatabasePayload([
            'title' => admin_t('New Appointment Scheduled'),
            'message' => $this->appointment->customer_message
                ? "A new {$typeLabel} appointment has been scheduled. {$this->appointment->customer_message}"
                : "A new {$typeLabel} appointment has been scheduled for " . ($this->appointment->scheduled_at?->format('d M Y, H:i') ?? 'you'),
            'appointment_id' => $this->appointment->id,
            'type' => $this->appointment->type,
            'scheduled_at' => $this->appointment->scheduled_at?->toIso8601String(),
            'location' => $this->appointment->location,
            'url' => url('/customer/appointments'),
            'icon' => 'heroicon-o-calendar',
            'iconColor' => 'success',
        ]);
    }
}