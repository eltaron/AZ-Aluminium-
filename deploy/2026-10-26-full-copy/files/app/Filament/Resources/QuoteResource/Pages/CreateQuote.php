<?php

namespace App\Filament\Resources\QuoteResource\Pages;

use App\Filament\Resources\QuoteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateQuote extends CreateRecord
{
    protected static string $resource = QuoteResource::class;

    public function mount(): void
    {
        parent::mount();

        $customerId = (int) request()->query('customer_id');

        if ($customerId > 0) {
            // keep the form defaults (dates, payment terms) and preselect the customer
            $this->data['customer_id'] = $customerId;
            $customer = \App\Models\Customer::find($customerId);
            if ($customer) {
                $address = trim(collect([$customer->address, trim(($customer->postal_code ?? '') . ' ' . ($customer->city ?? '')), $customer->country])->filter()->implode("\n"));
                $this->data['invoice_address'] = $address;
                $this->data['delivery_address'] = $address;
            }
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['currency'] = $data['currency'] ?? 'EUR';
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        $data['subtotal'] = $data['subtotal'] ?? 0;
        $data['total'] = $data['total'] ?? 0;

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->recalculateTotals();
    }

    /** Stay on the quotation (Odoo-style) so it can be sent, printed or confirmed right away. */
    protected function getRedirectUrl(): string
    {
        return QuoteResource::getUrl('edit', ['record' => $this->record]);
    }
}
