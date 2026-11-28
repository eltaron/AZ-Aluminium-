<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MaintenanceReportResource\Pages;
use App\Models\MaintenanceReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Tabs;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MaintenanceReportResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Support');
    }
    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string { return 'Maintenance Report'; }
    public static function getPluralModelLabel(): string { return 'Maintenance Reports'; }
    public static function getModel(): string { return MaintenanceReport::class; }
    public static function getNavigationIcon(): string { return 'heroicon-o-clipboard-document-list'; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('ticket_id')->relationship('ticket', 'subject')->getOptionLabelFromRecordUsing(fn ($record) => $record->subject)->searchable()->nullable(),
                Forms\Components\Select::make('customer_id')->relationship('customer', 'company_name')->searchable()->preload()->required(),
                Forms\Components\Select::make('order_id')->relationship('order', 'order_number')->searchable()->nullable(),
                Forms\Components\Select::make('type')->options(['repair' => admin_t('Repair'), 'inspection' => admin_t('Inspection'), 'warranty' => admin_t('Warranty Claim')])->required(),
                Forms\Components\Select::make('status')->default('pending')->required()->options(['pending' => admin_t('Pending'), 'completed' => admin_t('Completed'), 'billed' => admin_t('Billed')]),
                Forms\Components\DatePicker::make('report_date')->required(),
                Tabs::make('translations')->tabs(function () {
                    $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
                    $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                    return array_map(fn ($locale) => Tabs\Tab::make($localeLabels[$locale])->schema([
                        Forms\Components\TextInput::make('title.' . $locale)->label(admin_t('Title') . ' (' . strtoupper($locale) . ')')->required($locale === 'en'),
                        Forms\Components\Textarea::make('description.' . $locale)->label(admin_t('Description') . ' (' . strtoupper($locale) . ')'),
                        Forms\Components\Textarea::make('findings.' . $locale)->label(admin_t('Findings') . ' (' . strtoupper($locale) . ')'),
                        Forms\Components\Textarea::make('actions_taken.' . $locale)->label(admin_t('Actions Taken') . ' (' . strtoupper($locale) . ')'),
                    ]), $locales);
                })->columnSpanFull(),
                Forms\Components\KeyValue::make('parts_used')->columnSpanFull(),
                Forms\Components\TextInput::make('costs')->numeric()->prefix('€')->default(0),
                Forms\Components\Select::make('created_by')->relationship('createdBy', 'name')->nullable(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->limit(30),
                Tables\Columns\TextColumn::make('customer.company_name')->label(admin_t('Customer')),
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'pending' => 'warning', 'completed' => 'success', 'billed' => 'info', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('report_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('costs')->money('EUR'),
                Tables\Columns\TextColumn::make('createdBy.name')->label(admin_t('Reported By')),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(['repair' => admin_t('Repair'), 'inspection' => admin_t('Inspection'), 'warranty' => admin_t('Warranty')]),
                Tables\Filters\SelectFilter::make('status')->options(['pending' => admin_t('Pending'), 'completed' => admin_t('Completed'), 'billed' => admin_t('Billed')]),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMaintenanceReports::route('/'),
            'create' => Pages\CreateMaintenanceReport::route('/create'),
            'edit' => Pages\EditMaintenanceReport::route('/{record}/edit'),
        ];
    }
}
