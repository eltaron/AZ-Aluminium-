<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MeasurementResource\Pages;
use App\Models\Measurement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MeasurementResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Projects');
    }
    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('admin.resources.measurements.singular');
    }
    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.measurements.plural');
    }
    public static function getModel(): string
    {
        return Measurement::class;
    }
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-document-text';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('customer_id')->relationship('customer', 'company_name')->searchable()->preload()->required(),
                Forms\Components\Select::make('appointment_id')->relationship('appointment', 'title')->searchable()->nullable(),
                Forms\Components\Select::make('quote_id')->relationship('quote', 'quote_number')->searchable()->nullable(),
                Forms\Components\Select::make('measured_by')->relationship('measuredBy', 'name')->searchable()->preload()->nullable(),
                Forms\Components\Select::make('measurement_type')->default('onsite')->required()->options(['onsite' => admin_t('On-site'), 'offsite' => admin_t('Off-site')]),
                Forms\Components\KeyValue::make('data')->columnSpanFull(),
                Forms\Components\Tabs::make('translations')
                    ->tabs(function () {
                        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                        return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                            ->schema([
                                Forms\Components\Textarea::make('notes.' . $locale)
                                    ->label(admin_t('Notes') . ' (' . strtoupper($locale) . ')'),
                            ]), array_keys($localeLabels), $localeLabels);
                    })
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')->options(['pending' => admin_t('Pending'), 'completed' => admin_t('Completed'), 'approved' => admin_t('Approved')]),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer.company_name')->label(__('admin.labels.customer'))->searchable(),
                Tables\Columns\TextColumn::make('measurement_type')->badge(),
                Tables\Columns\TextColumn::make('measuredBy.name')->label(__('admin.labels.assigned_to')),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn($state) => match ($state) {
                    'pending' => 'warning',
                    'completed' => 'info',
'approved' => 'success',
                       default => 'gray',
                   }),
                Tables\Columns\TextColumn::make('created_at')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(['pending' => admin_t('Pending'), 'completed' => admin_t('Completed'), 'approved' => admin_t('Approved')]),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMeasurements::route('/'),
            'create' => Pages\CreateMeasurement::route('/create'),
            'edit' => Pages\EditMeasurement::route('/{record}/edit'),
        ];
    }
}
