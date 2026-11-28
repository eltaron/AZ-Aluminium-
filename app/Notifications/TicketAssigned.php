<?php
namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Concerns\BuildsFilamentPayload;

class TicketAssigned extends Notification implements ShouldQueue
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(public Ticket $ticket) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_ticket_assigned', ['database', 'mail']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage('staff_ticket_assigned', [
            'name' => $notifiable->name ?? '',
            'ticket_title' => $this->ticket->title,
            'priority' => fn () => \App\Support\EmailTemplates::status($this->ticket->priority),
            'status' => fn () => \App\Support\EmailTemplates::status($this->ticket->status),
        ], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\TicketResource::class, $this->ticket), $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        return $this->filamentDatabasePayload([
            'title' => admin_t('Ticket Assigned'),
            'message' => "Ticket \"{$this->ticket->title}\" was assigned to you.",
            'ticket_id' => $this->ticket->id,
            'priority' => $this->ticket->priority,
            'status' => $this->ticket->status,
            'icon' => 'heroicon-o-ticket',
            'iconColor' => 'warning',
        ]);
    }
}
