<?php
namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Concerns\BuildsFilamentPayload;

class ContactMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(public ContactMessage $message) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_contact_message', ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage('staff_contact_message', [
            'sender_name' => $this->message->name,
            'sender_email' => $this->message->email,
            'sender_phone' => $this->message->phone,
            'message_subject' => $this->message->subject,
            'message' => $this->message->message,
        ], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\ContactMessageResource::class, $this->message), $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        return $this->filamentDatabasePayload([
            'title' => admin_t('New Contact Message'),
            'message' => "New inquiry from {$this->message->name}: {$this->message->subject}",
            'contact_message_id' => $this->message->id,
            'name' => $this->message->name,
            'email' => $this->message->email,
            'subject' => $this->message->subject,
            'icon' => 'heroicon-o-envelope',
            'iconColor' => 'info',
        ]);
    }
}
