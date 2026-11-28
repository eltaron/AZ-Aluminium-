<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AppointmentResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Projects');
    }
    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.resources.appointments.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.appointments.plural');
    }

    public static function getModel(): string
    {
        return Appointment::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-calendar';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('customer_id')->required()
                    ->relationship('customer', 'company_name')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('order_id')
                    ->relationship('order', 'order_number')
                    ->nullable(),
                Forms\Components\Select::make('type')->default('survey')->required()
                    ->options([
                        'survey' => admin_t('Survey'),
                        'installation' => admin_t('Installation'),
                        'inspection' => admin_t('Inspection'),
                        'maintenance' => admin_t('Maintenance'),
                    ]),
                Forms\Components\Select::make('status')->default('scheduled')->required()
                    ->options([
                        'requested' => admin_t('Requested'),
                        'scheduled' => admin_t('Scheduled'),
                        'in_progress' => admin_t('In Progress'),
                        'completed' => admin_t('Completed'),
                        'cancelled' => admin_t('Cancelled'),
                    ]),
                Forms\Components\DateTimePicker::make('scheduled_at')->required(),
                Forms\Components\DateTimePicker::make('completed_at')
                    ->nullable(),
                Forms\Components\TextInput::make('location')
                    ->maxLength(255)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        // map view reacts via Alpine $wire.$watch
                    }),
                Forms\Components\Textarea::make('customer_message')
                    ->label(admin_t('Customer Email Message'))
                    ->helperText(admin_t('This message is emailed to the customer when the appointment is created and documented on their page.'))
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\Section::make(admin_t('Location Map'))
                    ->compact()
                    ->schema([
                        Forms\Components\ViewField::make('location_map')
                            ->view('filament.components.appointments-map')
                            ->viewData(function ($record) {
                                $appointments = Appointment::with(['customer:id,contact_name', 'assignedTo:id,name'])
                                    ->whereNotNull('location')
                                    ->where('id', '!=', $record?->id ?? 0)
                                    ->get()
                                    ->toArray();
                                return [
                                    'appointments' => $appointments,
                                    'initialLocation' => $record?->location ?? '',
                                    'latitude' => $record?->latitude,
                                    'longitude' => $record?->longitude,
                                ];
                            }),
                        Forms\Components\Hidden::make('latitude'),
                        Forms\Components\Hidden::make('longitude'),
                    ])
                    ->columnSpanFull(),
                Forms\Components\Tabs::make('translations')
                    ->tabs(function () {
                        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                        return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                            ->schema([
                                Forms\Components\Textarea::make('notes.' . $locale)
                                    ->label(admin_t('Notes') . ' (' . strtoupper($locale) . ')'),
                                Forms\Components\Textarea::make('internal_notes.' . $locale)
                                    ->label(admin_t('Internal Notes') . ' (' . strtoupper($locale) . ')'),
                            ]), array_keys($localeLabels), $localeLabels);
                    })
                    ->columnSpanFull(),
                Forms\Components\Select::make('assigned_to')
                    ->relationship('assignedTo', 'name'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('scheduled_at', 'asc')
            ->poll('30s')
            ->searchable()
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(__('admin.labels.customer'))
                    ->searchable()
                    ->description(fn ($record) => $record->customer?->contact_name)
                    ->icon('heroicon-o-user')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'survey' => 'info',
                        'installation' => 'warning',
                        'inspection' => 'primary',
                        'maintenance' => 'gray',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'survey' => 'heroicon-o-clipboard-document-check',
                        'installation' => 'heroicon-o-wrench-screwdriver',
                        'inspection' => 'heroicon-o-magnifying-glass',
                        'maintenance' => 'heroicon-o-wrench',
                        default => 'heroicon-o-question-mark-circle',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'requested' => 'warning',
                        'pending' => 'gray',
                        'scheduled' => 'info',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'requested' => 'heroicon-o-arrow-path',
                        'scheduled' => 'heroicon-o-clock',
                        'in_progress' => 'heroicon-o-play',
                        'completed' => 'heroicon-o-check',
                        'cancelled' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-question-mark-circle',
                    }),
                Tables\Columns\TextColumn::make('scheduled_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->description(fn ($record) => $record->scheduled_at ? $record->scheduled_at->diffForHumans() : null)
                    ->searchable(),
                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->limit(30)
                    ->copyable()
                    ->copyMessage('Location copied')
                    ->url(fn ($record) => 'https://www.google.com/maps/search/' . urlencode($record->location ?? ''), true)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-map-pin'),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label(__('admin.labels.assigned_to'))
                    ->icon('heroicon-o-user-circle')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'requested' => admin_t('Requested'),
                        'scheduled' => admin_t('Scheduled'),
                        'in_progress' => admin_t('In Progress'),
                        'completed' => admin_t('Completed'),
                        'cancelled' => admin_t('Cancelled'),
                    ])
                    ->native(false),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'survey' => admin_t('Survey'),
                        'installation' => admin_t('Installation'),
                        'inspection' => admin_t('Inspection'),
                        'maintenance' => admin_t('Maintenance'),
                    ])
                    ->native(false),
                Tables\Filters\Filter::make('scheduled_at')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('scheduled_at', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('scheduled_at', '<=', $data['until']))),
                Tables\Filters\SelectFilter::make('assigned_to')
                    ->relationship('assignedTo', 'name')
                    ->native(false),
            ])
            ->filtersFormColumns(2)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->color('primary'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            $count = static::getModel()::where('scheduled_at', '>=', now())->count();
            return $count ?: null;
        });
    }
}
