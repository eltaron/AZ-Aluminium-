<?php

namespace App\Notifications;

use App\Models\CustomerEvent;
use App\Notifications\Concerns\BuildsFilamentPayload;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Bell notification (and optional e-mail) for a customer step, in the admin's language. */
class CustomerActivityNotification extends Notification
{
    use Queueable, BuildsFilamentPayload;

    public function __construct(public CustomerEvent $event) {}

    public function via(object $notifiable): array
    {
        return CustomerEvent::emailEnabled() && \App\Support\EmailTemplates::isActive('staff_alert')
            ? ['database', 'mail']
            : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage('staff_alert', [
            'title' => $this->event->title(),
            'message' => $this->event->text(),
        ], $this->event->url, $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        return $this->filamentDatabasePayload([
            'title' => $this->event->title(),
            'message' => $this->event->text(),
            'url' => $this->event->url,
            'icon' => $this->event->icon(),
            'iconColor' => $this->event->color(),
            'customer_event_id' => $this->event->id,
            'actions' => $this->event->url ? [
                \Filament\Notifications\Actions\Action::make('view')->label(admin_t('View'))->url($this->event->url)->markAsRead()->toArray(),
            ] : [],
        ]);
    }
}
