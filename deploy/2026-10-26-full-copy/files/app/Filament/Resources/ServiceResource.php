<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.resources.services.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.services.plural');
    }

    public static function getModel(): string
    {
        return Service::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-wrench-screwdriver';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('name.' . $locale)
                        ->label(admin_t('Name') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en'),
                    Forms\Components\RichEditor::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\TextInput::make('slug'),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('icon')
                    ->hint(__('admin.labels.fa_class_hint')),
                Forms\Components\TextInput::make('sort_order')->default(0)->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                    ->numeric(),
                Forms\Components\Toggle::make('is_active'),
                SpatieMediaLibraryFileUpload::make('service_images')
                    ->collection('service_images')
                    ->directory('services/images')
                    ->visibility('public'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->getStateUsing(fn ($record) => $record->name),
                Tables\Columns\TextColumn::make('icon')
                    ->icon(fn (string $state): string => match ($state) {
                        'fa-building' => 'heroicon-o-building-office',
                        'fa-umbrella' => 'heroicon-o-cloud',
                        'fa-window-restore' => 'heroicon-o-square-3-stack-3d',
                        'fa-shield' => 'heroicon-o-shield-check',
                        'fa-bolt' => 'heroicon-o-bolt',
                        'fa-ruler-combined' => 'heroicon-o-scale',
                        'fa-paint-roller' => 'heroicon-o-paint-brush',
                        'fa-toolbox' => 'heroicon-o-wrench-screwdriver',
                        default => 'heroicon-o-cog-6-tooth',
                    })
                    ->label(__('admin.labels.icon')),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
