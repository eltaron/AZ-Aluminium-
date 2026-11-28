<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WarrantyClaimResource\Pages;
use App\Models\WarrantyClaim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WarrantyClaimResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Sales');
    }
    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return __('admin.resources.warranty_claims.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.warranty_claims.plural');
    }

    public static function getModel(): string
    {
        return WarrantyClaim::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-shield-check';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('defect_description.' . $locale)
                        ->label(admin_t('Defect Description') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\Textarea::make('resolution_notes.' . $locale)
                        ->label(admin_t('Resolution Notes') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Select::make('customer_id')->required()
                    ->relationship('customer', 'company_name')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('order_id')
                    ->relationship('order', 'order_number')
                    ->nullable(),
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                    ->nullable(),
                Forms\Components\TextInput::make('claim_number')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('product_name')
                    ->maxLength(255),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs)
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('defect_date'),
                Forms\Components\Select::make('status')->default('submitted')->required()
                    ->options([
                        'submitted' => admin_t('Submitted'),
                        'reviewing' => admin_t('Reviewing'),
                        'approved' => admin_t('Approved'),
                        'resolved' => admin_t('Resolved'),
                        'rejected' => admin_t('Rejected'),
                    ]),
                Forms\Components\DatePicker::make('resolved_date')
                    ->nullable(),
                Forms\Components\Select::make('reviewed_by')
                    ->relationship('reviewedBy', 'name')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('claim_number')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('product_name'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'submitted' => 'gray',
                        'reviewing' => 'info',
                        'approved' => 'success',
                        'resolved' => 'success',
'rejected' => 'danger',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('defect_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('resolved_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'submitted' => admin_t('Submitted'),
                        'reviewing' => admin_t('Reviewing'),
                        'approved' => admin_t('Approved'),
                        'resolved' => admin_t('Resolved'),
                        'rejected' => admin_t('Rejected'),
                    ]),
                Tables\Filters\Filter::make('defect_date')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('defect_date', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('defect_date', '<=', $data['until']))),
            ])
            ->actions([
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
            'index' => Pages\ListWarrantyClaims::route('/'),
            'create' => Pages\CreateWarrantyClaim::route('/create'),
            'edit' => Pages\EditWarrantyClaim::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            $count = static::getModel()::where('status', 'open')->count();
            return $count ?: null;
        });
    }
}
