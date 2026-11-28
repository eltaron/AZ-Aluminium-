<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Sales');
    }
    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string { return __('admin.resources.invoices.singular'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.invoices.plural'); }
    public static function getModel(): string { return Invoice::class; }
    public static function getNavigationIcon(): string { return 'heroicon-o-document-text'; }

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

        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('invoice_number')->required()->unique(ignoreRecord: true),
                Forms\Components\Select::make('order_id')->relationship('order', 'order_number')->searchable()->preload()->required(),
                Forms\Components\Select::make('customer_id')->relationship('customer', 'company_name')->searchable()->preload()->required(),
                Forms\Components\TextInput::make('subtotal')->numeric()->required()->prefix('€'),
                Forms\Components\Select::make('tax_rate')->options([10.5 => '10.5%', 19 => '19%', 21 => '21%'])->default(21)->required(),
                Forms\Components\TextInput::make('tax_amount')->numeric()->prefix('€')->helperText(admin_t('Leave empty to auto-calculate from subtotal and tax rate.')),
                Forms\Components\TextInput::make('discount')->numeric()->default(0)->prefix('€'),
                Forms\Components\TextInput::make('total')->numeric()->prefix('€')->helperText(admin_t('Leave empty to auto-calculate (subtotal − discount + tax).')),
                Forms\Components\TextInput::make('paid_amount')->numeric()->default(0)->prefix('€'),
                Forms\Components\Select::make('status')->options(Invoice::statusOptions())->default(Invoice::STATUS_PENDING)->required(),
                Forms\Components\Toggle::make('customer_can_view_details')
                    ->label(admin_t('Customer can view invoice details'))
                    ->helperText(admin_t('Disable for cash customers who should only see the invoice card without line details or amounts.'))
                    ->default(true),
                Forms\Components\DatePicker::make('issue_date')->required(),
                Forms\Components\DatePicker::make('due_date')->required(),
                Forms\Components\Tabs::make('translations')
                    ->tabs($notesTabs)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->searchable()->badge(),
                Tables\Columns\TextColumn::make('customer.company_name')->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('total')->money('EUR')->sortable(),
                Tables\Columns\TextColumn::make('tax_rate')->suffix('%'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => Invoice::statusLabel($state))
                    ->color(fn (?string $state) => Invoice::statusColor($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')->money('EUR'),
                Tables\Columns\TextColumn::make('issue_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_date')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(Invoice::statusOptions()),
                Tables\Filters\SelectFilter::make('tax_rate')->options([10.5 => '10.5%', 19 => '19%', 21 => '21%']),
            ])
            ->actions([\App\Filament\Support\DocumentPrintAction::make(Tables\Actions\Action::class, 'invoice')->iconButton(), Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\InvoiceResource\RelationManagers\ItemsRelationManager::class,
            \App\Filament\Resources\InvoiceResource\RelationManagers\PaymentsRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::where('status', 'overdue')->count() ?: null;
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
