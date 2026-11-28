<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuoteResource\Pages;
use App\Filament\Resources\QuoteResource\RelationManagers\QuoteItemsRelationManager;
use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\Quote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Sales');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('admin.resources.quotes.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.quotes.plural');
    }

    public static function getModel(): string
    {
        return Quote::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-document-text';
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        $groups = ConfiguratorGroup::orderBy('step_number')->get();

        return $infolist
            ->schema([
                Infolists\Components\Section::make(admin_t('Quote Info'))
                    ->schema([
                        Infolists\Components\TextEntry::make('quote_number')
                            ->label(admin_t('Quote #'))
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'draft' => 'gray',
                                'pending' => 'warning',
                                'active' => 'info',
                                'under_review' => 'primary',
                                'in_execution' => 'success',
                                'sent' => 'info',
                                'viewed' => 'warning',
                                'accepted' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('customer.company_name')
                            ->label(admin_t('Customer'))
                            ->icon('heroicon-o-building-office-2'),
                        Infolists\Components\TextEntry::make('customer.email')
                            ->label(admin_t('Email'))
                            ->icon('heroicon-o-envelope'),
                        Infolists\Components\TextEntry::make('customer.phone')
                            ->label(admin_t('Phone'))
                            ->icon('heroicon-o-phone'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make(admin_t('Veranda Configuration'))
                    ->description(admin_t('All selected parameters from the configurator'))
                    ->schema([
                        Infolists\Components\TextEntry::make('configurator_data.width')
                            ->label(admin_t('Width'))
                            ->suffix(' m'),
                        Infolists\Components\TextEntry::make('configurator_data.depth')
                            ->label(admin_t('Depth'))
                            ->suffix(' m'),
                        Infolists\Components\TextEntry::make('configurator_data.height')
                            ->label(admin_t('Height'))
                            ->suffix(' m')
                            ->visible(fn ($record) => ! empty($record->configurator_data['height'])),
                        Infolists\Components\TextEntry::make('configurator_data.area')
                            ->label(admin_t('Area'))
                            ->suffix(' m²'),
                    ])
                    ->columns(3)
                    ->visible(fn ($record) => !empty($record->configurator_data)),

                Infolists\Components\Section::make(admin_t('Selected Options'))
                    ->schema([
                        ...$groups->map(function ($group) {
                            return Infolists\Components\TextEntry::make("configurator_data.selections.{$group->slug}.option_name")
                                ->label($group->name)
                                ->placeholder(admin_t('Not selected'))
                                ->formatStateUsing(function ($state, $record) use ($group) {
                                    $selections = $record->configurator_data['selections'] ?? [];
                                    $selection = $selections[$group->slug] ?? [];
                                    $text = (string) ($selection['option_name'] ?? $state ?? '');
                                    if (!empty($selection['sub_option_name'])) {
                                        $text .= ' » ' . $selection['sub_option_name'];
                                    }
                                    return $text;
                                })
                                ->hint(function ($record) use ($group) {
                                    $selections = $record->configurator_data['selections'] ?? [];
                                    $selection = $selections[$group->slug] ?? [];
                                    $specs = \App\Support\ConfiguratorData::mergeSpecs(
                                        $selection['technical_specs'] ?? [],
                                        $selection['sub_technical_specs'] ?? [],
                                    );
                                    if (empty($specs)) {
                                        return null;
                                    }
                                    return collect($specs)
                                        ->map(fn ($spec) => ($spec['label'] ?? '') . ': ' . ($spec['value'] ?? ''))
                                        ->implode(' · ');
                                })
                                ->icon(function ($record) use ($group) {
                                    $selections = $record->configurator_data['selections'] ?? [];
                                    return isset($selections[$group->slug]) ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle';
                                })
                                ->color(function ($record) use ($group) {
                                    $selections = $record->configurator_data['selections'] ?? [];
                                    return isset($selections[$group->slug]) ? 'success' : 'gray';
                                });
                        })->toArray(),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => !empty($record->configurator_data['selections'])),

                Infolists\Components\Section::make(admin_t('Pricing Breakdown'))
                    ->schema([
                        Infolists\Components\TextEntry::make('configurator_data.base_price')
                            ->label(admin_t('Base Price'))
                            ->money('EUR')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('configurator_data.options_adjustment')
                            ->label(admin_t('Options Adjustment'))
                            ->money('EUR')
                            ->placeholder('€0')
                            ->color(fn ($state) => ($state ?? 0) > 0 ? 'warning' : 'gray'),
                        Infolists\Components\TextEntry::make('configurator_data.subtotal')
                            ->label(admin_t('Subtotal'))
                            ->money('EUR')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('configurator_data.vat')
                            ->label(admin_t('VAT'))
                            ->money('EUR')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('total')
                            ->label(admin_t('Total'))
                            ->money('EUR')
                            ->weight('bold')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('discount_percent')
                            ->label(admin_t('Discount'))
                            ->suffix('%')
                            ->placeholder('0')
                            ->visible(fn ($record) => $record->discount_percent > 0),
                        Infolists\Components\TextEntry::make('discount_amount')
                            ->label(admin_t('Discount Amount'))
                            ->money('EUR')
                            ->placeholder('€0')
                            ->visible(fn ($record) => $record->discount_amount > 0),
                    ])
                    ->columns(3)
                    ->visible(fn ($record) => !empty($record->configurator_data)),

                Infolists\Components\Section::make(admin_t('Details'))
                    ->schema([
                        Infolists\Components\TextEntry::make('valid_until')
                            ->label(admin_t('Valid Until'))
                            ->date()
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('notes')
                            ->label(admin_t('Notes'))
                            ->placeholder(admin_t('No notes'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function hasNestedConfiguratorData(?Quote $record): bool
    {
        $data = $record?->configurator_data;

        return is_array($data) && collect($data)->contains(fn ($value) => is_array($value));
    }

    public static function configuratorSummary(?Quote $record): \Illuminate\Support\HtmlString
    {
        $rows = [];
        foreach ((array) $record?->configurator_data as $key => $value) {
            if ($key === 'selections' && is_array($value)) {
                foreach ($value as $group => $selection) {
                    $label = is_array($selection) ? ($selection['group_name'] ?? $group) : $group;
                    $text = is_array($selection)
                        ? trim(($selection['option_name'] ?? '') . (filled($selection['sub_option_name'] ?? null) ? ' — ' . $selection['sub_option_name'] : ''))
                        : (string) $selection;
                    $rows[] = [$label, $text];
                }
            } else {
                $rows[] = [\Illuminate\Support\Str::headline((string) $key), is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value];
            }
        }

        $html = '<table style="width:100%;font-size:0.875rem;border-collapse:collapse">';
        foreach ($rows as [$label, $text]) {
            $html .= '<tr style="border-bottom:1px solid rgba(148,163,184,.25)"><td style="padding:4px 8px;font-weight:600;width:35%">'
                . e($label) . '</td><td style="padding:4px 8px">' . e($text) . '</td></tr>';
        }

        return new \Illuminate\Support\HtmlString($html . '</table>');
    }

    public static function taxOptions(): array
    {
        return ['21' => '21%', '9' => '9%', '0' => '0%'];
    }

    public static function paymentTermOptions(): array
    {
        return collect(Quote::PAYMENT_TERMS)->map(fn ($label) => admin_t($label))->all();
    }

    /** Quote products offered for the chosen price list (system) — general ones always included. */
    public static function quoteProductOptions(?int $systemId): array
    {
        return \App\Models\ConfiguratorGroup::where('is_active', true)->where('can_be_sold', true)->forProduct($systemId)
            ->orderByDesc('is_favorite')->orderBy('step_number')->get()
            ->mapWithKeys(fn ($g) => [$g->id => ($g->reference ? '[' . $g->reference . '] ' : '') . ($g->name ?: $g->slug)])->all();
    }

    /** Values a line takes over from a quote product, in the customer's language. */
    public static function lineFromQuoteProduct(int $groupId, ?int $customerId): array
    {
        $group = \App\Models\ConfiguratorGroup::find($groupId);
        if (! $group) {
            return [];
        }
        $locale = \App\Models\Customer::find($customerId)?->language ?: app()->getLocale();

        return [
            'configurator_group_id' => $group->id,
            'product_name' => $group->getTranslation('name', $locale) ?: $group->slug,
            'description' => (string) $group->getTranslation('description', $locale),
            'unit' => $group->sale_unit ?: 'piece',
            'unit_price' => (float) $group->sale_price,
            'purchase_price' => (float) $group->purchase_price,
            'tax_rate' => (string) (float) $group->tax_rate,
            'quantity' => 1,
            'discount_percent' => 0,
        ];
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $notesTabs = [];
        foreach ($locales as $locale) {
            $notesTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('notes.' . $locale)
                        ->label(admin_t('Notes') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        $isProduct = fn (Forms\Get $get) => ($get('display_type') ?: 'product') === 'product';

        return $form
            ->schema([
                Forms\Components\ViewField::make('status_bar')
                    ->view('filament.quotes.status-bar')
                    ->dehydrated(false)
                    ->columnSpanFull(),

                Forms\Components\Section::make()
                    ->extraAttributes(['class' => 'quote-sheet'])
                    ->schema([
                        Forms\Components\Placeholder::make('quote_title')
                            ->hiddenLabel()
                            ->content(fn (?Quote $record) => new \Illuminate\Support\HtmlString('<span class="quote-title">' . e($record?->quote_number ?? admin_t('New')) . '</span>'))
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(['default' => 1, 'lg' => 2])->schema([
                            Forms\Components\Group::make([
                                Forms\Components\Select::make('customer_id')
                                    ->label(admin_t('Customer'))
                                    ->relationship('customer', 'company_name')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->company_name ?: ($record->contact_name ?: $record->email))
                                    ->searchable(['company_name', 'contact_name', 'email'])
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->placeholder(admin_t('Type to find a customer…'))
                                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                                        $customer = \App\Models\Customer::find($state);
                                        $address = $customer ? trim(collect([$customer->address, trim(($customer->postal_code ?? '') . ' ' . ($customer->city ?? '')), $customer->country])->filter()->implode("\n")) : null;
                                        $set('invoice_address', $address);
                                        $set('delivery_address', $address);
                                    })
                                    ->createOptionModalHeading(admin_t('Create customer'))
                                    ->createOptionForm([
                                        Forms\Components\Radio::make('customer_type')
                                            ->hiddenLabel()
                                            ->options(['individual' => admin_t('Individual'), 'company' => admin_t('Company')])
                                            ->default('individual')
                                            ->inline()
                                            ->live()
                                            ->dehydrated(false),
                                        Forms\Components\Grid::make(['default' => 1, 'sm' => 2])->schema([
                                            ...CustomerResource::contactFields(),
                                            Forms\Components\TextInput::make('vat_number')->label(admin_t('VAT number'))->maxLength(50),
                                        ]),
                                        Forms\Components\Fieldset::make(admin_t('Address'))->schema([
                                            Forms\Components\TextInput::make('address')->label(admin_t('Street and number'))->columnSpanFull(),
                                            Forms\Components\TextInput::make('postal_code')->label(admin_t('Postal code')),
                                            Forms\Components\TextInput::make('city')->label(admin_t('City')),
                                            Forms\Components\TextInput::make('country')->label(admin_t('Country'))->default('Nederland'),
                                        ])->columns(3),
                                    ])
                                    ->createOptionUsing(function (array $data) {
                                        $data['company_name'] = filled($data['company_name'] ?? null) ? $data['company_name'] : ($data['contact_name'] ?? null);

                                        return \App\Models\Customer::create($data + ['status' => 'active', 'lifecycle_stage' => 'quoted'])->getKey();
                                    }),
                                Forms\Components\Textarea::make('invoice_address')
                                    ->label(admin_t('Invoice address'))
                                    ->rows(2),
                                Forms\Components\Textarea::make('delivery_address')
                                    ->label(admin_t('Delivery address'))
                                    ->rows(2),
                            ]),
                            Forms\Components\Group::make([
                                Forms\Components\DatePicker::make('valid_until')
                                    ->label(admin_t('Expiration'))
                                    ->default(fn () => now()->addDays((int) \App\Models\Setting::get('general', 'quote_valid_days', 30)))
                                    ->required(),
                                Forms\Components\DatePicker::make('quote_date')
                                    ->label(admin_t('Quotation date'))
                                    ->default(fn () => now())
                                    ->required(),
                                Forms\Components\Select::make('price_list_product_id')
                                    ->label(admin_t('Price list'))
                                    ->options(fn () => ConfiguratorGroupResource::systemOptions())
                                    ->placeholder(admin_t('General price list') . ' (EUR)')
                                    ->live()
                                    ->searchable(),
                                Forms\Components\Select::make('payment_terms')
                                    ->label(admin_t('Payment terms'))
                                    ->options(fn () => static::paymentTermOptions())
                                    ->default(fn () => \App\Models\Setting::get('quotes', 'default_payment_terms', 'immediate')),
                            ]),
                        ]),
                    ]),

                Forms\Components\Tabs::make('quote_tabs')
                    ->extraAttributes(['class' => 'quote-tabs'])
                    ->columnSpanFull()
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(admin_t('Order lines'))
                            ->icon('heroicon-o-list-bullet')
                            ->schema([
                                Forms\Components\ViewField::make('lines_header')
                                    ->view('filament.quotes.lines-header')
                                    ->dehydrated(false),
                                Forms\Components\Repeater::make('items')
                                    ->relationship('items', fn ($query) => $query->orderBy('sort_order')->orderBy('id'))
                                    ->mutateRelationshipDataBeforeFillUsing(fn (array $data) => $data + ['size_width' => $data['options']['width'] ?? null, 'size_depth' => $data['options']['depth'] ?? null, 'size_height' => $data['options']['height'] ?? null, 'line_variant_id' => $data['options']['variant_id'] ?? null, 'line_sub_option_id' => $data['options']['sub_option_id'] ?? null])
                                    ->hiddenLabel()
                                    ->orderColumn('sort_order')
                                    ->reorderableWithDragAndDrop()
                                    ->live(debounce: 500)
                                    ->defaultItems(0)
                                    ->extraAttributes(['class' => 'quote-lines'])
                                    ->addActionLabel(admin_t('Add a product'))
                                    ->itemLabel(null)
                                    ->schema([
                                        Forms\Components\Hidden::make('display_type')->default('product'),
                                        Forms\Components\Hidden::make('purchase_price')->default(0),
                                        Forms\Components\Hidden::make('configurator_group_id'),
                                        Forms\Components\Grid::make(12)
                                            ->visible($isProduct)
                                            ->schema([
                                                Forms\Components\Select::make('quote_product_picker')
                                                    ->hiddenLabel()
                                                    ->placeholder(admin_t('Product'))
                                                    ->options(fn (Forms\Get $get) => static::quoteProductOptions($get('../../price_list_product_id')))
                                                    ->searchable()
                                                    ->dehydrated(false)
                                                    ->afterStateHydrated(fn (Forms\Components\Select $component, Forms\Get $get) => $component->state($get('configurator_group_id')))
                                                    ->live()
                                                    ->afterStateUpdated(function ($state, Forms\Get $get, Forms\Set $set) {
                                                        foreach ($state ? static::lineFromQuoteProduct((int) $state, $get('../../customer_id')) : [] as $key => $value) {
                                                            $set($key, $value);
                                                        }
                                                        $set('line_sub_option_id', null);
                                                        $set('line_variant_id', $state ? static::defaultVariantId((int) $state) : null);
                                                        if ($get('line_variant_id')) {
                                                            static::recalculateLine($get, $set);
                                                        }
                                                    })
                                                    ->columnSpan(['default' => 12, 'lg' => 2]),
                                                Forms\Components\TextInput::make('quantity')
                                                    ->hiddenLabel()->placeholder(admin_t('Quantity'))
                                                    ->numeric()->default(1)->minValue(0)->required()
                                                    ->columnSpan(['default' => 4, 'lg' => 2]),
                                                Forms\Components\Select::make('unit')
                                                    ->hiddenLabel()
                                                    ->options(fn () => ConfiguratorGroupResource::unitOptions())
                                                    ->default('piece')->selectablePlaceholder(false)
                                                    ->columnSpan(['default' => 8, 'lg' => 2]),
                                                Forms\Components\TextInput::make('unit_price')
                                                    ->hiddenLabel()->placeholder(admin_t('Unit price'))
                                                    ->numeric()->default(0)->prefix('€')->required()
                                                    ->columnSpan(['default' => 6, 'lg' => 2]),
                                                Forms\Components\Select::make('tax_rate')
                                                    ->hiddenLabel()
                                                    ->options(fn () => static::taxOptions())
                                                    ->default(fn () => (string) (float) \App\Models\Setting::get('general', 'tax_rate_default', 21))
                                                    ->selectablePlaceholder(false)
                                                    ->afterStateHydrated(fn (Forms\Components\Select $component, $state) => $component->state($state === null ? null : (string) (float) $state))
                                                    ->columnSpan(['default' => 6, 'lg' => 2]),
                                                Forms\Components\TextInput::make('discount_percent')
                                                    ->hiddenLabel()->placeholder(admin_t('Disc.%'))
                                                    ->numeric()->default(0)->minValue(0)->maxValue(100)
                                                    ->columnSpan(['default' => 6, 'lg' => 1]),
                                                Forms\Components\Placeholder::make('line_amount')
                                                    ->hiddenLabel()
                                                    ->content(fn (Forms\Get $get) => new \Illuminate\Support\HtmlString('<span class="quote-line-amount">' . \Illuminate\Support\Number::currency(\App\Models\QuoteItem::net((float) $get('quantity'), (float) $get('unit_price'), (float) $get('discount_percent')), 'EUR') . '</span>'))
                                                    ->columnSpan(['default' => 6, 'lg' => 1]),
                                            ]),
                                        // Details of the chosen quote product: pick a variant / sub-option / size,
                                        // price and description follow (they can still be edited by hand).
                                        Forms\Components\Grid::make(12)
                                            ->visible(fn (Forms\Get $get) => ! in_array($get('display_type'), ['section', 'note'], true) && $get('configurator_group_id'))
                                            ->extraAttributes(['class' => 'quote-line-config'])
                                            ->schema([
                                                Forms\Components\Placeholder::make('product_details')
                                                    ->hiddenLabel()
                                                    ->content(fn (Forms\Get $get) => static::productDetails($get))
                                                    ->columnSpan(['default' => 12, 'lg' => 5]),
                                                Forms\Components\Group::make([
                                                    Forms\Components\Radio::make('line_variant_id')
                                                        ->label(admin_t('Variant'))
                                                        ->options(fn (Forms\Get $get) => static::variantOptions((int) $get('configurator_group_id')))
                                                        ->descriptions(fn (Forms\Get $get) => static::variantDescriptions((int) $get('configurator_group_id'), $get))
                                                        ->visible(fn (Forms\Get $get) => static::variantOptions((int) $get('configurator_group_id')) !== [])
                                                        ->live()
                                                        ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                                                            $set('line_sub_option_id', static::defaultVariantId((int) $get('configurator_group_id'), (int) $get('line_variant_id')));
                                                            static::recalculateLine($get, $set);
                                                        })
                                                        ->columns(['default' => 1, 'sm' => 2]),
                                                    Forms\Components\Radio::make('line_sub_option_id')
                                                        ->label(admin_t('Sub-option'))
                                                        ->options(fn (Forms\Get $get) => static::variantOptions((int) $get('configurator_group_id'), (int) $get('line_variant_id')))
                                                        ->descriptions(fn (Forms\Get $get) => static::variantDescriptions((int) $get('configurator_group_id'), $get, (int) $get('line_variant_id')))
                                                        ->visible(fn (Forms\Get $get) => $get('line_variant_id') && static::variantOptions((int) $get('configurator_group_id'), (int) $get('line_variant_id')) !== [])
                                                        ->live()
                                                        ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) => static::recalculateLine($get, $set))
                                                        ->columns(['default' => 1, 'sm' => 2]),
                                                    Forms\Components\Grid::make(3)
                                                        ->visible(fn (Forms\Get $get) => static::lineDimensions((int) $get('configurator_group_id')) !== [])
                                                        ->schema(collect(\App\Support\Dimensions::KEYS)->map(fn (string $key) => Forms\Components\TextInput::make('size_' . $key)
                                                            ->label(admin_t(\App\Support\Dimensions::LABELS[$key] . ' (m)'))
                                                            ->numeric()->minValue(0)->step(0.01)
                                                            ->visible(fn (Forms\Get $get) => in_array($key, static::lineDimensions((int) $get('configurator_group_id')), true))
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) => static::recalculateLine($get, $set)))->all()),
                                                    Forms\Components\Placeholder::make('price_list_hint')
                                                        ->hiddenLabel()
                                                        ->visible(fn (Forms\Get $get) => \App\Models\ConfiguratorPricing::groupHasList((int) $get('configurator_group_id')))
                                                        ->content(fn (Forms\Get $get) => static::priceListHint($get)),
                                                ])->columnSpan(['default' => 12, 'lg' => 7]),
                                            ]),
                                        // a website request line with several choices: list them with their details
                                        Forms\Components\Placeholder::make('line_selections')
                                            ->hiddenLabel()
                                            ->visible(fn (Forms\Get $get) => ! $get('configurator_group_id') && count((array) ($get('options')['selections'] ?? [])) > 0)
                                            ->content(fn (Forms\Get $get) => new \Illuminate\Support\HtmlString(view('filament.quotes.line-selections', [
                                                'selections' => \App\Support\ConfiguratorData::normalizeSelections((array) ($get('options')['selections'] ?? [])),
                                                'prices' => collect((array) ($get('options')['selections'] ?? []))->map(fn ($s) => (float) ($s['price_adjustment'] ?? 0))->values()->all(),
                                            ])->render())),
                                        // One field per value (hidden duplicates would wipe the value on save):
                                        // the name is the product name or the section title, the description the
                                        // product description or the note text.
                                        Forms\Components\TextInput::make('product_name')
                                            ->hiddenLabel()
                                            ->placeholder(fn (Forms\Get $get) => $get('display_type') === 'section' ? admin_t('Section title') : admin_t('Product name on the quote'))
                                            ->visible(fn (Forms\Get $get) => $get('display_type') !== 'note')
                                            ->required(fn (Forms\Get $get) => $get('display_type') !== 'note')
                                            ->maxLength(255)
                                            ->extraInputAttributes(fn (Forms\Get $get) => $get('display_type') === 'section' ? ['class' => 'quote-section-input'] : []),
                                        Forms\Components\Textarea::make('description')
                                            ->hiddenLabel()
                                            ->placeholder(fn (Forms\Get $get) => $get('display_type') === 'note' ? admin_t('Note') : admin_t('Description (dimensions, aluminium, glass, gutter…)'))
                                            ->visible(fn (Forms\Get $get) => $get('display_type') !== 'section')
                                            ->rows(2)->autosize(),
                                    ])
                                    ->mutateRelationshipDataBeforeCreateUsing(fn (array $data) => static::normalizeLine($data))
                                    ->mutateRelationshipDataBeforeSaveUsing(fn (array $data, \Illuminate\Database\Eloquent\Model $record) => static::normalizeLine($data, $record->options ?? [])),
                                Forms\Components\Actions::make([
                                    // older website requests hold every chosen product in one line
                                    Forms\Components\Actions\Action::make('splitConfigurator')
                                        ->label(admin_t('Show each chosen product as its own line'))
                                        ->icon('heroicon-o-queue-list')
                                        ->color('warning')
                                        ->visible(fn (?Quote $record) => $record && \App\Support\ConfiguratorQuoteLines::combinedLine($record))
                                        ->requiresConfirmation()
                                        ->modalDescription(admin_t('The combined configurator line is replaced by the veranda and one line per chosen product, with the same total. Unsaved changes on this page are lost.'))
                                        ->action(function (Quote $record, $livewire) {
                                            \App\Support\ConfiguratorQuoteLines::split($record);
                                            \Filament\Notifications\Notification::make()->title(admin_t('Lines updated'))->success()->send();
                                            $livewire->redirect(static::getUrl('edit', ['record' => $record]));
                                        }),
                                    Forms\Components\Actions\Action::make('addSection')
                                        ->label(admin_t('Add a section'))
                                        ->link()
                                        ->action(fn (Forms\Get $get, Forms\Set $set) => $set('items', array_merge($get('items') ?? [], [(string) \Illuminate\Support\Str::uuid() => ['display_type' => 'section', 'product_name' => '']]))),
                                    Forms\Components\Actions\Action::make('addNote')
                                        ->label(admin_t('Add a note'))
                                        ->link()
                                        ->action(fn (Forms\Get $get, Forms\Set $set) => $set('items', array_merge($get('items') ?? [], [(string) \Illuminate\Support\Str::uuid() => ['display_type' => 'note', 'description' => '']]))),
                                    Forms\Components\Actions\Action::make('catalog')
                                        ->label(admin_t('Catalog'))
                                        ->icon('heroicon-o-squares-2x2')
                                        ->link()
                                        ->modalHeading(admin_t('Choose products'))
                                        ->modalWidth('5xl')
                                        ->modalSubmitActionLabel(admin_t('Confirm'))
                                        ->form(fn (Forms\Get $get) => [
                                            Forms\Components\ViewField::make('quantities')
                                                ->hiddenLabel()
                                                ->view('filament.quotes.catalog', [
                                                    'products' => \App\Models\ConfiguratorGroup::where('is_active', true)->where('can_be_sold', true)
                                                        ->forProduct($get('price_list_product_id'))
                                                        ->orderBy('step_number')->get(),
                                                    'units' => ConfiguratorGroupResource::unitOptions(),
                                                ])
                                                ->default([]),
                                        ])
                                        ->action(function (array $data, Forms\Get $get, Forms\Set $set) {
                                            $items = $get('items') ?? [];
                                            foreach ((array) ($data['quantities'] ?? []) as $groupId => $qty) {
                                                if ((float) $qty <= 0) {
                                                    continue;
                                                }
                                                $line = static::lineFromQuoteProduct((int) $groupId, $get('customer_id'));
                                                if ($line) {
                                                    $items[(string) \Illuminate\Support\Str::uuid()] = ['display_type' => 'product', 'quote_product_picker' => (int) $groupId] + array_merge($line, ['quantity' => (float) $qty]);
                                                }
                                            }
                                            $set('items', $items);
                                        }),
                                ])->key('line_actions')->extraAttributes(['class' => 'quote-line-actions']),
                                Forms\Components\Grid::make(['default' => 1, 'lg' => 2])->schema([
                                    Forms\Components\Placeholder::make('terms')
                                        ->hiddenLabel()
                                        ->content(fn () => ($url = \App\Models\Setting::get('quotes', 'terms_url', ''))
                                            ? new \Illuminate\Support\HtmlString(e(admin_t('Terms & Conditions')) . ': <a class="quote-terms" href="' . e($url) . '" target="_blank">' . e($url) . '</a>')
                                            : ''),
                                    Forms\Components\Placeholder::make('totals')
                                        ->hiddenLabel()
                                        ->content(fn (Forms\Get $get) => static::totalsHtml((array) ($get('items') ?? []))),
                                ]),
                            ]),
                        Forms\Components\Tabs\Tab::make(admin_t('Other info'))
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                                    Forms\Components\Select::make('created_by')
                                        ->label(admin_t('Salesperson'))
                                        ->relationship('createdBy', 'name')
                                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->name ?: $record->email)
                                        ->default(fn () => auth()->id())
                                        ->searchable()
                                        ->preload(),
                                    Forms\Components\Select::make('status')
                                        ->label(admin_t('Status'))
                                        ->options(static::statusOptions())
                                        ->default('draft')
                                        ->required(),
                                    Forms\Components\Select::make('coupon_id')
                                        ->label(admin_t('Coupon'))
                                        ->relationship('coupon', 'code')
                                        ->nullable(),
                                ]),
                                Forms\Components\Tabs::make('translations')
                                    ->tabs($notesTabs)
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make(admin_t('Veranda Configuration'))
                            ->icon('heroicon-o-home-modern')
                            ->visible(fn (?Quote $record) => filled($record?->configurator_data))
                            ->schema([
                                Forms\Components\KeyValue::make('configurator_data')
                                    ->label(admin_t('Configurator Data'))
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->visible(fn (?Quote $record) => ! static::hasNestedConfiguratorData($record)),
                                // Website configurator quotes hold nested selections, which KeyValue cannot edit:
                                // show them read-only (the hidden KeyValue is not saved, so the data is preserved).
                                Forms\Components\Placeholder::make('configurator_data_summary')
                                    ->label(admin_t('Configurator Data'))
                                    ->columnSpanFull()
                                    ->visible(fn (?Quote $record) => static::hasNestedConfiguratorData($record))
                                    ->content(fn (?Quote $record) => static::configuratorSummary($record)),
                            ]),
                    ]),
            ]);
    }

    public static function statusOptions(): array
    {
        return [
            'draft' => admin_t('Quotation'),
            'sent' => admin_t('Quotation sent'),
            'viewed' => admin_t('Viewed'),
            'pending' => admin_t('Pending'),
            'active' => admin_t('Active'),
            'under_review' => admin_t('Under review'),
            'in_execution' => admin_t('In execution'),
            'accepted' => admin_t('Accepted'),
            'completed' => admin_t('Sales order'),
            'rejected' => admin_t('Rejected'),
            'cancelled' => admin_t('Cancelled'),
        ];
    }

    /** Variants of a quote product (or sub-options of one variant), labelled for the admin. */
    public static function variantOptions(int $groupId, ?int $parentId = null): array
    {
        if (! $groupId) {
            return [];
        }

        return \App\Models\ConfiguratorOption::where('group_id', $groupId)->where('is_active', true)
            ->when($parentId, fn ($q) => $q->where('parent_id', $parentId), fn ($q) => $q->whereNull('parent_id'))
            ->orderBy('sort_order')->get()
            ->mapWithKeys(fn ($o) => [$o->id => \App\Models\ConfiguratorGroup::pickLocale($o->getTranslations('name'), app()->getLocale()) ?: ('#' . $o->id)])
            ->all();
    }

    /**
     * Dimensions a quote-product line asks for: the ones its systems use (any of them), the quote page
     * settings for a general product; none when the product's price does not follow the size.
     */
    public static function lineDimensions(int $groupId): array
    {
        $group = $groupId ? \App\Models\ConfiguratorGroup::with('products')->find($groupId) : null;
        if (! $group) {
            return [];
        }
        $sized = \App\Models\ConfiguratorPricing::groupHasList($group->id)
            || \App\Models\ConfiguratorOption::where('group_id', $group->id)->whereNotIn('price_unit', ['fixed', ''])->exists();
        if (! $sized) {
            return [];
        }
        $enabled = $group->products->isEmpty()
            ? \App\Support\Dimensions::defaults()['enabled']
            : $group->products->flatMap(fn ($p) => \App\Support\Dimensions::enabled($p))->unique()->all();

        return array_values(array_intersect(\App\Support\Dimensions::KEYS, $enabled));
    }

    /** [width, depth, height] of a line; null for a dimension left empty. */
    public static function lineSize(Forms\Get $get): array
    {
        return array_map(fn (string $key) => filled($get('size_' . $key)) ? (float) $get('size_' . $key) : null, \App\Support\Dimensions::KEYS);
    }

    /** Price of each variant for the size on the line ("+€ 950" / "included"). */
    public static function variantDescriptions(int $groupId, Forms\Get $get, ?int $parentId = null): array
    {
        [$width, $depth, $height] = static::lineSize($get);

        return \App\Models\ConfiguratorOption::where('group_id', $groupId)->where('is_active', true)
            ->when($parentId, fn ($q) => $q->where('parent_id', $parentId), fn ($q) => $q->whereNull('parent_id'))
            ->get()
            ->mapWithKeys(function ($o) use ($width, $depth, $height) {
                $price = \App\Models\ConfiguratorPricing::optionPrice($o, $width, $depth, null, $height);

                return [$o->id => $price > 0 ? '+' . \Illuminate\Support\Number::currency($price, 'EUR') : admin_t('Included')];
            })
            ->all();
    }

    /** The default variant (or default sub-option of a variant), else the first one. */
    public static function defaultVariantId(int $groupId, ?int $parentId = null): ?int
    {
        $options = \App\Models\ConfiguratorOption::where('group_id', $groupId)->where('is_active', true)
            ->when($parentId, fn ($q) => $q->where('parent_id', $parentId), fn ($q) => $q->whereNull('parent_id'))
            ->orderByDesc('is_default')->orderBy('sort_order')->pluck('id');

        return $options->first();
    }

    /**
     * Unit price and description of a line from its product, variant, sub-option and size:
     * price = product price + variant price + sub-option price (price lists follow the size),
     * or the product's own price list when no variant is chosen.
     */
    public static function recalculateLine(Forms\Get $get, Forms\Set $set): void
    {
        $group = \App\Models\ConfiguratorGroup::find($get('configurator_group_id'));
        if (! $group) {
            return;
        }
        [$width, $depth, $height] = static::lineSize($get);
        $variant = \App\Models\ConfiguratorOption::find($get('line_variant_id'));
        $sub = $variant ? \App\Models\ConfiguratorOption::where('parent_id', $variant->id)->find($get('line_sub_option_id')) : null;

        if ($variant) {
            $price = (float) $group->sale_price
                + \App\Models\ConfiguratorPricing::optionPrice($variant, $width, $depth, null, $height)
                + ($sub ? \App\Models\ConfiguratorPricing::optionPrice($sub, $width, $depth, null, $height) : 0);
        } else {
            $hasSize = $width !== null || $depth !== null || $height !== null;
            $price = ($hasSize ? \App\Models\ConfiguratorPricing::groupPrice($group, $width, $depth, $height) : null) ?? (float) $group->sale_price;
        }
        $set('unit_price', round($price, 2));

        // description in the customer's language
        $locale = \App\Models\Customer::find($get('../../customer_id'))?->language ?: app()->getLocale();
        $set('description', static::lineDescription($group, $variant, $sub, (float) $width, (float) $depth, $locale, $height));
    }

    public static function lineDescription(\App\Models\ConfiguratorGroup $group, ?\App\Models\ConfiguratorOption $variant, ?\App\Models\ConfiguratorOption $sub, float $width, float $depth, string $locale, ?float $height = null): string
    {
        $pick = fn ($model, string $field) => \App\Models\ConfiguratorGroup::pickLocale($model->getTranslations($field), $locale);
        $lines = [];
        if ($variant) {
            $lines[] = $pick($variant, 'name') . ($sub ? ' — ' . $pick($sub, 'name') : '');
            $attributes = collect($variant->attributeList($locale))->keyBy('label')
                ->merge(collect($sub?->attributeList($locale) ?? [])->keyBy('label'));
            foreach ($attributes as $attribute) {
                $lines[] = $attribute['label'] . ': ' . $attribute['value'];
            }
        }
        $size = \App\Support\Dimensions::label($width ?: null, $depth ?: null, $height ?: null);
        if ($size !== '') {
            $lines[] = $size;
        }
        $description = trim((string) $pick($group, 'description'));
        if ($description !== '') {
            $lines[] = $description;
        }

        return implode("\n", array_filter($lines));
    }

    /** Card with the picture, description and specifications of the chosen product / variant. */
    public static function productDetails(Forms\Get $get): \Illuminate\Contracts\Support\Htmlable
    {
        $group = \App\Models\ConfiguratorGroup::find($get('configurator_group_id'));
        $variant = \App\Models\ConfiguratorOption::find($get('line_variant_id'));
        $sub = $variant ? \App\Models\ConfiguratorOption::where('parent_id', $variant->id)->find($get('line_sub_option_id')) : null;

        return new \Illuminate\Support\HtmlString($group ? view('filament.quotes.product-details', [
            'group' => $group,
            'variant' => $variant,
            'sub' => $sub,
            'width' => static::lineSize($get)[0],
            'depth' => static::lineSize($get)[1],
            'height' => static::lineSize($get)[2],
        ])->render() : '');
    }

    public static function priceListHint(Forms\Get $get): string
    {
        $group = \App\Models\ConfiguratorGroup::find($get('configurator_group_id'));
        if (! $group) {
            return '';
        }
        [$width, $depth, $height] = static::lineSize($get);
        if ($width === null && $depth === null && $height === null) {
            return admin_t('This product has a price list: enter the size to fill in the price.');
        }
        $price = \App\Models\ConfiguratorPricing::groupPrice($group, $width, $depth, $height);
        $variant = \App\Models\ConfiguratorOption::find($get('line_variant_id'));
        if ($price === null && ! $variant) {
            return admin_t('No price row for this size in the price list; enter the price yourself.');
        }

        return admin_t('Price from the price list') . ': ' . \Illuminate\Support\Number::currency((float) $get('unit_price'), 'EUR');
    }

    /** Fill required columns and the line amount before a line is stored. */    public static function normalizeLine(array $data, array $existingOptions = []): array
    {
        $type = $data['display_type'] ?? 'product';
        unset($data['quote_product_picker']);
        // the size of a price-list line lives in the line options next to any configurator data
        $width = $data['size_width'] ?? null;
        $depth = $data['size_depth'] ?? null;
        $height = $data['size_height'] ?? null;
        $variantId = $data['line_variant_id'] ?? null;
        $subOptionId = $data['line_sub_option_id'] ?? null;
        unset($data['size_width'], $data['size_depth'], $data['size_height'], $data['line_variant_id'], $data['line_sub_option_id']);
        $options = array_merge($existingOptions, $data['options'] ?? []);
        unset($options['width'], $options['depth'], $options['height'], $options['variant_id'], $options['sub_option_id']);
        if (filled($variantId)) {
            $options['variant_id'] = (int) $variantId;
        }
        if (filled($subOptionId)) {
            $options['sub_option_id'] = (int) $subOptionId;
        }
        if (filled($width)) {
            $options['width'] = (float) $width;
        }
        if (filled($depth)) {
            $options['depth'] = (float) $depth;
        }
        if (filled($height)) {
            $options['height'] = (float) $height;
        }
        $data['options'] = $options ?: null;
        $data['product_name'] = (string) ($data['product_name'] ?? '');
        if ($type !== 'product') {
            return array_merge($data, ['quantity' => 0, 'unit_price' => 0, 'discount_percent' => 0, 'tax_rate' => 0, 'purchase_price' => 0, 'subtotal' => 0]);
        }
        $data['quantity'] = (float) ($data['quantity'] ?? 1);
        $data['unit_price'] = (float) ($data['unit_price'] ?? 0);
        $data['discount_percent'] = (float) ($data['discount_percent'] ?? 0);
        $data['tax_rate'] = (float) ($data['tax_rate'] ?? 21);
        $data['purchase_price'] = (float) ($data['purchase_price'] ?? 0);
        $data['subtotal'] = \App\Models\QuoteItem::net($data['quantity'], $data['unit_price'], $data['discount_percent']);

        return $data;
    }

    /** Odoo-style totals block (untaxed, VAT per rate, total, margin) from the live line state. */
    public static function totalsHtml(array $items): \Illuminate\Support\HtmlString
    {
        $untaxed = 0.0; $margin = 0.0; $taxes = [];
        foreach ($items as $line) {
            if (($line['display_type'] ?? 'product') !== 'product') {
                continue;
            }
            $net = \App\Models\QuoteItem::net((float) ($line['quantity'] ?? 0), (float) ($line['unit_price'] ?? 0), (float) ($line['discount_percent'] ?? 0));
            $rate = (float) ($line['tax_rate'] ?? 0);
            $untaxed += $net;
            $taxes[(string) $rate] = ($taxes[(string) $rate] ?? 0) + round($net * $rate / 100, 2);
            $margin += $net - (float) ($line['purchase_price'] ?? 0) * (float) ($line['quantity'] ?? 0);
        }
        $money = fn ($v) => e(\Illuminate\Support\Number::currency($v, 'EUR'));
        $rows = '<tr><td>' . e(admin_t('Untaxed amount')) . '</td><td>' . $money($untaxed) . '</td></tr>';
        foreach ($taxes as $rate => $amount) {
            if ((float) $rate > 0) {
                $rows .= '<tr><td>' . e(admin_t('VAT')) . ' ' . (float) $rate . '%</td><td>' . $money($amount) . '</td></tr>';
            }
        }
        $total = $untaxed + array_sum($taxes);
        $rows .= '<tr class="quote-total"><td>' . e(admin_t('Total')) . '</td><td>' . $money($total) . '</td></tr>';
        $pct = $untaxed > 0 ? round($margin / $untaxed * 100, 2) : 0;
        $rows .= '<tr class="quote-margin"><td>' . e(admin_t('Margin')) . '</td><td>' . $money($margin) . ' (' . $pct . '%)</td></tr>';

        return new \Illuminate\Support\HtmlString('<table class="quote-totals">' . $rows . '</table>');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['customer', 'createdBy']))
            ->recordUrl(fn (Quote $record) => static::getUrl('edit', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('quote_number')
                    ->label(admin_t('Number'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(admin_t('Creation date'))
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(admin_t('Customer'))
                    ->state(fn (Quote $record) => $record->customer?->company_name ?: ($record->customer?->contact_name ?: '—'))
                    ->searchable(['company_name', 'contact_name']),
                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label(admin_t('Salesperson'))
                    ->badge()
                    ->color('gray')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('total')
                    ->label(admin_t('Total'))
                    ->money('EUR')
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->money('EUR')),
                Tables\Columns\TextColumn::make('status')
                    ->label(admin_t('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => static::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'pending' => 'warning',
                        'active' => 'info',
                        'under_review' => 'primary',
                        'in_execution', 'accepted', 'completed' => 'success',
                        'sent' => 'info',
                        'viewed' => 'warning',
                        'rejected', 'expired' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('valid_until')
                    ->label(admin_t('Expiration'))
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('configurator_data.area')
                    ->label(admin_t('Area'))
                    ->suffix(' m²')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(admin_t('Status'))
                    ->options(fn () => static::statusOptions()),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                        ->when($data['until'] ?? null, fn ($q) => $q->whereDate('created_at', '<=', $data['until']))),
                Tables\Filters\SelectFilter::make('customer_id')
                    ->label(admin_t('Customer'))
                    ->relationship('customer', 'company_name'),
                Tables\Filters\SelectFilter::make('created_by')
                    ->label(admin_t('Salesperson'))
                    ->relationship('createdBy', 'name'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ViewAction::make(),
                    \App\Filament\Support\QuotePrintAction::make(Tables\Actions\Action::class),
                    Tables\Actions\Action::make('duplicate')
                        ->label(admin_t('Duplicate'))
                        ->icon('heroicon-o-document-duplicate')
                        ->action(fn (Quote $record) => redirect(static::getUrl('edit', ['record' => static::duplicate($record)]))),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('export')
                        ->label(admin_t('Export'))
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (\Illuminate\Support\Collection $records) => \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\QuotesExport($records->pluck('id')->all()), 'quotes.xlsx'))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('duplicate')
                        ->label(admin_t('Duplicate'))
                        ->icon('heroicon-o-document-duplicate')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $records->each(fn (Quote $quote) => static::duplicate($quote));
                            \Filament\Notifications\Notification::make()->title(admin_t('Quotes duplicated'))->success()->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('markSent')
                        ->label(admin_t('Mark as sent'))
                        ->icon('heroicon-o-paper-airplane')
                        ->action(fn (\Illuminate\Support\Collection $records) => $records->each->update(['status' => 'sent', 'sent_at' => now()]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('sendEmail')
                        ->label(admin_t('Send by email'))
                        ->icon('heroicon-o-envelope')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $service = app(\App\Services\QuoteService::class);
                            $records->each(fn (Quote $quote) => $service->sendQuoteToCustomer($quote));
                            \Filament\Notifications\Notification::make()->title(admin_t('Quotes sent'))->success()->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('cancel')
                        ->label(admin_t('Cancel quotations'))
                        ->icon('heroicon-o-x-circle')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(fn (\Illuminate\Support\Collection $records) => $records->each->update(['status' => 'cancelled']))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ])->label(admin_t('Actions')),
            ]);
    }

    /** Copy a quote with all its lines as a new draft (new number, today's date). */
    public static function duplicate(Quote $quote): Quote
    {
        $copy = $quote->replicate(['quote_number', 'sent_at', 'viewed_at', 'accepted_at', 'rejected_at', 'activated_at', 'review_started_at', 'rejection_reason']);
        $copy->fill(['status' => 'draft', 'quote_date' => now(), 'valid_until' => now()->addDays((int) \App\Models\Setting::get('general', 'quote_valid_days', 30)), 'created_by' => auth()->id() ?? $quote->created_by]);
        $copy->quote_number = null;
        $copy->save();
        foreach ($quote->items as $item) {
            $copy->items()->create($item->replicate(['quote_id'])->toArray());
        }

        return $copy;
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\QuoteResource\RelationManagers\SupplierQuotesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotes::route('/'),
            'create' => Pages\CreateQuote::route('/create'),
            // must come before /{record}, otherwise "templates" is read as a record id
            'templates' => Pages\QuoteTemplates::route('/templates'),
            'view' => Pages\ViewQuote::route('/{record}'),
            'edit' => Pages\EditQuote::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
