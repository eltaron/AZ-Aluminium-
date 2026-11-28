<?php
namespace App\Filament\Resources\InvoiceResource\Pages;
use App\Filament\Resources\InvoiceResource;
use App\Services\InvoiceService;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $subtotal = (float) ($data['subtotal'] ?? 0);
        $discount = (float) ($data['discount'] ?? 0);
        $taxRate = (float) ($data['tax_rate'] ?? 21.00);

        $taxAmount = ($data['tax_amount'] ?? '') === '' || $data['tax_amount'] === null
            ? round($subtotal * ($taxRate / 100), 2)
            : (float) $data['tax_amount'];

        $data['tax_amount'] = $taxAmount;

        if (($data['total'] ?? '') === '' || $data['total'] === null) {
            $data['total'] = round($subtotal - $discount + $taxAmount, 2);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        app(InvoiceService::class)->sendInvoiceEmail($this->record);
    }
}