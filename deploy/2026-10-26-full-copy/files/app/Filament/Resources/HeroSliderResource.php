<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSliderResource\Pages;
use App\Models\HeroSlider;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSliderResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return admin_t('Hero Slide');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Hero Slider');
    }

    public static function getModel(): string
    {
        return HeroSlider::class;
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
                        ->label(admin_t('Title') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('subtitle.' . $locale)
                        ->label(admin_t('Subtitle') . ' (' . strtoupper($locale) . ')')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                        ->maxLength(500)->rows(3),
                    Forms\Components\TextInput::make('tag.' . $locale)
                        ->label(admin_t('Tag') . ' (' . strtoupper($locale) . ')')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('btn_text.' . $locale)
                        ->label(admin_t('Button Text') . ' (' . strtoupper($locale) . ')')
                        ->maxLength(255),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Section::make(admin_t('Slide Content'))
                    ->schema([
                        Forms\Components\Tabs::make('translations')
                            ->tabs($translatableTabs),
                        Forms\Components\TextInput::make('btn_url')
                            ->maxLength(255)
                            ->placeholder(admin_t('e.g. /products')),
                        Forms\Components\Section::make(admin_t('Slide Media'))
                            ->schema([
                                Forms\Components\Select::make('media_type')
                                    ->options([
                                        'image' => __('admin.hero_slider.media_image'),
                                        'video' => __('admin.hero_slider.media_video'),
                                    ])
                                    ->default('image')
                                    ->live()
                                    ->required(),
                                Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                                    ->collection('hero_images')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(8192)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->helperText(fn (Get $get) => $get('media_type') === 'video'
                                        ? __('admin.hero_slider.poster_hint')
                                        : __('admin.hero_slider.image_hint'))
                                    ->required(fn (Get $get) => $get('media_type') !== 'video'),
                                Forms\Components\SpatieMediaLibraryFileUpload::make('video')
                                    ->collection('hero_videos')
                                    ->maxSize(102400)
                                    ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                                    ->helperText(__('admin.hero_slider.video_hint'))
                                    ->visible(fn (Get $get) => $get('media_type') === 'video')
                                    ->required(fn (Get $get) => $get('media_type') === 'video'),
                            ]),
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('sort_order')
                                ->numeric()
                                ->default(0),
                            Forms\Components\Toggle::make('is_active')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->getStateUsing(fn ($record) => $record->getFirstMediaUrl('hero_images'))
                    ->circular()
                    ->size(60),
                Tables\Columns\TextColumn::make('title')
                    ->limit(40)
                    ->searchable(),
                Tables\Columns\TextColumn::make('media_type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'video'
                        ? __('admin.hero_slider.media_video')
                        : __('admin.hero_slider.media_image'))
                    ->color(fn ($state) => $state === 'video' ? 'warning' : 'info'),
                Tables\Columns\TextColumn::make('tag')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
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
            'index' => Pages\ListHeroSliders::route('/'),
            'create' => Pages\CreateHeroSlider::route('/create'),
            'edit' => Pages\EditHeroSlider::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
