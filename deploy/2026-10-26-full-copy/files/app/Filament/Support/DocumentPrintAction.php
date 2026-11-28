<?php

namespace App\Filament\Support;

use App\Models\Invoice;
use App\Models\Order;
use App\Support\DocumentPdf;
use Filament\Forms;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;

/** "Print" for a sales order or an invoice: language and what the printout shows, like the quotation (remembered for the next print). */
class DocumentPrintAction
{
    /**
     * @param class-string $class Filament\Actions\Action (record page) or Filament\Tables\Actions\Action (table row)
     * @param string $kind 'order' or 'invoice'
     */
    public static function make(string $class, string $kind)
    {
        return $class::make('print')
            ->label(admin_t('Print'))
            ->icon('heroicon-o-printer')
            ->color('gray')
            ->modalHeading(admin_t($kind === 'invoice' ? 'Print invoice' : 'Print sales order'))
            ->modalIcon('heroicon-o-printer')
            ->modalWidth('2xl')
            ->modalSubmitActionLabel(admin_t('Create PDF'))
            ->fillForm(fn ($record) => static::defaults($record, $kind))
            ->form([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('lang')
                        ->label(admin_t('Print language'))
                        ->options(QuotePrintAction::LANGUAGES)
                        ->selectablePlaceholder(false)
                        ->required(),
                    Forms\Components\ToggleButtons::make('output')
                        ->label(admin_t('Output'))
                        ->options(['download' => admin_t('Download'), 'preview' => admin_t('Open in browser')])
                        ->icons(['download' => 'heroicon-o-arrow-down-tray', 'preview' => 'heroicon-o-eye'])
                        ->inline()
                        ->required(),
                ]),
                Forms\Components\CheckboxList::make('show')
                    ->label(admin_t('Show on the printout'))
                    ->options(fn () => collect(DocumentPdf::sections($kind))->map(fn ($label) => admin_t($label))->all())
                    ->columns(2)
                    ->bulkToggleable(),
            ])
            ->action(function (array $data, $livewire, $record) use ($kind) {
                $document = $record;
                session([$kind . '_print' => ['show' => array_values($data['show'] ?? []), 'output' => $data['output'] ?? 'download']]);
                $url = static::url($document, $data['lang'] ?? null, $data['show'] ?? [], ($data['output'] ?? 'download') === 'preview');

                $livewire->js('window.open(' . json_encode($url) . ', "_blank")');
                Notification::make()
                    ->title(admin_t('The PDF is ready'))
                    ->body(QuotePrintAction::LANGUAGES[$data['lang']] ?? null)
                    ->actions([NotificationAction::make('open')->label(admin_t('Open PDF'))->url($url, shouldOpenInNewTab: true)])
                    ->success()
                    ->send();
            });
    }

    /** Last choices of this admin; the language follows the customer. */
    public static function defaults(Order|Invoice $document, string $kind): array
    {
        $last = session($kind . '_print', []);

        return [
            'lang' => DocumentPdf::locale($document),
            'output' => $last['output'] ?? 'download',
            'show' => $last['show'] ?? DocumentPdf::defaultSections($kind),
        ];
    }

    public static function url(Order|Invoice $document, ?string $lang = null, ?array $show = null, bool $inline = false): string
    {
        return route($document instanceof Invoice ? 'admin.invoice.print' : 'admin.order.pdf', array_filter([
            $document instanceof Invoice ? 'invoice' : 'order' => $document,
            'lang' => $lang,
            'show' => $show === null ? null : (implode(',', $show) ?: 'none'),
            'inline' => $inline ? 1 : null,
        ], fn ($v) => $v !== null));
    }
}
