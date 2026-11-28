<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers\AppointmentsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\InvoicesRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\OrderItemsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\PurchaseOrdersRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\WarrantyClaimsRelationManager;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Sales');
    }
    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.resources.orders.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.orders.plural');
    }

    public static function getModel(): string
    {
        return Order::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-shopping-cart';
    }

    public static function getStatusWorkflow(): array
    {
        return [
            'new' => ['label' => admin_t('New'), 'color' => 'gray', 'icon' => 'heroicon-o-document-text'],
            'quote_sent' => ['label' => admin_t('Quote Sent'), 'color' => 'info', 'icon' => 'heroicon-o-paper-airplane'],
            'confirmed' => ['label' => admin_t('Sales Order'), 'color' => 'warning', 'icon' => 'heroicon-o-check-circle'],
            'invoiced' => ['label' => admin_t('Invoiced'), 'color' => 'success', 'icon' => 'heroicon-o-receipt-percent'],
            'cancelled' => ['label' => admin_t('Cancelled'), 'color' => 'danger', 'icon' => 'heroicon-o-x-circle'],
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
                    Forms\Components\Textarea::make('customer_notes.' . $locale)
                        ->label(__('admin.orders.customer_notes') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\Textarea::make('internal_notes.' . $locale)
                        ->label(__('admin.orders.internal_notes') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Section::make(__('admin.orders.customer_info'))
                    ->icon('heroicon-o-user-group')
                    ->iconColor('primary')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('customer_id')
                                ->relationship('customer', 'company_name')
                                ->searchable()
                                ->preload()
                                ->label(__('admin.labels.customer'))
                                ->required(),
                            Forms\Components\Select::make('language')
                                ->options([
                                    'en' => admin_t('English'),
                                    'ar' => 'العربية',
                                    'nl' => admin_t('Nederlands'),
                                    'de' => admin_t('Deutsch'),
                                    'fr' => admin_t('Français'),
                                    'tr' => admin_t('Türkçe'),
                                ])
                                ->default('en')
                                ->required()
                                ->label(__('admin.orders.language')),
                            Forms\Components\Select::make('quote_id')
                                ->relationship('quote', 'quote_number')
                                ->nullable()
                                ->label(__('admin.orders.from_quote')),
                        ]),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('admin.orders.financial_timing'))
                    ->icon('heroicon-o-calendar-days')
                    ->iconColor('warning')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\DatePicker::make('quote_expiry_date')
                                ->label(__('admin.orders.quote_expiry_date')),
                            Forms\Components\DatePicker::make('installation_date')
                                ->label(__('admin.orders.installation_date')),
                            Forms\Components\TextInput::make('price_list')
                                ->label(__('admin.orders.price_list')),
                            Forms\Components\Select::make('payment_terms')
                                ->options([
                                    'net_30' => __('admin.orders.net_30'),
                                    'net_60' => __('admin.orders.net_60'),
                                    'due_on_receipt' => __('admin.orders.due_on_receipt'),
                                    'partial_upfront' => __('admin.orders.partial_upfront'),
                                ])
                                ->label(__('admin.orders.payment_terms')),
                            Forms\Components\TextInput::make('subtotal')
                                ->numeric()
                                ->default(0)
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                                ->prefix('€')
                                ->label(__('admin.orders.subtotal')),
                            Forms\Components\TextInput::make('discount')
                                ->numeric()
                                ->default(0)
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                                ->prefix('€')
                                ->label(__('admin.orders.discount')),
                            Forms\Components\TextInput::make('total')
                                ->numeric()
                                ->default(0)
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                                ->prefix('€')
                                ->label(__('admin.orders.total')),
                            Forms\Components\TextInput::make('paid_amount')
                                ->numeric()
                                ->default(0)
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                                ->prefix('€')
                                ->label(__('admin.orders.paid_amount')),
                            Forms\Components\Select::make('payment_status')
                                ->options([
                                    'unpaid' => __('admin.orders.unpaid'),
                                    'partial' => __('admin.orders.partial'),
                                    'paid' => __('admin.orders.paid'),
                                    'refunded' => __('admin.orders.refunded'),
                                ])
                                ->default('unpaid')
                                ->required()
                                ->label(__('admin.orders.payment_status')),
                            Forms\Components\Select::make('payment_method')
                                ->options([
                                    'bank_transfer' => __('admin.orders.bank_transfer'),
                                    'credit_card' => __('admin.orders.credit_card'),
                                    'cash' => __('admin.orders.cash'),
                                    'ideal' => __('admin.orders.ideal'),
                                ])
                                ->label(__('admin.orders.payment_method')),
                        ]),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('admin.orders.execution_scheduling'))
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->iconColor('info')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('assigned_to')
                                ->relationship('assignedTo', 'name')
                                ->label(__('admin.labels.assigned_to')),
                            Forms\Components\DatePicker::make('start_date')
                                ->label(__('admin.orders.start_date')),
                            Forms\Components\DatePicker::make('end_date')
                                ->label(__('admin.orders.end_date')),
                            Forms\Components\TimePicker::make('installation_time_start')
                                ->label(__('admin.orders.installation_time_start')),
                            Forms\Components\TimePicker::make('installation_time_end')
                                ->label(__('admin.orders.installation_time_end')),
                        ]),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Forms\Components\Section::make(__('admin.orders.notes'))
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->schema([
                        Forms\Components\Tabs::make('notes_translations')
                            ->tabs($notesTabs)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull()
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->badge()
                    ->label(__('admin.orders.order_number')),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => static::getStatusWorkflow()[$state]['label'] ?? $state)
                    ->color(fn (string $state): string => static::getStatusWorkflow()[$state]['color'] ?? 'gray'),
                Tables\Columns\TextColumn::make('total')
                    ->money('EUR')
                    ->label(__('admin.orders.total')),
                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger',
                        'partial' => 'warning',
                        'paid' => 'success',
                        'refunded' => 'danger',
                        default => 'gray',
                    })
                    ->label(__('admin.orders.payment_status')),
                Tables\Columns\TextColumn::make('language')
                    ->badge()
                    ->color('info')
                    ->label(__('admin.orders.language')),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label(__('admin.labels.assigned_to')),
                Tables\Columns\TextColumn::make('installation_date')
                    ->date()
                    ->sortable()
                    ->label(__('admin.orders.installation_date')),
                Tables\Columns\TextColumn::make('quote_expiry_date')
                    ->date()
                    ->sortable()
                    ->label(__('admin.orders.quote_expiry_date'))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label(__('admin.orders.created_at')),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(static::getStatusWorkflow())->mapWithKeys(fn ($v, $k) => [$k => $v['label']])->toArray())
                    ->label(__('admin.orders.status')),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'unpaid' => __('admin.orders.unpaid'),
                        'partial' => __('admin.orders.partial'),
                        'paid' => __('admin.orders.paid'),
                        'refunded' => __('admin.orders.refunded'),
                    ])
                    ->label(__('admin.orders.payment_status')),
                Tables\Filters\SelectFilter::make('language')
                    ->options([
                        'en' => admin_t('English'),
                        'ar' => 'العربية',
                        'nl' => admin_t('Nederlands'),
                        'de' => admin_t('Deutsch'),
                        'fr' => admin_t('Français'),
                        'tr' => admin_t('Türkçe'),
                    ])
                    ->label(__('admin.orders.language')),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('created_at', '<=', $data['until']))),
            ])
            ->actions([
                \App\Filament\Support\DocumentPrintAction::make(Tables\Actions\Action::class, 'order')->iconButton(),
                Tables\Actions\ViewAction::make()
                    ->url(fn (Order $record): string => static::getUrl('view', ['record' => $record])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OrderItemsRelationManager::class,
            InvoicesRelationManager::class,
            AppointmentsRelationManager::class,
            PurchaseOrdersRelationManager::class,
            WarrantyClaimsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::where('status', '!=', 'cancelled')->count();
        });
    }

    public static function canView(Model $record): bool
    {
        return true;
    }

    public static function canEdit(Model $record): bool
    {
        return true;
    }
}
