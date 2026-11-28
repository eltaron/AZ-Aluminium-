<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'galleryItems';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Gallery');
    }

    public function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $titleTabs = [];
        $descriptionTabs = [];
        foreach ($locales as $locale) {
            $titleTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('title.' . $locale)
                        ->label(admin_t('Title') . ' (' . strtoupper($locale) . ')')
                        ->maxLength(255),
                ]);
            $descriptionTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                        ->rows(2),
                ]);
        }

        return $form
            ->schema([
                SpatieMediaLibraryFileUpload::make('gallery_images')
                    ->collection('gallery_images')
                    ->label(admin_t('Gallery Images'))
                    ->multiple()
                    ->image()
                    ->directory('projects/gallery')
                    ->visibility('public')
                    ->columnSpanFull(),
                Forms\Components\Tabs::make('title_translations')
                    ->tabs($titleTabs)
                    ->columnSpanFull(),
                Forms\Components\Tabs::make('description_translations')
                    ->tabs($descriptionTabs)
                    ->columnSpanFull(),
                Forms\Components\Select::make('product_id')
                    ->label(admin_t('Related Product'))
                    ->relationship('product', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->columnSpan(1),
                Forms\Components\Select::make('category')
                    ->options([
                        'exterior' => admin_t('Exterior'),
                        'interior' => admin_t('Interior'),
                        'detail' => admin_t('Detail'),
                        'process' => admin_t('Process'),
                    ])
                    ->nullable()
                    ->columnSpan(1),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->columnSpan(1),
                Forms\Components\Toggle::make('is_featured')
                    ->columnSpan(1),
                Forms\Components\Toggle::make('is_active')
                    ->default(true)
                    ->columnSpan(1),
                Forms\Components\Toggle::make('show_on_homepage')
                    ->label(admin_t('Show on homepage'))
                    ->default(false)
                    ->columnSpan(1),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\ImageColumn::make('gallery_images'),
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('product.name')
                    ->label(admin_t('Related Product'))
                    ->placeholder('—'),
                Tables\Columns\IconColumn::make('show_on_homepage')
                    ->label(admin_t('Homepage'))
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('show_on_homepage')
                    ->label(admin_t('Homepage')),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, $record): array {
                        foreach (['title', 'description'] as $field) {
                            $raw = $record->getRawOriginal($field);
                            if (is_null($raw) || $raw === '') {
                                continue;
                            }
                            $decoded = json_decode($raw, true);
                            $data[$field] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                                ? $decoded
                                : ['en' => $raw];
                        }
                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
