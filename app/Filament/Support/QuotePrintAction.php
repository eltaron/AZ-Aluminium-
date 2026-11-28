<?php

namespace App\Filament\Support;

use App\Models\Quote;
use App\Support\QuotePdf;
use Filament\Forms;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;

/** "Print" with a choice of language and of what the printout shows (remembered for the next print). */
class QuotePrintAction
{
    public const LANGUAGES = ['nl' => 'Nederlands', 'en' => 'English', 'de' => 'Deutsch', 'fr' => 'Français', 'tr' => 'Türkçe', 'ar' => 'العربية'];

    /**
     * @param class-string $class Filament\Actions\Action (record page) or Filament\Tables\Actions\Action (table row)
     */
    public static function make(string $class)
    {
        return $class::make('print')
            ->label(admin_t('Print'))
            ->icon('heroicon-o-printer')
            ->color('gray')
            ->modalHeading(admin_t('Print quotation'))
            ->modalIcon('heroicon-o-printer')
            ->modalWidth('2xl')
            ->modalSubmitActionLabel(admin_t('Create PDF'))
            ->fillForm(fn (Quote $record) => static::defaults($record))
            ->form([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('lang')
                        ->label(admin_t('Print language'))
                        ->options(self::LANGUAGES)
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
                    ->options(fn () => collect(QuotePdf::SECTIONS)->map(fn ($label) => admin_t($label))->all())
                    ->columns(2)
                    ->bulkToggleable(),
            ])
            ->action(function (array $data, $livewire, Quote $record) {
                $quote = $record;
                session(['quote_print' => ['show' => array_values($data['show'] ?? []), 'output' => $data['output'] ?? 'download']]);
                $url = static::url($quote, $data['lang'] ?? null, $data['show'] ?? [], ($data['output'] ?? 'download') === 'preview');

                $livewire->js('window.open(' . json_encode($url) . ', "_blank")');
                Notification::make()
                    ->title(admin_t('The PDF is ready'))
                    ->body(self::LANGUAGES[$data['lang']] ?? null)
                    ->actions([NotificationAction::make('open')->label(admin_t('Open PDF'))->url($url, shouldOpenInNewTab: true)])
                    ->success()
                    ->send();
            });
    }

    /** Last choices of this admin; the language follows the customer. */
    public static function defaults(Quote $quote): array
    {
        $last = session('quote_print', []);

        return [
            'lang' => QuotePdf::locale($quote),
            'output' => $last['output'] ?? 'download',
            'show' => $last['show'] ?? QuotePdf::defaultSections(),
        ];
    }

    public static function url(Quote $quote, ?string $lang = null, ?array $show = null, bool $inline = false): string
    {
        return route('admin.quote.pdf', array_filter([
            'quote' => $quote,
            'lang' => $lang,
            'show' => $show === null ? null : (implode(',', $show) ?: 'none'),
            'inline' => $inline ? 1 : null,
        ], fn ($v) => $v !== null));
    }
}
