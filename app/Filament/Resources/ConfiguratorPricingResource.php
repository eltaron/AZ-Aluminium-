<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConfiguratorPricingResource\Pages;
use App\Models\ConfiguratorPricing;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConfiguratorPricingResource extends Resource
{
    protected static ?string $model = ConfiguratorPricing::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-euro';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Products');
    }
    protected static ?int $navigationSort = 6;

    public static function getModelLabel(): string
    {
        return admin_t('Price tier');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Price lists');
    }

    public static function getNavigationLabel(): string
    {
        return admin_t('Price lists');
    }

    public static function quoteProductOptions(): array
    {
        return \App\Models\ConfiguratorGroup::orderBy('sort_order')->get()
            ->mapWithKeys(fn ($g) => [$g->id => \App\Models\ConfiguratorGroup::pickLocale($g->getTranslations('name')) ?: $g->slug])
            ->all();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(admin_t('Price list'))->schema([
                Forms\Components\ToggleButtons::make('list_type')
                    ->label(admin_t('This row belongs to'))
                    ->options(['system' => admin_t('A system (by its size)'), 'quote_product' => admin_t('A quote product')])
                    ->default('system')
                    ->inline()
                    ->live()
                    ->dehydrated(false)
                    ->afterStateHydrated(fn ($component, ?ConfiguratorPricing $record) => $component->state($record?->group_id ? 'quote_product' : 'system')),
                Forms\Components\Select::make('product_id')
                    ->label(admin_t('System'))
                    ->helperText(admin_t('Leave empty for the general price list (used when a system has no list of its own).'))
                    ->options(fn () => ConfiguratorGroupResource::systemOptions())
                    ->placeholder(admin_t('General price list'))
                    ->searchable()
                    ->visible(fn (Forms\Get $get) => $get('list_type') !== 'quote_product'),
                Forms\Components\Select::make('group_id')
                    ->label(admin_t('Quote product'))
                    ->options(fn () => static::quoteProductOptions())
                    ->searchable()
                    ->live()
                    ->required(fn (Forms\Get $get) => $get('list_type') === 'quote_product')
                    ->visible(fn (Forms\Get $get) => $get('list_type') === 'quote_product'),
                Forms\Components\Select::make('option_id')
                    ->label(admin_t('Variant'))
                    ->placeholder(admin_t('All variants'))
                    ->options(fn (Forms\Get $get) => $get('group_id')
                        ? \App\Models\ConfiguratorOption::with('parent')->where('group_id', $get('group_id'))->get()
                            ->mapWithKeys(fn ($o) => [$o->id => \App\Exports\PriceListExport::variantName($o)])->all()
                        : [])
                    ->searchable()
                    ->visible(fn (Forms\Get $get) => $get('list_type') === 'quote_product' && $get('group_id')),
            ])->columns(1),
            Forms\Components\Section::make(admin_t('Size and price'))
                ->schema(array_slice(\App\Filament\Support\PriceListActions::rowFields(), 1)),
        ]);
    }

    /** A system row never keeps a quote product and vice versa. */
    public static function normalizeData(array $data): array
    {
        if (filled($data['group_id'] ?? null)) {
            $data['product_id'] = null;
        } else {
            $data['group_id'] = null;
            $data['option_id'] = null;
        }

        return $data;
    }

    public static function table(Table $table): Table
    {
        $quoteProducts = ($table->getLivewire()->activeTab ?? null) === 'quote_products';

        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['product', 'group', 'option.parent']))
            ->defaultGroup($quoteProducts
                ? Tables\Grouping\Group::make('group_id')
                    ->label(admin_t('Quote product'))
                    ->getTitleFromRecordUsing(fn (ConfiguratorPricing $record) => $record->group ? \App\Models\ConfiguratorGroup::pickLocale($record->group->getTranslations('name')) : '—')
                    ->collapsible()
                : Tables\Grouping\Group::make('product_id')
                    ->label(admin_t('System'))
                    ->getTitleFromRecordUsing(fn (ConfiguratorPricing $record) => $record->product?->name ?: admin_t('General price list'))
                    ->collapsible())
            ->filters([
                Tables\Filters\SelectFilter::make('product_id')
                    ->label(admin_t('System'))
                    ->options(fn () => ConfiguratorGroupResource::systemOptions())
                    ->visible(! $quoteProducts),
                Tables\Filters\SelectFilter::make('group_id')
                    ->label(admin_t('Quote product'))
                    ->options(fn () => static::quoteProductOptions())
                    ->visible($quoteProducts),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('option_id')
                    ->label(admin_t('Variant'))
                    ->formatStateUsing(fn ($state, ConfiguratorPricing $record) => $record->option ? \App\Exports\PriceListExport::variantName($record->option) : admin_t('All variants'))
                    ->default(admin_t('All variants'))
                    ->badge()
                    ->color(fn (ConfiguratorPricing $record) => $record->option_id ? 'info' : 'gray')
                    ->visible($quoteProducts),
                Tables\Columns\TextColumn::make('min_width')->label(admin_t('Min W'))->suffix('m')->sortable(),
                Tables\Columns\TextColumn::make('max_width')->label(admin_t('Max W'))->suffix('m')->sortable(),
                Tables\Columns\TextColumn::make('min_depth')->label(admin_t('Min D'))->suffix('m')->sortable(),
                Tables\Columns\TextColumn::make('max_depth')->label(admin_t('Max D'))->suffix('m')->sortable(),
                Tables\Columns\TextColumn::make('min_height')->label(admin_t('Min H'))->suffix('m')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('max_height')->label(admin_t('Max H'))->suffix('m')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('base_price')->label(admin_t('Base Price'))->money('EUR')->sortable(),
                Tables\Columns\TextColumn::make('price_per_m2')
                    ->label(admin_t('Price per unit'))
                    ->money('EUR')
                    ->description(fn (ConfiguratorPricing $r) => \App\Filament\Support\PriceListActions::unitOptions()[$r->price_unit ?: 'm2'] ?? '')
                    ->sortable(),
            ])
            ->defaultSort('min_width')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConfiguratorPricings::route('/'),
            'create' => Pages\CreateConfiguratorPricing::route('/create'),
            'edit' => Pages\EditConfiguratorPricing::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
