<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterSubscriberResource\Pages;
use App\Models\NewsletterSubscriber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NewsletterSubscriberResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Customers');
    }
    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('admin.resources.newsletter_subscribers.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.newsletter_subscribers.plural');
    }

    public static function getModel(): string
    {
        return NewsletterSubscriber::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-newspaper';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required(),
                Forms\Components\Tabs::make('translations')
                    ->tabs(function () {
                        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                        return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                            ->schema([
                                Forms\Components\TextInput::make('name.' . $locale)
                                    ->label(admin_t('Name') . ' (' . strtoupper($locale) . ')')
                                    ->maxLength(255),
                            ]), array_keys($localeLabels), $localeLabels);
                    })
                    ->columnSpanFull(),
                Forms\Components\Select::make('locale')->default('en')->required()
                    ->options([
                        'en' => admin_t('English'),
                        'nl' => admin_t('Dutch'),
                        'de' => admin_t('German'),
                        'fr' => admin_t('French'),
                        'tr' => admin_t('Turkish'),
                        'ar' => admin_t('Arabic'),
                    ]),
                Forms\Components\Toggle::make('is_active'),
                Forms\Components\DateTimePicker::make('subscribed_at')
                    ->default(now()),
                Forms\Components\DateTimePicker::make('unsubscribed_at')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('locale')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('subscribed_at')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\SelectFilter::make('locale')
                    ->options([
                        'en' => admin_t('English'),
                        'nl' => admin_t('Dutch'),
                        'de' => admin_t('German'),
                        'fr' => admin_t('French'),
                        'tr' => admin_t('Turkish'),
                        'ar' => admin_t('Arabic'),
                    ]),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletterSubscribers::route('/'),
            'create' => Pages\CreateNewsletterSubscriber::route('/create'),
            'edit' => Pages\EditNewsletterSubscriber::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
