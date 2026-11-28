<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('admin.resources.pages.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.pages.plural');
    }

    public static function getModel(): string
    {
        return Page::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-document-duplicate';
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
                        ->required($locale === 'en'),
                    Forms\Components\TextInput::make('meta_title.' . $locale)
                        ->label(admin_t('Heading / browser title') . ' (' . strtoupper($locale) . ')')
                        ->helperText(admin_t('Shown as the page heading (e.g. "Our Story" on the About page) and in the browser tab.')),
                    Forms\Components\RichEditor::make('content.' . $locale)
                        ->label(admin_t('Content') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\Textarea::make('meta_description.' . $locale)
                        ->label(admin_t('Meta Description') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText("'about', 'privacy-policy', etc"),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs)
                    ->columnSpanFull(),
                Forms\Components\SpatieMediaLibraryFileUpload::make('page_image')
                    ->label(admin_t('Page image'))
                    ->helperText(admin_t('Main image shown on the page (e.g. the story image on the About page).'))
                    ->collection('page_image')
                    ->image()
                    ->imageEditor()
                    ->maxSize(8192)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->columnSpanFull(),
                Forms\Components\Select::make('template')->default('default')->required()
                    ->options([
                        'default' => admin_t('Default'),
                        'full-width' => admin_t('Full Width'),
                        'landing' => admin_t('Landing'),
                    ]),
                Forms\Components\TextInput::make('sort_order')->default(0)->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                    ->numeric(),
                Forms\Components\Toggle::make('is_active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->getStateUsing(fn ($record) => $record->title)
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->badge()
                    ->copyable(),
                Tables\Columns\TextColumn::make('template')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\Action::make('viewFrontend')
                    ->label(__('admin.labels.view_on_frontend'))
                    ->icon('heroicon-o-eye')
                    ->url(fn (Page $record) => app('router')->has($record->slug) ? route($record->slug) : url("/{$record->slug}"))
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
