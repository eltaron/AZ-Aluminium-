<?php
namespace App\Notifications;

use App\Models\Customer;
use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Concerns\BuildsFilamentPayload;

class QuoteStatusNotification extends Notification
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(
        public Quote $quote,
        public string $oldStatus,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_quote_status', $notifiable instanceof Customer ? ['database'] : ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = $notifiable instanceof \App\Models\User
            ? \App\Filament\Resources\QuoteResource::getUrl('view', ['record' => $this->quote])
            : route('customer.quotes');

        return \App\Support\EmailTemplates::mailMessage('staff_quote_status', [
            'name' => $notifiable->name ?? '',
            'customer_name' => \App\Support\EmailTemplates::customerName($this->quote->customer),
            'quote_number' => $this->quote->quote_number,
            'old_status' => fn () => \App\Support\EmailTemplates::status($this->oldStatus),
            'new_status' => fn () => \App\Support\EmailTemplates::status($this->newStatus),
            'total' => \App\Support\EmailTemplates::money($this->quote->total),
        ], $url, $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        $statusLabels = [
            'draft' => 'Draft', 'pending' => 'Pending', 'sent' => 'Sent', 'viewed' => 'Viewed',
            'accepted' => 'Accepted', 'active' => 'Active', 'under_review' => 'Under Review',
            'in_execution' => 'In Execution', 'rejected' => 'Rejected', 'completed' => 'Completed',
            'expired' => 'Expired', 'negotiating' => 'Negotiating',
        ];
        $newLabel = $statusLabels[$this->newStatus] ?? ucfirst(str_replace('_', ' ', $this->newStatus));

        return $this->filamentDatabasePayload([
            'title' => admin_t('Quote Status Updated'),
            'message' => "Quote {$this->quote->quote_number} is now {$newLabel}.",
            'quote_id' => $this->quote->id,
            'quote_number' => $this->quote->quote_number,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'total' => $this->quote->total,
            'icon' => 'heroicon-o-document-text',
            'iconColor' => 'primary',
        ]);
    }
}
