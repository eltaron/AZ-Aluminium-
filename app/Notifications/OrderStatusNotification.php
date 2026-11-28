<?php
namespace App\Notifications;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Concerns\BuildsFilamentPayload;

class OrderStatusNotification extends Notification
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(
        public Order $order,
        public string $oldStatus,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_order_status', $notifiable instanceof Customer ? ['database'] : ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage('staff_order_status', [
            'name' => $notifiable->name ?? '',
            'customer_name' => \App\Support\EmailTemplates::customerName($this->order->customer),
            'order_number' => $this->order->order_number,
            'old_status' => fn () => \App\Support\EmailTemplates::status($this->oldStatus),
            'new_status' => fn () => \App\Support\EmailTemplates::status($this->newStatus),
        ], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\OrderResource::class, $this->order), $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        $statuses = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_production' => 'In Production', 'shipped' => 'Shipped', 'installed' => 'Installed', 'completed' => 'Completed'];
        $newLabel = $statuses[$this->newStatus] ?? ucfirst(str_replace('_', ' ', $this->newStatus));

        return $this->filamentDatabasePayload([
            'title' => admin_t('Order Status Updated'),
            'message' => "Order {$this->order->order_number} is now {$newLabel}.",
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'icon' => 'heroicon-o-shopping-cart',
            'iconColor' => 'primary',
        ]);
    }
}
