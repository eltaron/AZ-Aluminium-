<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryItemResource\Pages;
use App\Models\GalleryItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryItemResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getModelLabel(): string
    {
        return __('admin.resources.gallery_items.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.gallery_items.plural');
    }

    public static function getModel(): string
    {
        return GalleryItem::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-photo';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('title.' . $locale)
                        ->label(admin_t('Title') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Select::make('project_id')
                    ->relationship('project', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                    ->nullable(),
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                    ->nullable(),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs)
                    ->columnSpanFull(),
                Forms\Components\Select::make('category')
                    ->options([
                        'residential' => admin_t('Residential'),
                        'commercial' => admin_t('Commercial'),
                        'industrial' => admin_t('Industrial'),
                    ]),
                Forms\Components\Toggle::make('is_featured'),
                Forms\Components\Toggle::make('is_active'),
                Forms\Components\Toggle::make('show_on_homepage')
                    ->label(admin_t('Show on homepage')),
                SpatieMediaLibraryFileUpload::make('gallery_images')
                    ->collection('gallery_images')
                    ->multiple()
                    ->directory('gallery/images')
                    ->visibility('public'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->getStateUsing(fn ($record) => $record->title),
                Tables\Columns\TextColumn::make('project.name')
                    ->label(__('admin.labels.project')),
                Tables\Columns\TextColumn::make('product.name')
                    ->label(__('admin.labels.product'))
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'residential' => 'info',
                        'commercial' => 'warning',
'industrial' => 'danger',
                           default => 'gray',
                       }),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\IconColumn::make('show_on_homepage')
                    ->label(admin_t('Homepage'))
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'residential' => admin_t('Residential'),
                        'commercial' => admin_t('Commercial'),
                        'industrial' => admin_t('Industrial'),
                    ]),
                Tables\Filters\SelectFilter::make('product_id')
                    ->relationship('product', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                    ->label(__('admin.labels.product')),
                Tables\Filters\TernaryFilter::make('is_featured'),
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\TernaryFilter::make('show_on_homepage')
                    ->label(admin_t('Homepage')),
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
            'index' => Pages\ListGalleryItems::route('/'),
            'create' => Pages\CreateGalleryItem::route('/create'),
            'edit' => Pages\EditGalleryItem::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
