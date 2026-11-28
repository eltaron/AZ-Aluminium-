<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\{ViewRecord, EditRecord};
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected static string $view = 'filament.resources.order-resource.pages.view-order';

    public ?string $newCustomerName = null;
    public ?string $newCustomerEmail = null;
    public ?string $newCustomerPhone = null;
    public ?string $newCustomerCompany = null;
    public ?string $newCustomerAddress = null;
    public ?string $newCustomerCity = null;
    public ?string $newCustomerCountry = null;
    public ?string $newCustomerPostalCode = null;
    public ?string $newCustomerVat = null;

    public ?string $emailSubject = null;
    public ?string $emailMessage = null;

    public bool $showNewCustomerModal = false;
    public bool $showEmailModal = false;

    public ?string $currentStatus = null;

    public function mount(int|string $record): void
    {
        parent::mount($record);
        $this->currentStatus = $this->record->status;
    }

    public function getRecordTitle(): Htmlable|string
    {
        return $this->record?->order_number;
    }

    public function getWorkflows(): array
    {
        return OrderResource::getStatusWorkflow();
    }

    public function getItems()
    {
        return $this->record->items()->with('product')->get();
    }

    public function getSubtotal(): float
    {
        return (float) $this->record->subtotal;
    }

    public function getTaxTotal(): float
    {
        return $this->getItems()->sum('tax_amount');
    }

    public function getGrandTotal(): float
    {
        return (float) $this->record->total;
    }

    public function getCustomer()
    {
        return $this->record->customer;
    }

    public function getShippingAddress(): ?array
    {
        return $this->normalizeAddress($this->record->shipping_address);
    }

    public function getBillingAddress(): ?array
    {
        return $this->normalizeAddress($this->record->billing_address);
    }

    // Orders converted from quotes store the address as a plain string.
    protected function normalizeAddress(mixed $address): ?array
    {
        if (is_array($address)) {
            return $address ?: null;
        }

        return filled($address) ? ['street' => (string) $address] : null;
    }

    public function cancelOrder(): void
    {
        $old = $this->record->status;
        $this->record->update(['status' => 'cancelled']);
        $this->currentStatus = 'cancelled';

        app(\App\Services\NotificationService::class)->orderStatusChanged($this->record, $old, 'cancelled');

        Notification::make()
            ->title(__('admin.orders.order_cancelled'))
            ->success()
            ->send();
    }

    public function confirmOrder(): void
    {
        if ($this->record->status !== 'quote_sent') {
            Notification::make()
                ->title(__('admin.orders.cannot_confirm'))
                ->danger()
                ->send();
            return;
        }

        $old = $this->record->status;
        $this->record->update(['status' => 'confirmed']);
        $this->currentStatus = 'confirmed';

        app(\App\Services\NotificationService::class)->orderStatusChanged($this->record, $old, 'confirmed');

        Notification::make()
            ->title(__('admin.orders.order_confirmed'))
            ->success()
            ->send();
    }

    public function sendQuote(): void
    {
        if ($this->record->status !== 'new') {
            Notification::make()
                ->title(__('admin.orders.cannot_send_quote'))
                ->danger()
                ->send();
            return;
        }

        $old = $this->record->status;
        $this->record->update(['status' => 'quote_sent']);
        $this->currentStatus = 'quote_sent';

        app(\App\Services\NotificationService::class)->orderStatusChanged($this->record, $old, 'quote_sent');

        Notification::make()
            ->title(__('admin.orders.quote_sent'))
            ->success()
            ->send();
    }

    public function createInvoice(): void
    {
        if ($this->record->status !== 'confirmed') {
            Notification::make()
                ->title(__('admin.orders.cannot_create_invoice'))
                ->danger()
                ->send();
            return;
        }

        $invoice = app(\App\Services\InvoiceService::class)->convertFromOrder($this->record);
        $this->record->update(['status' => 'invoiced']);
        $this->currentStatus = 'invoiced';

        Notification::make()
            ->title(__('admin.orders.invoice_created') . ': ' . $invoice->invoice_number)
            ->success()
            ->send();
    }

    public function openNewCustomerModal(): void
    {
        $this->showNewCustomerModal = true;
    }

    public function closeNewCustomerModal(): void
    {
        $this->showNewCustomerModal = false;
        $this->resetNewCustomerForm();
    }

    public function createCustomer(): void
    {
        $customer = Customer::create([
            'company_name' => $this->newCustomerCompany,
            'contact_name' => $this->newCustomerName,
            'email' => $this->newCustomerEmail,
            'phone' => $this->newCustomerPhone,
            'address' => $this->newCustomerAddress,
            'city' => $this->newCustomerCity,
            'country' => $this->newCustomerCountry,
            'postal_code' => $this->newCustomerPostalCode,
            'vat_number' => $this->newCustomerVat,
            'language' => $this->record->language ?? 'en',
        ]);

        $this->record->update(['customer_id' => $customer->id]);
        $this->record->load('customer');

        $this->closeNewCustomerModal();

        Notification::make()
            ->title(__('admin.orders.customer_created'))
            ->success()
            ->send();
    }

    public function openEmailModal(): void
    {
        $this->emailSubject = __('admin.orders.email_subject_default') . ' - ' . $this->record->order_number;
        $this->emailMessage = '';
        $this->showEmailModal = true;
    }

    public function closeEmailModal(): void
    {
        $this->showEmailModal = false;
    }

    public function sendEmail(): void
    {
        $customer = $this->record->customer;
        if (!$customer || !$customer->email) {
            Notification::make()
                ->title(__('admin.orders.no_customer_email'))
                ->danger()
                ->send();
            return;
        }

        $subject = trim((string) $this->emailSubject);
        $message = trim((string) $this->emailMessage);

        if ($subject === '' || $message === '') {
            Notification::make()
                ->title(__('admin.orders.email_required'))
                ->danger()
                ->send();
            return;
        }

        try {
            Mail::to($customer->email, $customer->contact_name ?? 'Customer')
                ->locale($customer->language ?: app()->getLocale())
                ->send(new \App\Mail\TemplatedMail('custom_message', [
                    'customer_name' => \App\Support\EmailTemplates::customerName($customer),
                    'subject' => $subject,
                    'message' => $message,
                    'order_number' => $this->record->order_number,
                ]));

            $this->showEmailModal = false;
            $this->resetEmailForm();

            Notification::make()
                ->title(__('admin.orders.email_sent'))
                ->body($customer->email)
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Log::error('Failed to send order email: ' . $e->getMessage());

            Notification::make()
                ->title(__('admin.orders.email_failed'))
                ->danger()
                ->send();
        }
    }

    /** Print dialog: language and what the printout shows (same as the quotation). */
    public function printAction(): \Filament\Actions\Action
    {
        return \App\Filament\Support\DocumentPrintAction::make(\Filament\Actions\Action::class, 'order');
    }

    protected function resetEmailForm(): void
    {
        $this->emailSubject = null;
        $this->emailMessage = null;
    }

    protected function resetNewCustomerForm(): void
    {
        $this->newCustomerName = null;
        $this->newCustomerEmail = null;
        $this->newCustomerPhone = null;
        $this->newCustomerCompany = null;
        $this->newCustomerAddress = null;
        $this->newCustomerCity = null;
        $this->newCustomerCountry = null;
        $this->newCustomerPostalCode = null;
        $this->newCustomerVat = null;
    }
}
