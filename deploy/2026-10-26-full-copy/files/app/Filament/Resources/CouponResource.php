<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Filament\Resources\CouponResource\RelationManagers;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Products');
    }
    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return __('admin.resources.coupons.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.coupons.plural');
    }

    public static function getModel(): string
    {
        return Coupon::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-ticket';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->mutateDehydratedStateUsing(fn($state) => strtoupper($state)),
                Forms\Components\Select::make('type')->default('percentage')->required()
                    ->options([
                        'percentage' => admin_t('Percentage'),
                        'fixed' => admin_t('Fixed'),
                    ]),
                Forms\Components\TextInput::make('value')->required()
                    ->numeric()
                    ->prefix(fn($get) => $get('type') === 'percentage' ? '%' : '€'),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs),
                Forms\Components\TextInput::make('min_order_amount')
                    ->numeric()
                    ->nullable(),
                Forms\Components\TextInput::make('max_uses')
                    ->numeric()
                    ->integer()
                    ->nullable(),
                Forms\Components\TextInput::make('used_count')
                    ->numeric()
                    ->default(0),
                Forms\Components\DatePicker::make('starts_at'),
                Forms\Components\DatePicker::make('expires_at'),
                Forms\Components\Toggle::make('is_active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->badge()
                    ->copyable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge(),
                Tables\Columns\TextColumn::make('value')
                    ->formatStateUsing(fn($record) => $record->type === 'percentage' ? "{$record->value}%" : "€{$record->value}"),
                Tables\Columns\TextColumn::make('min_order_amount')
                    ->money('EUR'),
                Tables\Columns\TextColumn::make('max_uses')
                    ->numeric(),
                Tables\Columns\TextColumn::make('used_count')
                    ->numeric(),
                Tables\Columns\TextColumn::make('expires_at')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'percentage' => admin_t('Percentage'),
                        'fixed' => admin_t('Fixed'),
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\Filter::make('expires_at')
                    ->label(__('admin.labels.expired'))
                    ->query(fn($query) => $query->where('expires_at', '<', now())),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\QuotesRelationManager::class,
            RelationManagers\OrdersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
