<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Filament\Resources\ConfiguratorGroupResource;
use App\Models\ConfiguratorGroup;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Quote products (steps and choices) of this product's own quote page. The general quote products,
 * linked to no product, are shown on every quote page as well.
 */
class QuoteProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'quoteProducts';

    protected static ?string $icon = 'heroicon-o-squares-plus';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Quote page');
    }

    public static function getModelLabel(): string
    {
        return admin_t('Quote product');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Quote products');
    }

    public function table(Table $table): Table
    {
        $name = fn (ConfiguratorGroup $g) => ConfiguratorGroup::pickLocale($g->getTranslations('name')) ?: $g->slug;

        return $table
            ->description(admin_t('The steps and choices customers see on this product\'s quote page. General quote products (linked to no product) are shown too.'))
            ->recordTitle($name)
            ->columns([
                Tables\Columns\TextColumn::make('step_number')->label(admin_t('Step'))->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label(admin_t('Quote product'))
                    ->state($name)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('options_count')
                    ->label(admin_t('Choices'))
                    ->counts('options')
                    ->badge(),
                Tables\Columns\TextColumn::make('sale_price')->label(admin_t('Sales price'))->money('EUR')->placeholder('—'),
                Tables\Columns\IconColumn::make('is_active')->label(admin_t('Active'))->boolean(),
            ])
            ->defaultSort('step_number')
            ->headerActions([
                Tables\Actions\Action::make('create')
                    ->label(admin_t('New quote product'))
                    ->icon('heroicon-o-plus')
                    ->url(fn () => ConfiguratorGroupResource::getUrl('create', ['product_id' => $this->getOwnerRecord()->getKey()])),
                Tables\Actions\AssociateAction::make()
                    ->label(admin_t('Add an existing one'))
                    ->modalHeading(admin_t('Add an existing quote product'))
                    ->recordSelectSearchColumns(['name', 'slug', 'reference'])
                    ->recordSelectOptionsQuery(fn (Builder $query) => $query->whereNull('product_id'))
                    ->preloadRecordSelect(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label(admin_t('Edit'))
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (ConfiguratorGroup $record) => ConfiguratorGroupResource::getUrl('edit', ['record' => $record])),
                Tables\Actions\DissociateAction::make()
                    ->label(admin_t('Make general'))
                    ->modalDescription(admin_t('The quote product is no longer linked to this product and is shown on every quote page.')),
            ])
            ->emptyStateHeading(admin_t('No quote products of its own yet'))
            ->emptyStateDescription(admin_t('Create one, or add an existing general one. The general quote products are always shown on the quote page.'));
    }
}
