<?php

namespace App\Filament\Resources\ConfiguratorGroupResource\RelationManagers;

use App\Exports\PriceListExport;
use App\Filament\Support\PriceListActions;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Price list of a quote product: rows by size, for the whole product or per variant. */
class PriceTiersRelationManager extends RelationManager
{
    protected static string $relationship = 'priceTiers';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Price list');
    }

    public static function getModelLabel(): string
    {
        return admin_t('Price row');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Price list');
    }

    protected function variantOptions(): array
    {
        return ConfiguratorOption::with('parent')->where('group_id', $this->getOwnerRecord()->getKey())
            ->orderByRaw('parent_id IS NOT NULL')->orderBy('sort_order')->get()
            ->mapWithKeys(fn (ConfiguratorOption $o) => [$o->id => PriceListExport::variantName($o)])
            ->all();
    }

    public function form(Form $form): Form
    {
        return $form->schema(PriceListActions::rowFields(fn () => $this->variantOptions()));
    }

    public function table(Table $table): Table
    {
        return $table
            ->description(admin_t('Without a price list the fixed sale price of the product / variant is used. With rows, the price follows the size the customer chooses (width, depth and / or height).'))
            ->modifyQueryUsing(fn ($query) => $query->with('option.parent'))
            ->columns([
                Tables\Columns\TextColumn::make('option_id')
                    ->label(admin_t('Variant'))
                    ->formatStateUsing(fn ($state, ConfiguratorPricing $record) => $record->option ? PriceListExport::variantName($record->option) : admin_t('All variants'))
                    ->default(admin_t('All variants'))
                    ->badge()
                    ->color(fn (ConfiguratorPricing $record) => $record->option_id ? 'info' : 'gray'),
                Tables\Columns\TextColumn::make('width_range')
                    ->label(admin_t('Width (m)'))
                    ->state(fn (ConfiguratorPricing $r) => $r->rangeLabel('width')),
                Tables\Columns\TextColumn::make('depth_range')
                    ->label(admin_t('Depth (m)'))
                    ->state(fn (ConfiguratorPricing $r) => $r->rangeLabel('depth')),
                Tables\Columns\TextColumn::make('height_range')
                    ->label(admin_t('Height (m)'))
                    ->state(fn (ConfiguratorPricing $r) => $r->rangeLabel('height')),
                Tables\Columns\TextColumn::make('base_price')->label(admin_t('Base Price'))->money('EUR'),
                Tables\Columns\TextColumn::make('price_per_m2')
                    ->label(admin_t('Price per unit'))
                    ->money('EUR')
                    ->description(fn (ConfiguratorPricing $r) => PriceListActions::unitOptions()[$r->price_unit ?: 'm2'] ?? ''),
                Tables\Columns\TextColumn::make('example')
                    ->label(admin_t('Example') . ' ' . \App\Support\Dimensions::label(...static::exampleSize()))
                    ->state(fn (ConfiguratorPricing $r) => $r->matches(...static::exampleSize()) ? \Illuminate\Support\Number::currency($r->priceFor(...static::exampleSize()), 'EUR') : '—')
                    ->color('gray'),
            ])
            ->headerActions([
                ...PriceListActions::make(Tables\Actions\Action::class, fn () => ['product_id' => null, 'group_id' => $this->getOwnerRecord()->getKey()]),
                Tables\Actions\CreateAction::make()->label(admin_t('Add price row')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ])
            ->emptyStateHeading(admin_t('No price list yet'))
            ->emptyStateDescription(admin_t('Add rows or import an Excel file. Download the template to start.'));
    }

    /** Width, depth, height of the example column: 4 × 3 × 2,5 m, without the dimensions the general defaults leave out. */
    protected static function exampleSize(): array
    {
        $enabled = \App\Support\Dimensions::defaults()['enabled'] ?: \App\Support\Dimensions::KEYS;

        return [in_array('width', $enabled) ? 4.0 : null, in_array('depth', $enabled) ? 3.0 : null, in_array('height', $enabled) ? 2.5 : null];
    }
}
