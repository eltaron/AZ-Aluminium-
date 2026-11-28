<?php

namespace App\Filament\Support;

use App\Exports\PriceListExport;
use App\Imports\PriceListImport;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Template / export / import of a price list, shared by the Price lists page and the
 * Price list tab of a quote product. $target returns ['product_id' => ?int, 'group_id' => ?int].
 */
class PriceListActions
{
    /** @param class-string $actionClass Filament\Actions\Action or Filament\Tables\Actions\Action */
    public static function make(string $actionClass, \Closure $target, array $extraFields = [], ?\Closure $fileName = null): array
    {
        $fileName ??= fn (array $t) => $t['group_id'] ? 'quote-product-' . $t['group_id'] : ($t['product_id'] ? 'system-' . $t['product_id'] : 'general');

        return [
            $actionClass::make('downloadTemplate')
                ->label(admin_t('Download template'))
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->form($extraFields)
                ->modalHidden(empty($extraFields))
                ->action(function (array $data) use ($target, $fileName) {
                    $t = $target($data);

                    return Excel::download(new PriceListExport($t['product_id'], true, $t['group_id']), 'price-list-template-' . $fileName($t) . '.xlsx');
                }),

            $actionClass::make('exportPriceList')
                ->label(admin_t('Export'))
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->form($extraFields)
                ->modalHidden(empty($extraFields))
                ->action(function (array $data) use ($target, $fileName) {
                    $t = $target($data);

                    return Excel::download(new PriceListExport($t['product_id'], false, $t['group_id']), 'price-list-' . $fileName($t) . '.xlsx');
                }),

            $actionClass::make('importPriceList')
                ->label(admin_t('Import from Excel'))
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->modalDescription(admin_t('Use the template. Columns: variant (empty = all variants), width, depth and height range, base price, price per unit and the unit (m2, m3, width, depth, height or piece). All rows are checked first; nothing is saved if a row is wrong.'))
                ->form(array_merge($extraFields, [
                    Forms\Components\FileUpload::make('file')
                        ->label(admin_t('Excel file'))
                        ->disk('local')
                        ->directory('imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->required(),
                    Forms\Components\Radio::make('mode')
                        ->label(admin_t('Existing prices of this list'))
                        ->options([
                            'replace' => admin_t('Replace them with the file'),
                            'append' => admin_t('Keep them and add the file rows'),
                        ])
                        ->default('replace')
                        ->required(),
                ]))
                ->action(function (array $data) use ($target) {
                    $t = $target($data);
                    $path = Storage::disk('local')->path($data['file']);
                    $import = new PriceListImport($t['product_id'], ($data['mode'] ?? 'replace') === 'replace', $t['group_id']);
                    $ok = $import->import($path);
                    Storage::disk('local')->delete($data['file']);

                    if (! $ok) {
                        $lines = collect($import->errors)->take(8)
                            ->map(fn ($error, $line) => ($line ? admin_t('Row') . " {$line}: " : '') . $error)
                            ->implode("\n");
                        Notification::make()->title(admin_t('Nothing was imported'))->body($lines)->danger()->persistent()->send();

                        return;
                    }

                    Notification::make()
                        ->title(admin_t('Price list imported'))
                        ->body($import->imported . ' ' . admin_t('price rows saved.'))
                        ->success()
                        ->send();
                }),
        ];
    }

    /** Fields of one price row (used in the resource form and the quote-product tab). */
    public static function rowFields(?\Closure $variantOptions = null): array
    {
        return [
            Forms\Components\Select::make('option_id')
                ->label(admin_t('Variant'))
                ->placeholder(admin_t('All variants'))
                ->helperText(admin_t('Empty = price of the product itself / of every variant without its own rows.'))
                ->options($variantOptions ?? fn () => [])
                ->searchable()
                ->visible($variantOptions !== null)
                ->columnSpanFull(),
            Forms\Components\Grid::make(['default' => 2, 'md' => 6])->schema([
                Forms\Components\TextInput::make('min_width')->label(admin_t('Min Width (m)'))->numeric()->required()->minValue(0)->default(0),
                Forms\Components\TextInput::make('max_width')->label(admin_t('Max Width (m)'))->numeric()->required()->minValue(0)->default(99)->gte('min_width'),
                Forms\Components\TextInput::make('min_depth')->label(admin_t('Min Depth (m)'))->numeric()->required()->minValue(0)->default(0),
                Forms\Components\TextInput::make('max_depth')->label(admin_t('Max Depth (m)'))->numeric()->required()->minValue(0)->default(99)->gte('min_depth'),
                Forms\Components\TextInput::make('min_height')->label(admin_t('Min Height (m)'))->numeric()->required()->minValue(0)->default(0),
                Forms\Components\TextInput::make('max_height')->label(admin_t('Max Height (m)'))->numeric()->required()->minValue(0)->default(999)->gte('min_height'),
            ]),
            Forms\Components\Placeholder::make('ranges_hint')->hiddenLabel()
                ->content(admin_t('A dimension the system does not use is ignored; keep its range wide (0 – 999).')),
            Forms\Components\Grid::make(['default' => 1, 'md' => 3])->schema([
                Forms\Components\TextInput::make('base_price')->label(admin_t('Base Price (€)'))->numeric()->required()->prefix('€')->minValue(0)->default(0),
                Forms\Components\TextInput::make('price_per_m2')->label(admin_t('Price per unit (€)'))->numeric()->required()->prefix('€')->minValue(0)->default(0),
                Forms\Components\Select::make('price_unit')->label(admin_t('Unit'))->options(self::unitOptions())->default('m2')->required()->native(false),
            ]),
            Forms\Components\Placeholder::make('formula')->hiddenLabel()
                ->content(admin_t('Price = base price + price per unit × (m² / m³ / metres of width, depth or height). With "fixed" only the base price counts.')),
        ];
    }

    public static function unitOptions(): array
    {
        return collect(\App\Models\ConfiguratorPricing::UNITS)->map(fn (string $label) => admin_t($label))->all();
    }
}
