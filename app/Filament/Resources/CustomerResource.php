<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers\AppointmentsRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\ContactMessagesRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\OrdersRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\ProjectsRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\QuotesRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\WarrantyClaimsRelationManager;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Customers');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('admin.resources.customers.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.customers.plural');
    }

    public static function getModel(): string
    {
        return Customer::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-building-office-2';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(admin_t('Contact details'))
                    ->description(admin_t('Who is the customer and how do we reach them?'))
                    ->icon('heroicon-o-user-circle')
                    ->compact()
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 3])
                    ->schema(static::contactFields()),

                Forms\Components\Section::make(admin_t('Address'))
                    ->icon('heroicon-o-map-pin')
                    ->compact()
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 4])
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->label(admin_t('Street and number'))
                            ->maxLength(65535)
                            ->columnSpan(['sm' => 2]),
                        Forms\Components\TextInput::make('postal_code')
                            ->label(admin_t('Postal code'))
                            ->placeholder(admin_t('1234 AB'))
                            ->maxLength(20),
                        Forms\Components\TextInput::make('city')
                            ->label(admin_t('City'))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('country')
                            ->label(admin_t('Country'))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('vat_number')
                            ->label(admin_t('VAT number'))
                            ->prefixIcon('heroicon-m-receipt-percent')
                            ->maxLength(50),
                    ]),

                Forms\Components\Section::make(admin_t('Sales & follow-up'))
                    ->icon('heroicon-o-presentation-chart-line')
                    ->compact()
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 4])
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label(admin_t('Status'))
                            ->options([
                                'active' => admin_t('Active'),
                                'inactive' => admin_t('Inactive'),
                                'lead' => admin_t('Lead'),
                            ])
                            ->default('active')
                            ->required()
                            ->selectablePlaceholder(false)
                            ->native(false),
                        Forms\Components\Select::make('lifecycle_stage')
                            ->label(admin_t('Lifecycle stage'))
                            ->options(fn () => collect(config('customer_lifecycle.stages'))->mapWithKeys(
                                fn ($stage, $key) => [$key => \App\Support\CustomerLifecycle::stageLabelFor($key)]
                            )->toArray())
                            ->default('lead')
                            ->required()
                            ->selectablePlaceholder(false)
                            ->native(false),
                        Forms\Components\Select::make('priority')
                            ->label(admin_t('Priority'))
                            ->options(fn () => collect(config('customer_lifecycle.priorities'))->mapWithKeys(
                                fn ($priority, $key) => [$key => \App\Support\CustomerLifecycle::priorityLabelFor($key)]
                            )->toArray())
                            ->default('medium')
                            ->native(false),
                        Forms\Components\Select::make('assigned_to')
                            ->label(admin_t('Assigned to'))
                            ->relationship('assignedTo', 'name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),

                Forms\Components\Section::make(admin_t('Internal notes'))
                    ->icon('heroicon-o-pencil-square')
                    ->compact()
                    ->collapsible()
                    ->collapsed(fn (?Customer $record) => blank($record?->getTranslations('notes')))
                    ->schema([
                        Forms\Components\Tabs::make('translations')
                            ->tabs(function () {
                                $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                                return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                                    ->schema([
                                        Forms\Components\Textarea::make('notes.' . $locale)
                                            ->hiddenLabel()
                                            ->rows(3)
                                            ->maxLength(65535),
                                    ]), array_keys($localeLabels), $localeLabels);
                            }),
                    ]),
            ]);
    }

    /** Core contact fields, shared with the "New customer" form on the CRM board. */
    public static function contactFields(): array
    {
        return [
            Forms\Components\TextInput::make('contact_name')
                ->label(admin_t('Name'))
                ->prefixIcon('heroicon-m-user')
                ->required()
                ->autofocus()
                ->maxLength(255),
            Forms\Components\TextInput::make('company_name')
                ->label(admin_t('Company name'))
                ->prefixIcon('heroicon-m-building-office')
                ->maxLength(255),
            Forms\Components\TextInput::make('email')
                ->label(admin_t('Email'))
                ->prefixIcon('heroicon-m-envelope')
                ->email()
                ->placeholder(admin_t('naam@voorbeeld.nl'))
                ->required()
                ->unique('customers', 'email', ignoreRecord: true)
                ->maxLength(255),
            Forms\Components\TextInput::make('mobile')
                ->label(admin_t('Mobile'))
                ->prefixIcon('heroicon-m-device-phone-mobile')
                ->tel()
                ->placeholder('+31 6 12345678')
                ->maxLength(50),
            Forms\Components\Select::make('language')
                ->label(admin_t('Language'))
                ->prefixIcon('heroicon-m-language')
                ->options([
                    'nl' => admin_t('Nederlands'),
                    'en' => admin_t('English'),
                    'de' => admin_t('Deutsch'),
                    'fr' => admin_t('Français'),
                    'tr' => admin_t('Türkçe'),
                    'ar' => 'العربية',
                ])
                ->default('nl')
                ->required()
                ->selectablePlaceholder(false)
                ->native(false),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        'lead' => 'warning',
                        default => 'gray',
                    })
                    ->description(fn (Customer $record) => $record->isArchived() ? '📦 ' . admin_t('Archived') : null),
                Tables\Columns\TextColumn::make('quotes_count')
                    ->counts('quotes')
                    ->label(__('admin.labels.quotes')),
                Tables\Columns\TextColumn::make('orders_count')
                    ->counts('orders')
                    ->label(__('admin.labels.orders')),
                Tables\Columns\TextColumn::make('lifecycle_stage')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => \App\Support\CustomerLifecycle::stageLabelFor($state))
                    ->color(fn (string $state): string => match ($state) {
                        'lead' => 'gray',
                        'contacted' => 'info',
                        'qualified' => 'info',
                        'quoted' => 'warning',
                        'negotiating' => 'warning',
                        'won' => 'success',
                        'lost' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('priority')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => \App\Support\CustomerLifecycle::priorityLabelFor($state))
                    ->color(fn (string $state): string => match ($state) {
                        'high' => 'primary',
                        'medium' => 'warning',
                        'low' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label(__('admin.labels.assigned_to'))
                    ->default('—'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => admin_t('Active'),
                        'inactive' => admin_t('Inactive'),
                        'lead' => admin_t('Lead'),
                    ]),
                Tables\Filters\SelectFilter::make('city')
                    ->options(fn () => Customer::whereNotNull('city')->distinct()->pluck('city', 'city')->toArray()),
                Tables\Filters\TernaryFilter::make('archived')
                    ->label(admin_t('Archived'))
                    ->placeholder(admin_t('All customers'))
                    ->trueLabel(admin_t('Archived only'))
                    ->falseLabel(admin_t('Active (not archived)'))
                    ->attribute('archived_at')
                    ->nullable()
                    ->default(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton(),
                static::archiveAction(Tables\Actions\Action::class)->iconButton(),
                static::unarchiveAction(Tables\Actions\Action::class)->iconButton(),
                Tables\Actions\DeleteAction::make()
                    ->iconButton()
                    ->visible(fn (Customer $record) => ! $record->hasTransactions())
                    ->before(function (Customer $record, $action) {
                        if ($record->hasTransactions(fresh: true)) {
                            \Filament\Notifications\Notification::make()->title((new \App\Exceptions\CustomerHasTransactionsException($record))->getMessage())->danger()->send();
                            $action->cancel();
                        }
                    }),
            ]);
    }

    /**
     * Customers with transactions cannot be deleted; archiving hides them from the
     * CRM board and the default list while keeping all their records.
     *
     * @param  class-string<\Filament\Actions\Action|\Filament\Tables\Actions\Action>  $actionClass
     */
    public static function archiveAction(string $actionClass): mixed
    {
        return $actionClass::make('archive')
            ->label(admin_t('Archive'))
            ->icon('heroicon-o-archive-box-arrow-down')
            ->color('warning')
            ->requiresConfirmation()
            ->modalDescription(admin_t('The customer is hidden from the CRM board and the customer list. All quotes, orders and other records are kept.'))
            ->visible(fn (Customer $record) => ! $record->isArchived())
            ->action(function (Customer $record) {
                $record->archive();
                \Filament\Notifications\Notification::make()->title(admin_t('Customer archived'))->success()->send();
            });
    }

    public static function unarchiveAction(string $actionClass): mixed
    {
        return $actionClass::make('unarchive')
            ->label(admin_t('Unarchive'))
            ->icon('heroicon-o-archive-box-x-mark')
            ->color('success')
            ->visible(fn (Customer $record) => $record->isArchived())
            ->action(function (Customer $record) {
                $record->unarchive();
                \Filament\Notifications\Notification::make()->title(admin_t('Customer restored from archive'))->success()->send();
            });
    }

    public static function getRelations(): array
    {
        return [
            OrdersRelationManager::class,
            QuotesRelationManager::class,
            ProjectsRelationManager::class,
            AppointmentsRelationManager::class,
            WarrantyClaimsRelationManager::class,
            ContactMessagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'board' => Pages\CustomerBoard::route('/board'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::notArchived()->count();
        });
    }
}
