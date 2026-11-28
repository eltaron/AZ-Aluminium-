<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Concerns\BuildsFilamentPayload;

class AdminAlertNotification extends Notification
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(public string $title, public string $body, public ?string $actionUrl = null) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_alert', ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage('staff_alert', [
            'title' => $this->title,
            'message' => $this->body,
        ], $this->actionUrl, $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        return $this->filamentDatabasePayload([
            'title' => $this->title,
            'message' => $this->body,
            'url' => $this->actionUrl,
            'icon' => 'heroicon-o-bell',
            'iconColor' => 'warning',
            'status' => 'warning',
        ]);
    }
}
