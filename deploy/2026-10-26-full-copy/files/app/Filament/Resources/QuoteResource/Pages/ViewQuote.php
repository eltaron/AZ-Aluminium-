<?php

namespace App\Filament\Resources\QuoteResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\QuoteResource;
use App\Models\Quote;
use App\Services\QuoteService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewQuote extends ViewRecord
{
    protected static string $resource = QuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('approve')
                ->label(admin_t('Approve Quote'))
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->visible(fn () => $this->record->isPending())
                ->action(function (QuoteService $service) {
                    $service->approveQuote($this->record);
                    Notification::make()->title(admin_t('Quote approved and sent to customer'))->success()->send();
                }),
            Actions\Action::make('reject')
                ->label(admin_t('Reject Quote'))
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->form([
                    Forms\Components\Textarea::make('reason')
                        ->label(admin_t('Rejection Reason'))
                        ->required(),
                    Forms\Components\Textarea::make('alternatives')
                        ->label(admin_t('Alternatives / Next Steps'))
                        ->helperText(admin_t('Optional: describe the revised quote or alternatives for the customer.')),
                ])
                ->action(function (array $data, QuoteService $service) {
                    $service->rejectQuote($this->record, $data['reason'] ?? null, $data['alternatives'] ?? null);
                    Notification::make()->title(admin_t('Quote rejected'))->success()->send();
                }),
            Actions\Action::make('markInExecution')
                ->label(admin_t('Mark In Execution'))
                ->icon('heroicon-o-play')
                ->color('primary')
                ->visible(fn () => $this->record->status === Quote::STATUS_UNDER_REVIEW)
                ->requiresConfirmation()
                ->action(function (QuoteService $service) {
                    $service->markInExecution($this->record);
                    Notification::make()->title(admin_t('Quote marked as in execution'))->success()->send();
                }),
            Actions\Action::make('approveOnBehalf')
                ->label(admin_t('Approve on Behalf of Customer'))
                ->icon('heroicon-o-user-plus')
                ->color('success')
                ->visible(fn () => $this->record->isActive())
                ->requiresConfirmation()
                ->modalHeading(admin_t('Approve Quote on Behalf of the Customer'))
                ->modalDescription(admin_t('Accept this quote as the customer, creating the order and project automatically.'))
                ->modalSubmitActionLabel(admin_t('Approve & Create Order'))
                ->action(function (QuoteService $service) {
                    $quote = $this->record;
                    $order = $service->acceptQuote($quote);
                    Notification::make()
                        ->title(admin_t('Quote approved on behalf of customer'))
                        ->body("Order {$order->order_number} created.")
                        ->success()
                        ->send();
                }),
            Actions\Action::make('convertToProject')
                ->label(admin_t('Convert to Project'))
                ->icon('heroicon-o-briefcase')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading(admin_t('Convert Quote to Project'))
                ->modalDescription(admin_t('Create a new project from this quote.'))
                ->modalSubmitActionLabel(admin_t('Create Project'))
                ->action(function (QuoteService $service) {
                    $quote = $this->record;
                    $service->convertToProject($quote);
                    Notification::make()
                        ->title(admin_t('Project ready!'))
                        ->success()
                        ->send();
                    $this->redirect(ProjectResource::getUrl('index'));
                }),
            Actions\Action::make('createInvoice')
                ->label(admin_t('Create Invoice'))
                ->icon('heroicon-o-document-text')
                ->color('success')
                ->visible(fn () => (bool) $this->record->order && $this->record->order->invoices()->doesntExist())
                ->requiresConfirmation()
                ->modalHeading(admin_t('Create Invoice from Quote'))
                ->modalDescription("An order already exists for this quote. Create an invoice linked to order {$this->record->order?->order_number}.")
                ->modalSubmitActionLabel(admin_t('Create Invoice'))
                ->action(function (\App\Services\InvoiceService $invoiceService) {
                    $invoice = $invoiceService->convertFromOrder($this->record->order);
                    Notification::make()
                        ->title(admin_t('Invoice created'))
                        ->body("Invoice {$invoice->invoice_number} created and shared with the customer.")
                        ->success()
                        ->send();
                    $this->redirect(\App\Filament\Resources\InvoiceResource::getUrl('edit', ['record' => $invoice]));
                }),
        ];
    }
}
