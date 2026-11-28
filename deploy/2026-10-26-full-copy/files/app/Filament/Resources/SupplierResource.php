<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierResource\Pages;
use App\Models\Supplier;
use App\Support\PortalAccount;
use Filament\Forms;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SupplierResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Suppliers & technicians');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string { return __('admin.resources.suppliers.singular'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.suppliers.plural'); }
    public static function getModel(): string { return Supplier::class; }
    public static function getNavigationIcon(): string { return 'heroicon-o-truck'; }

    /** What a supplier can deliver (key => English label, translated with admin_t). */
    public static function supplyOptions(): array
    {
        return collect([
            'aluminium' => 'Aluminium profiles',
            'glass' => 'Glass',
            'polycarbonate' => 'Polycarbonate',
            'sliding_walls' => 'Sliding walls',
            'awnings' => 'Awnings & screens',
            'lighting' => 'Lighting & heating',
            'accessories' => 'Accessories & fittings',
            'installation' => 'Installation',
            'transport' => 'Transport',
            'other' => 'Other',
        ])->map(fn ($label) => admin_t($label))->all();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(admin_t('Company'))
                ->icon('heroicon-o-building-office-2')
                ->schema([
                    Forms\Components\TextInput::make('company_name')->label(admin_t('Company name'))->required()->maxLength(255),
                    Forms\Components\TextInput::make('contact_name')->label(admin_t('Contact person'))->maxLength(255),
                    Forms\Components\TextInput::make('email')->label(admin_t('Email'))->email()->maxLength(255)
                        ->helperText(admin_t('Also the login of the vendor portal.')),
                    Forms\Components\TextInput::make('phone')->label(admin_t('Phone'))->tel()->maxLength(50),
                    Forms\Components\TextInput::make('mobile')->label(admin_t('Mobile'))->tel()->maxLength(50),
                    Forms\Components\TextInput::make('website')->label(admin_t('Website'))->url()->maxLength(255),
                    Forms\Components\CheckboxList::make('supplies')
                        ->label(admin_t('Supplies'))
                        ->options(fn () => static::supplyOptions())
                        ->columns(['default' => 2, 'md' => 3, 'lg' => 5])
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')->label(admin_t('Active'))->default(true),
                ])->columns(2),
            Forms\Components\Section::make(admin_t('Address & invoicing'))
                ->icon('heroicon-o-map-pin')
                ->collapsible()
                ->schema([
                    Forms\Components\Textarea::make('address')->label(admin_t('Address'))->rows(2)->columnSpanFull(),
                    Forms\Components\TextInput::make('postal_code')->label(admin_t('Postal code'))->maxLength(20),
                    Forms\Components\TextInput::make('city')->label(admin_t('City'))->maxLength(255),
                    Forms\Components\TextInput::make('country')->label(admin_t('Country'))->maxLength(255),
                    Forms\Components\TextInput::make('vat_number')->label(admin_t('VAT number'))->maxLength(50),
                    Forms\Components\Select::make('currency')->label(admin_t('Currency'))->options(['EUR' => 'EUR', 'USD' => 'USD', 'GBP' => 'GBP'])->default('EUR'),
                ])->columns(2),
            Forms\Components\Section::make(admin_t('Payment terms & notes'))
                ->icon('heroicon-o-document-text')
                ->collapsible()
                ->schema([
                    Tabs::make('translations')->tabs(function () {
                        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
                        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                        return array_map(fn ($locale) => Tabs\Tab::make($localeLabels[$locale])->schema([
                            Forms\Components\TextInput::make('payment_terms.' . $locale)->label(admin_t('Payment Terms') . ' (' . strtoupper($locale) . ')'),
                            Forms\Components\Textarea::make('notes.' . $locale)->label(admin_t('Notes') . ' (' . strtoupper($locale) . ')'),
                        ]), $locales);
                    })->columnSpanFull(),
                ]),
            Forms\Components\Section::make(admin_t('Vendor portal'))
                ->icon('heroicon-o-key')
                ->visibleOn('create')
                ->schema([
                    Forms\Components\Toggle::make('create_portal_account')
                        ->label(admin_t('Create a vendor portal login'))
                        ->helperText(admin_t('The supplier receives an e-mail to set a password and can then answer quote requests and purchase orders online.'))
                        ->default(false)
                        ->dehydrated(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')->label(admin_t('Company name'))->searchable()->sortable()->weight('bold')
                    ->description(fn (Supplier $record) => $record->contact_name),
                Tables\Columns\TextColumn::make('supplies')->label(admin_t('Supplies'))->badge()
                    ->formatStateUsing(fn ($state) => static::supplyOptions()[$state] ?? $state)
                    ->limitList(3)->expandableLimitedList(),
                Tables\Columns\TextColumn::make('email')->label(admin_t('Email'))->searchable()->copyable()
                    ->description(fn (Supplier $record) => $record->phone ?: $record->mobile),
                Tables\Columns\TextColumn::make('city')->label(admin_t('City'))->toggleable(),
                Tables\Columns\TextColumn::make('supplier_quotes_count')->label(admin_t('Quote requests'))->counts('supplierQuotes')->alignCenter()->toggleable(),
                Tables\Columns\TextColumn::make('purchase_orders_count')->label(admin_t('Purchase orders'))->counts('purchaseOrders')->alignCenter()->toggleable(),
                Tables\Columns\IconColumn::make('portal')->label(admin_t('Portal login'))
                    ->state(fn (Supplier $record) => (bool) PortalAccount::find($record->email))
                    ->boolean()->alignCenter(),
                Tables\Columns\IconColumn::make('is_active')->label(admin_t('Active'))->boolean()->alignCenter(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label(admin_t('Active')),
                Tables\Filters\SelectFilter::make('supplies')->label(admin_t('Supplies'))
                    ->options(fn () => static::supplyOptions())
                    ->query(fn ($query, array $data) => filled($data['value']) ? $query->whereJsonContains('supplies', $data['value']) : $query),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ActionGroup::make([
                    static::portalAccountAction(Tables\Actions\Action::class),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->emptyStateHeading(admin_t('No suppliers yet'))
            ->emptyStateIcon('heroicon-o-truck');
    }

    /** "Create / resend portal login" for a supplier (used in the table and on the edit page). */
    public static function portalAccountAction(string $class)
    {
        return $class::make('portalAccount')
            ->label(fn (Supplier $record) => PortalAccount::find($record->email) ? admin_t('Resend portal login') : admin_t('Create portal login'))
            ->icon('heroicon-o-key')
            ->color('gray')
            ->disabled(fn (Supplier $record) => blank($record->email))
            ->requiresConfirmation()
            ->modalDescription(fn (Supplier $record) => admin_t('A link to set a password is e-mailed to') . ' ' . ($record->email ?: '—'))
            ->action(fn (Supplier $record) => static::grantPortal($record));
    }

    public static function grantPortal(Supplier $record): void
    {
        if (blank($record->email)) {
            return;
        }
        [$user, $created] = PortalAccount::ensure($record->email, $record->contact_name ?: $record->company_name, 'vendor', $record->phone);
        $sent = $created || PortalAccount::sendPasswordLink($user);

        Notification::make()
            ->title($created ? admin_t('Portal login created') : admin_t('Portal login link sent'))
            ->body($sent ? $record->email : admin_t('The e-mail could not be sent.'))
            ->success()
            ->send();
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\SupplierResource\RelationManagers\SupplierQuotesRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}
