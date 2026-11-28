<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers\ProductReviewsRelationManager;
use App\Models\Product;
use App\Support\TranslatablePayload;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Products');
    }
    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.resources.products.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.products.plural');
    }

    public static function getModel(): string
    {
        return Product::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-cube';
    }

    public static function form(Form $form): Form
    {
        $locales = TranslatablePayload::locales();
        $localeLabels = TranslatablePayload::localeLabels();

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Tab::make($localeLabels[$locale] ?? strtoupper($locale))
                ->schema([
                    Forms\Components\TextInput::make('name.' . $locale)
                        ->label(admin_t('Name') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en'),
                    Forms\Components\Textarea::make('short_description.' . $locale)
                        ->label(admin_t('Short Description') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\RichEditor::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        $technicalSpecsTabs = [];
        foreach ($locales as $locale) {
            $technicalSpecsTabs[] = Tab::make($localeLabels[$locale] ?? strtoupper($locale))
                ->schema([
                    Forms\Components\KeyValue::make('technical_specs.' . $locale)
                        ->label(admin_t('Technical Specs'))
                        ->keyLabel(admin_t('Attribute'))
                        ->valueLabel(admin_t('Details'))
                        ->addActionLabel(admin_t('Add specification'))
                        ->reorderable(false)
                        ->default([]),
                ]);
        }

        $faqTabs = [];
        foreach ($locales as $locale) {
            $faqTabs[] = Tab::make($localeLabels[$locale] ?? strtoupper($locale))
                ->schema([
                    Forms\Components\Repeater::make('faqs.' . $locale)
                        ->label(admin_t('Frequently Asked Questions'))
                        ->helperText(admin_t('Questions shown in the FAQ tab on the product page.'))
                        ->schema([
                            Forms\Components\TextInput::make('question')
                                ->label(admin_t('Question'))
                                ->required($locale === 'en')
                                ->maxLength(255),
                            Forms\Components\Textarea::make('answer')
                                ->label(admin_t('Answer'))
                                ->required($locale === 'en')
                                ->rows(3),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['question'] ?? null)
                        ->addActionLabel(admin_t('Add question'))
                        ->default([]),
                ]);
        }

        $successStoryTabs = [];
        foreach ($locales as $locale) {
            $successStoryTabs[] = Tab::make($localeLabels[$locale] ?? strtoupper($locale))
                ->schema([
                    Forms\Components\Repeater::make('success_stories.' . $locale)
                        ->label(admin_t('Success Stories With This System'))
                        ->helperText(admin_t('Real installation showcase cards on the product page.'))
                        ->schema([
                            Forms\Components\FileUpload::make('image')
                                ->label(admin_t('Image'))
                                ->image()
                                ->directory('products/stories')
                                ->visibility('public'),
                            Forms\Components\TextInput::make('title')
                                ->label(admin_t('Title'))
                                ->required($locale === 'en')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('location')
                                ->label(admin_t('Location'))
                                ->maxLength(255),
                        ])
                        ->columns(3)
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                        ->addActionLabel(admin_t('Add success story'))
                        ->default([]),
                ]);
        }

        $featureTabs = [];
        foreach ($locales as $locale) {
            $featureTabs[] = Tab::make($localeLabels[$locale] ?? strtoupper($locale))
                ->schema([
                    Forms\Components\Repeater::make('features.' . $locale)
                        ->label(admin_t('Feature blocks'))
                        ->helperText(admin_t('The blocks under the product (e.g. Made to measure, Premium quality, Installation, Warranty). Empty = the standard blocks.'))
                        ->schema([
                            Forms\Components\Select::make('icon')
                                ->label(admin_t('Icon'))
                                ->options(static::featureIcons())
                                ->allowHtml()
                                ->searchable()
                                ->default('fa-solid fa-check'),
                            Forms\Components\TextInput::make('title')
                                ->label(admin_t('Title'))
                                ->required()
                                ->maxLength(120),
                            Forms\Components\Textarea::make('text')
                                ->label(admin_t('Text'))
                                ->rows(2)
                                ->maxLength(300),
                        ])
                        ->columns(3)
                        ->reorderable()
                        ->collapsible()
                        ->maxItems(8)
                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                        ->addActionLabel(admin_t('Add block'))
                        ->default([]),
                ]);
        }

        $optionTabs = [];
        foreach ($locales as $locale) {
            $optionTabs[] = Tab::make($localeLabels[$locale] ?? strtoupper($locale))
                ->schema([
                    Forms\Components\Repeater::make('options.' . $locale)
                        ->label(admin_t('Options & Colors'))
                        ->helperText(admin_t('Shown in the Options & Colors tab on the product page.'))
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->label(admin_t('Group'))
                                ->required($locale === 'en')
                                ->maxLength(255),
                            Forms\Components\TagsInput::make('values')
                                ->label(admin_t('Values'))
                                ->placeholder(admin_t('RAL 7016'))
                                ->rules(['array', 'max:40']),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                        ->addActionLabel(admin_t('Add option group'))
                        ->default([]),
                ]);
        }

        return $form
            ->schema([
                Tabs::make('Product')
                    ->tabs([
                        Tab::make(admin_t('General'))
                            ->schema([
                                Forms\Components\Select::make('category_id')->required()
                                    ->relationship('category', 'name')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => (string) ($record->name ?: ('#' . $record->id)))
                                    ->preload(),
                                Forms\Components\Select::make('form_definition_id')
                                    ->label(admin_t('Technician form (PDF)'))
                                    ->helperText(admin_t('Form the technicians fill in on site for this product. Customers use the own quote page of the product (tab "Quote page").'))
                                    ->relationship('formDefinition', 'slug')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name ?: $record->slug)
                                    ->preload()
                                    ->nullable(),
                                Forms\Components\TextInput::make('slug')
                                    ->unique(ignoreRecord: true)
                                    ->hidden()
                                    ->dehydrated(false),
                                Forms\Components\Toggle::make('is_active')
                                    ->label(admin_t('Active'))
                                    ->helperText(admin_t('Inactive products are hidden from the website.'))
                                    ->default(true),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label(admin_t('Sort order'))
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Tabs::make('translations')
                                    ->tabs($translatableTabs),
                            ]),
                        Tab::make(admin_t('Pricing'))
                            ->schema([
                                Forms\Components\TextInput::make('base_price')->default(0)->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                                    ->numeric()
                                    ->prefix('€'),
                                Forms\Components\Select::make('warranty_years')
                                    ->label(admin_t('Warranty'))
                                    ->options([
                                        2 => admin_t('Up to 2 years'),
                                        5 => admin_t('Up to 5 years'),
                                        10 => admin_t('Up to 10 years'),
                                        15 => admin_t('Up to 15 years'),
                                        25 => admin_t('Up to 25 years'),
                                    ])
                                    ->placeholder(admin_t('No warranty'))
                                    ->helperText(admin_t('Leave empty to hide the warranty on the website.'))
                                    ->default(10),
                            ]),
                        Tab::make(admin_t('Technical Specs'))
                            ->schema([
                                Forms\Components\Tabs::make('technical_specs_translations')
                                    ->tabs($technicalSpecsTabs),
                            ]),
                        Tab::make(admin_t('FAQ'))
                            ->schema([
                                Forms\Components\Tabs::make('faq_translations')
                                    ->tabs($faqTabs),
                            ]),
                        Tab::make(admin_t('Feature blocks'))
                            ->schema([
                                Forms\Components\Tabs::make('features_translations')
                                    ->tabs($featureTabs),
                            ]),
                        Tab::make(admin_t('Success Stories'))
                            ->schema([
                                Forms\Components\Tabs::make('success_stories_translations')
                                    ->tabs($successStoryTabs),
                            ]),
                        Tab::make(admin_t('Options & Colors'))
                            ->schema([
                                Forms\Components\Tabs::make('options_translations')
                                    ->tabs($optionTabs),
                            ]),
                        Tab::make(admin_t('Media'))
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('product_images')
                    ->collection('product_images')
                                    ->multiple()
                                    ->directory('products/images')
                                    ->visibility('public'),
                                SpatieMediaLibraryFileUpload::make('product_thumbnails')
                    ->collection('product_thumbnails')
                                    ->directory('products/thumbnails')
                                    ->visibility('public'),
                                SpatieMediaLibraryFileUpload::make('product_brochures')
                    ->collection('product_brochures')
                                    ->label(admin_t('Brochure (PDF)'))
                                    ->acceptedFileTypes(['application/pdf'])
                                    // the field itself refuses a file that is too big (with a message) instead of a failed upload
                                    ->maxSize(\App\Support\UploadLimit::kilobytes(20480))
                                    ->helperText(fn () => str_replace(':size', round(\App\Support\UploadLimit::kilobytes(20480) / 1024, 1) . ' MB', admin_t('Maximum file size: :size.')))
                                    ->validationMessages([
                                        'max' => str_replace(':size', round(\App\Support\UploadLimit::kilobytes(20480) / 1024, 1) . ' MB', admin_t('The file is too large. The maximum size is :size.')),
                                    ])
                                    ->directory('products/brochures')
                                    ->visibility('public'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->getStateUsing(fn ($record) => $record->name)
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label(__('admin.labels.category')),
                Tables\Columns\TextColumn::make('base_price')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('warranty_years')
                    ->suffix(' years')
                    ->placeholder('—'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => (string) ($record->name ?: ('#' . $record->id))),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ProductResource\RelationManagers\QuoteProductsRelationManager::class,
            ProductResource\RelationManagers\PriceTiersRelationManager::class,
            ProductReviewsRelationManager::class,
        ];
    }

    /** Icons for the feature blocks (Font Awesome class => label). */
    public static function featureIcons(): array
    {
        $icons = [
            'fa-solid fa-ruler-combined' => 'Made to measure', 'fa-solid fa-award' => 'Quality', 'fa-solid fa-screwdriver-wrench' => 'Installation',
            'fa-solid fa-shield-halved' => 'Warranty', 'fa-solid fa-truck-fast' => 'Delivery', 'fa-solid fa-palette' => 'Colours',
            'fa-solid fa-sun' => 'Sun', 'fa-solid fa-cloud-rain' => 'Rain', 'fa-solid fa-snowflake' => 'Winter', 'fa-solid fa-wind' => 'Wind',
            'fa-solid fa-leaf' => 'Eco', 'fa-solid fa-bolt' => 'Electric', 'fa-solid fa-lightbulb' => 'Lighting', 'fa-solid fa-lock' => 'Security',
            'fa-solid fa-house' => 'Home', 'fa-solid fa-gem' => 'Premium', 'fa-solid fa-star' => 'Star', 'fa-solid fa-check' => 'Check',
            'fa-solid fa-thumbs-up' => 'Thumbs up', 'fa-solid fa-euro-sign' => 'Price', 'fa-solid fa-clock' => 'Fast', 'fa-solid fa-hand-holding-heart' => 'Service',
            'fa-solid fa-certificate' => 'Certified', 'fa-solid fa-hammer' => 'Build', 'fa-solid fa-mobile-screen' => 'Remote control', 'fa-solid fa-temperature-half' => 'Insulation',
        ];

        return collect($icons)->map(fn ($label, $class) => e(admin_t($label)))->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }
}
