<?php
namespace App\Filament\Resources\InvoiceResource\Pages;
use App\Filament\Resources\InvoiceResource;
use App\Services\InvoiceService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            \App\Filament\Support\DocumentPrintAction::make(Actions\Action::class, 'invoice'),
            Actions\Action::make('recordPayment')
                ->label(admin_t('Record Payment'))
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->form([
                    Forms\Components\TextInput::make('amount')
                        ->required()
                        ->numeric()
                        ->prefix('€')
                        ->minValue(0.01)
                        ->default(fn () => $this->record->remainingAmount()),
                    Forms\Components\Select::make('method')
                        ->options([
                            'cash' => admin_t('Cash'),
                            'online' => admin_t('Online'),
                            'bank_transfer' => admin_t('Bank Transfer'),
                            'card' => admin_t('Card'),
                            'other' => admin_t('Other'),
                        ])
                        ->default('cash')
                        ->required(),
                    Forms\Components\DateTimePicker::make('paid_at')
                        ->default(now()),
                    Forms\Components\TextInput::make('reference'),
                    Forms\Components\Textarea::make('notes'),
                ])
                ->action(function (array $data, InvoiceService $invoiceService) {
                    $payment = $invoiceService->recordPayment(
                        $this->record,
                        (float) $data['amount'],
                        $data['method'] ?? 'cash',
                        $data['reference'] ?? null,
                        $data['paid_at'] ?? now(),
                        $data['notes'] ?? null,
                        \Filament\Facades\Filament::auth()->user(),
                    );
                    Notification::make()
                        ->title(admin_t('Payment recorded'))
                        ->body("{$payment->reference} — invoice is now {$this->record->fresh()->status}.")
                        ->success()
                        ->send();
                    $this->redirect(InvoiceResource::getUrl('edit', ['record' => $this->record]));
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $raw = $this->record->getRawOriginal('notes');
        if (!is_null($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            $data['notes'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['en' => $raw];
        }
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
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
}
