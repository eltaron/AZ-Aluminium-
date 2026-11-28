<?php

namespace App\Filament\Resources\QuoteResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Filament\Resources\QuoteResource;
use App\Models\Quote;
use App\Services\QuoteService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditQuote extends EditRecord
{
    protected static string $resource = QuoteResource::class;

    /** Odoo-style header: Send · Print · Confirm · Preview · Cancel, the rest under "more". */
    protected function getHeaderActions(): array
    {
        $isOpen = fn () => ! in_array($this->record->status, ['completed', 'accepted', 'in_execution', 'cancelled', 'rejected'], true);

        return [
            Actions\Action::make('send')
                ->label(admin_t('Send'))
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->requiresConfirmation()
                ->modalDescription(fn () => admin_t('The quotation PDF is emailed to') . ' ' . ($this->record->customer?->email ?: '—'))
                ->disabled(fn () => blank($this->record->customer?->email))
                ->action(function (QuoteService $service) {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);
                    $service->sendQuoteToCustomer($this->record->fresh());
                    $this->refreshFormData(['status']);
                    Notification::make()->title(admin_t('Quotation sent'))->success()->send();
                }),
            \App\Filament\Support\QuotePrintAction::make(Actions\Action::class),
            Actions\Action::make('confirm')
                ->label(admin_t('Confirm'))
                ->icon('heroicon-o-check')
                ->color('success')
                ->visible($isOpen)
                ->requiresConfirmation()
                ->modalHeading(admin_t('Confirm quotation'))
                ->modalDescription(admin_t('The quotation becomes a sales order (order and project are created).'))
                ->action(function (QuoteService $service) {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);
                    $order = $service->acceptQuote($this->record->fresh());
                    Notification::make()->title(admin_t('Sales order created'))->body($order->order_number)->success()->send();
                    $this->redirect(OrderResource::getUrl('view', ['record' => $order]));
                }),
            Actions\Action::make('preview')
                ->label(admin_t('Preview'))
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->url(fn () => \App\Filament\Support\QuotePrintAction::url($this->record, null, session('quote_print.show'), true))
                ->openUrlInNewTab(),
            Actions\Action::make('cancelQuote')
                ->label(admin_t('Cancel'))
                ->icon('heroicon-o-x-mark')
                ->color('gray')
                ->visible($isOpen)
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['status' => 'cancelled']);
                    $this->refreshFormData(['status']);
                    Notification::make()->title(admin_t('Quotation cancelled'))->success()->send();
                }),
            Actions\ActionGroup::make([
                Actions\Action::make('duplicate')
                    ->label(admin_t('Duplicate'))
                    ->icon('heroicon-o-document-duplicate')
                    ->action(fn () => $this->redirect(QuoteResource::getUrl('edit', ['record' => QuoteResource::duplicate($this->record)]))),
                Actions\Action::make('convertToProject')
                    ->label(admin_t('Convert to Project'))
                    ->icon('heroicon-o-briefcase')
                    ->requiresConfirmation()
                    ->modalHeading(admin_t('Convert Quote to Project'))
                    ->action(function (QuoteService $service) {
                        $service->convertToProject($this->record);
                        Notification::make()->title(admin_t('Project ready!'))->success()->send();
                    }),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make(),
            ])->icon('heroicon-m-ellipsis-vertical')->color('gray'),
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
        $data['quote_date'] ??= $this->record->created_at?->toDateString();

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->recalculateTotals();
    }
}
