<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Filament\Support\PriceListActions;
use App\Models\ConfiguratorPricing;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Price list of this product's quote page: the veranda price by width × depth. */
class PriceTiersRelationManager extends RelationManager
{
    protected static string $relationship = 'priceTiers';

    protected static ?string $icon = 'heroicon-o-currency-euro';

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

    public function form(Form $form): Form
    {
        return $form->schema(PriceListActions::rowFields());
    }

    public function table(Table $table): Table
    {
        return $table
            ->description(admin_t('Price of this product on its quote page by the width and depth the customer chooses. Without rows the general price list is used.'))
            ->columns([
                Tables\Columns\TextColumn::make('width_range')
                    ->label(admin_t('Width (m)'))
                    ->state(fn (ConfiguratorPricing $r) => (float) $r->min_width . ' – ' . (float) $r->max_width),
                Tables\Columns\TextColumn::make('depth_range')
                    ->label(admin_t('Depth (m)'))
                    ->state(fn (ConfiguratorPricing $r) => (float) $r->min_depth . ' – ' . (float) $r->max_depth),
                Tables\Columns\TextColumn::make('base_price')->label(admin_t('Base Price'))->money('EUR'),
                Tables\Columns\TextColumn::make('price_per_m2')
                    ->label(admin_t('Price per unit'))
                    ->money('EUR')
                    ->description(fn (ConfiguratorPricing $r) => PriceListActions::unitOptions()[$r->price_unit ?: 'm2'] ?? ''),
                Tables\Columns\TextColumn::make('example')
                    ->label(admin_t('Example 4 × 3 m'))
                    ->state(fn (ConfiguratorPricing $r) => $r->matches(4, 3) ? \Illuminate\Support\Number::currency($r->priceFor(4, 3), 'EUR') : '—')
                    ->color('gray'),
            ])
            ->defaultSort('min_width')
            ->headerActions([
                ...PriceListActions::make(Tables\Actions\Action::class, fn () => ['product_id' => $this->getOwnerRecord()->getKey(), 'group_id' => null]),
                Tables\Actions\CreateAction::make()
                    ->label(admin_t('Add price row'))
                    ->mutateFormDataUsing(fn (array $data) => $data + ['group_id' => null]),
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
}
