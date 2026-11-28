<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Filament\Resources\InvoiceResource;
use App\Services\InvoiceService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            \App\Filament\Support\DocumentPrintAction::make(Actions\Action::class, 'order'),
            Actions\Action::make('createInvoice')
                ->label(admin_t('Create Invoice'))
                ->icon('heroicon-o-document-text')
                ->color('success')
                ->visible(fn () => $this->record->invoices()->doesntExist())
                ->requiresConfirmation()
                ->modalHeading(admin_t('Create Invoice from Order'))
                ->modalDescription(admin_t('Generate an invoice from this order and share it with the customer.'))
                ->modalSubmitActionLabel(admin_t('Create Invoice'))
                ->action(function (InvoiceService $invoiceService) {
                    $invoice = $invoiceService->convertFromOrder($this->record);
                    Notification::make()
                        ->title(admin_t('Invoice created'))
                        ->body("Invoice {$invoice->invoice_number} created and shared with the customer.")
                        ->success()
                        ->send();
                    $this->redirect(InvoiceResource::getUrl('edit', ['record' => $invoice]));
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach (['notes', 'internal_notes'] as $field) {
            $raw = $this->record->getRawOriginal($field);
            if (is_null($raw) || $raw === '') continue;
            $decoded = json_decode($raw, true);
            $data[$field] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['en' => $raw];
        }
        return $data;
    }
}
