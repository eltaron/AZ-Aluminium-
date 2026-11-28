<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConfiguratorGroupResource\Pages;
use App\Filament\Resources\ConfiguratorGroupResource\RelationManagers\OptionsRelationManager;
use App\Filament\Support\Translatable;
use App\Models\ConfiguratorGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ConfiguratorGroupResource extends Resource
{
    protected static ?string $model = ConfiguratorGroup::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Products');
    }
    protected static ?int $navigationSort = 5;

    public static function getModelLabel(): string
    {
        return admin_t('Quote product');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Quote products');
    }

    public static function getNavigationLabel(): string
    {
        return admin_t('Quote products');
    }

    /** @return array<string, string> */
    public static function unitOptions(): array
    {
        return [
            'm2' => admin_t('Square metre (m²)'),
            'lm' => admin_t('Linear metre'),
            'kg' => admin_t('Kilogram (kg)'),
            'piece' => admin_t('Piece'),
            'set' => admin_t('Set'),
            'hour' => admin_t('Hour'),
        ];
    }

    /** @return array<int, string> */
    public static function systemOptions(): array
    {
        return \App\Models\Product::orderBy('sort_order')->get()
            ->mapWithKeys(fn($p) => [$p->id => $p->name ?: $p->slug])
            ->all();
    }

    public static function form(Form $form): Form
    {
        $locale = Translatable::mainLocale();

        return $form->schema([
            // ── Header: name (with translations), flags, favourite, image ──
            Forms\Components\Section::make()
                ->extraAttributes(['class' => 'qp-head'])
                ->columns(['default' => 1, 'lg' => 4])
                ->schema([
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name.' . $locale)
                            ->label(admin_t('Product'))
                            // empty in this language: show the name from another language as a hint
                            ->placeholder(fn(Forms\Get $get) => ConfiguratorGroup::pickLocale((array) $get('name')) ?: admin_t('e.g. Zip screen (side guide system)'))
                            ->required(Translatable::requiredInAnyLocale('name'))
                            ->maxLength(255)
                            ->extraInputAttributes(['class' => 'qp-name'])
                            ->suffixAction(Translatable::translateAction('name', admin_t('Product name'))),
                        ...Translatable::hiddenTranslations('name'),
                        Forms\Components\Grid::make(['default' => 2, 'sm' => 4])->schema([
                            Forms\Components\Checkbox::make('can_be_sold')->label(admin_t('Can be sold'))->default(true),
                            Forms\Components\Checkbox::make('can_be_purchased')->label(admin_t('Can be purchased'))->default(true),
                            Forms\Components\Checkbox::make('is_active')->label(admin_t('Active'))->default(true),
                            Forms\Components\Checkbox::make('is_favorite')->label('★ ' . admin_t('Favourite')),
                        ]),
                    ])->columnSpan(['lg' => 3]),
                    Forms\Components\Group::make([
                        Forms\Components\ToggleButtons::make('preview_type')
                            ->hiddenLabel()
                            ->options(['2d' => admin_t('2D image'), '3d' => admin_t('3D model')])
                            ->icons(['2d' => 'heroicon-o-photo', '3d' => 'heroicon-o-cube'])
                            ->default('2d')
                            ->inline()
                            ->live(),
                        Forms\Components\FileUpload::make('image')
                            ->hiddenLabel()
                            ->disk('public')
                            ->directory('quote-products')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('120')
                            ->panelAspectRatio('1:1')
                            ->maxSize(4096)
                            ->visible(fn (Forms\Get $get) => $get('preview_type') !== '3d'),
                        Forms\Components\FileUpload::make('model_3d')
                            ->hiddenLabel()
                            ->disk('public')
                            ->directory('quote-products/3d')
                            ->preserveFilenames()
                            ->acceptedFileTypes(['model/gltf-binary', 'application/octet-stream'])
                            ->maxSize(20480)
                            ->helperText(admin_t('The whole scene as one .glb file (max 20 MB). Every part the customer can switch is a top-level object with a clear name, e.g. PART_roof_glass.'))
                            ->visible(fn (Forms\Get $get) => $get('preview_type') === '3d'),
                        Forms\Components\Placeholder::make('model_parts_found')
                            ->label(admin_t('Parts in the 3D model'))
                            ->content(function (?ConfiguratorGroup $record) {
                                $info = \App\Support\GlbModel::inspect($record?->model_3d);

                                if (! $info['parts']) {
                                    return admin_t('Save to read the parts of the uploaded file.');
                                }
                                $list = e(implode(', ', $info['parts']));
                                if ($info['empty']) {
                                    $list .= '<br><span style="color:#b45309">⚠ ' . e(admin_t('Empty parts (nothing to show, fill them in the 3D file)')) . ': ' . e(implode(', ', $info['empty'])) . '</span>';
                                }

                                return new \Illuminate\Support\HtmlString($list);
                            })
                            ->visible(fn (Forms\Get $get) => $get('preview_type') === '3d'),
                    ])->columnSpan(['lg' => 1]),
                ]),

            Forms\Components\Tabs::make('product_tabs')
                ->columnSpanFull()
                ->persistTabInQueryString()
                ->tabs([
                    Forms\Components\Tabs\Tab::make(admin_t('General information'))
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            Forms\Components\Grid::make(['default' => 1, 'lg' => 2])->schema([
                                Forms\Components\Group::make([
                                    Forms\Components\Radio::make('product_type')
                                        ->label(admin_t('Product type'))
                                        ->options(collect(ConfiguratorGroup::TYPES)->map(fn($l) => admin_t($l))->all())
                                        ->default('goods')
                                        ->inline()
                                        ->required(),
                                    Forms\Components\Select::make('sale_unit')
                                        ->label(admin_t('Sale unit'))
                                        ->options(static::unitOptions())->default('m2')->required()->selectablePlaceholder(false),
                                    Forms\Components\Select::make('purchase_unit')
                                        ->label(admin_t('Purchase unit'))
                                        ->options(static::unitOptions())->default('m2')->required()->selectablePlaceholder(false),
                                    Forms\Components\Textarea::make('internal_notes')
                                        ->label(admin_t('Internal notes'))
                                        ->placeholder(admin_t('This note is for internal purposes only.'))
                                        ->rows(3),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\TextInput::make('sale_price')
                                        ->label(admin_t('Sales price'))
                                        ->numeric()->minValue(0)->prefix('€')->default(0)
                                        ->live(onBlur: true)
                                        ->dehydrateStateUsing(fn($state) => filled($state) ? $state : 0)
                                        ->helperText(fn(Forms\Get $get) => '(= ' . \Illuminate\Support\Number::currency((float) $get('sale_price') * (1 + (float) $get('tax_rate') / 100), 'EUR') . ' ' . admin_t('incl. tax') . ')'),
                                    Forms\Components\Select::make('tax_rate')
                                        ->label(admin_t('Customer taxes'))
                                        ->options(['21' => '21%', '9' => '9%', '0' => '0%'])
                                        ->default('21')->required()->selectablePlaceholder(false)->live()
                                        ->afterStateHydrated(fn(Forms\Components\Select $component, $state) => $component->state($state === null ? '21' : (string) (float) $state)),
                                    Forms\Components\TextInput::make('purchase_price')
                                        ->label(admin_t('Cost'))
                                        ->numeric()->minValue(0)->prefix('€')->default(0)
                                        ->dehydrateStateUsing(fn($state) => filled($state) ? $state : 0),
                                    Forms\Components\Select::make('purchase_tax_rate')
                                        ->label(admin_t('Vendor taxes'))
                                        ->options(['21' => '21%', '9' => '9%', '0' => '0%'])
                                        ->default('21')->required()->selectablePlaceholder(false)
                                        ->afterStateHydrated(fn(Forms\Components\Select $component, $state) => $component->state($state === null ? '21' : (string) (float) $state)),
                                    Forms\Components\Select::make('product_id')
                                        ->label(admin_t('Category / system'))
                                        ->helperText(admin_t('Leave empty for a general product available for every system.'))
                                        ->options(fn() => static::systemOptions())
                                        ->placeholder(admin_t('General (all systems)'))
                                        ->searchable(),
                                    Forms\Components\TextInput::make('reference')
                                        ->label(admin_t('Internal reference'))
                                        ->placeholder(admin_t('SCREEN250250'))
                                        ->maxLength(100),
                                    Forms\Components\TextInput::make('barcode')
                                        ->label(admin_t('Barcode'))
                                        ->maxLength(100),
                                ]),
                            ]),
                        ]),

                    Forms\Components\Tabs\Tab::make(admin_t('Attributes & variants'))
                        ->icon('heroicon-o-adjustments-horizontal')
                        ->schema([
                            Forms\Components\Repeater::make('product_attributes')
                                ->label(admin_t('Product attributes'))
                                ->helperText(admin_t('E.g. colour or length. Each variant below gets its own value for every attribute.'))
                                ->schema([
                                    Forms\Components\Hidden::make('key')
                                        ->default(fn() => Str::lower(Str::random(8))),
                                    Forms\Components\TextInput::make('name.' . $locale)
                                        ->label(admin_t('Attribute'))
                                        ->required(Translatable::requiredInAnyLocale('name'))
                                        ->maxLength(100)
                                        ->suffixAction(Translatable::translateAction('name', admin_t('Attribute'))),
                                    ...Translatable::hiddenTranslations('name'),
                                ])
                                ->itemLabel(fn(array $state) => ConfiguratorGroup::pickLocale($state['name'] ?? []) ?: null)
                                ->default([])
                                ->collapsible()
                                ->reorderable()
                                ->addActionLabel(admin_t('Add a line')),
                        ]),

                    Forms\Components\Tabs\Tab::make(admin_t('Sales'))
                        ->icon('heroicon-o-shopping-cart')
                        ->schema([
                            Forms\Components\Textarea::make('description.' . $locale)
                                ->label(admin_t('Sales description'))
                                ->helperText(admin_t('This description is copied to the quotation lines (in the customer’s language).'))
                                ->placeholder(admin_t('Dimensions, aluminium, glass, gutter…'))
                                ->rows(6)->autosize()
                                ->hintAction(Translatable::translateAction('description', admin_t('Sales description'), multiline: true)),
                            ...Translatable::hiddenTranslations('description'),
                        ]),

                    Forms\Components\Tabs\Tab::make(admin_t('Configurator step'))
                        ->icon('heroicon-o-queue-list')
                        ->schema([
                            Forms\Components\Grid::make(['default' => 1, 'sm' => 3, 'lg' => 6])->schema([
                                Forms\Components\TextInput::make('slug')
                                    ->label(admin_t('Slug'))
                                    ->required()
                                    ->maxLength(255)
                                    ->default(fn() => 'product-' . Str::lower(Str::random(6)))
                                    ->unique(ignoreRecord: true),
                                Forms\Components\TextInput::make('step_number')
                                    ->label(admin_t('Step #'))
                                    ->numeric()
                                    ->required()
                                    ->default(fn() => (int) ConfiguratorGroup::max('step_number') + 1)
                                    ->minValue(1),
                                Forms\Components\TextInput::make('icon')
                                    ->label(admin_t('Icon (heroicon name)'))
                                    ->placeholder('heroicon-o-sun'),
                                Forms\Components\TextInput::make('min_selections')
                                    ->label(admin_t('Min Selections'))
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(0),
                                Forms\Components\TextInput::make('max_selections')
                                    ->label(admin_t('Max Selections'))
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label(admin_t('Sort order'))
                                    ->numeric()
                                    ->default(0)
                                    ->dehydrateStateUsing(fn($state) => filled($state) ? $state : 0),
                            ]),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query
                ->with(['product', 'options' => fn($q) => $q->where('is_active', true)])
                ->withCount('priceTiers')
                ->orderByDesc('is_favorite'))
            ->contentGrid(['sm' => 2, 'lg' => 3, '2xl' => 4])
            ->paginated([12, 24, 48, 96])
            ->defaultPaginationPageOption(24)
            ->recordUrl(fn(ConfiguratorGroup $record) => static::getUrl('edit', ['record' => $record]))
            ->columns([
                // one designed card per quote product (see resources/views/filament/quote-products/card.blade.php)
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\ViewColumn::make('name')
                        ->view('filament.quote-products.card')
                        ->searchable(['name', 'reference', 'slug'])
                        ->sortable(),
                ]),
            ])
            ->defaultSort('step_number')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label(admin_t('Active')),
                Tables\Filters\TernaryFilter::make('can_be_sold')->label(admin_t('Can be sold')),
                Tables\Filters\TernaryFilter::make('can_be_purchased')->label(admin_t('Can be purchased')),
                Tables\Filters\TernaryFilter::make('is_favorite')->label(admin_t('Favourite')),
                Tables\Filters\SelectFilter::make('product_type')
                    ->label(admin_t('Product type'))
                    ->options(fn() => collect(ConfiguratorGroup::TYPES)->map(fn($l) => admin_t($l))->all()),
                Tables\Filters\SelectFilter::make('product_id')
                    ->label(admin_t('Category / system'))
                    ->options(fn() => static::systemOptions()),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('duplicate')
                        ->label(admin_t('Duplicate'))
                        ->icon('heroicon-o-document-duplicate')
                        ->action(function (ConfiguratorGroup $record) {
                            $copy = $record->replicate(['slug', 'reference', 'price_tiers_count']);
                            $copy->slug = $record->slug . '-' . Str::lower(Str::random(4));
                            $copy->save();
                            // replicate() keeps the stored JSON as is; create() with getAttributes() would encode it twice
                            foreach ($record->options()->whereNull('parent_id')->with('subOptions')->get() as $option) {
                                $optionCopy = $option->replicate();
                                $optionCopy->group_id = $copy->id;
                                $optionCopy->save();
                                foreach ($option->subOptions as $subOption) {
                                    $subCopy = $subOption->replicate();
                                    $subCopy->group_id = $copy->id;
                                    $subCopy->parent_id = $optionCopy->id;
                                    $subCopy->save();
                                }
                            }

                            return redirect(static::getUrl('edit', ['record' => $copy]));
                        }),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OptionsRelationManager::class,
            \App\Filament\Resources\ConfiguratorGroupResource\RelationManagers\PriceTiersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConfiguratorGroups::route('/'),
            'create' => Pages\CreateConfiguratorGroup::route('/create'),
            'edit' => Pages\EditConfiguratorGroup::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
