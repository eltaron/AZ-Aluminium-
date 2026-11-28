<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TechnicianResource\Pages;
use App\Filament\Resources\TechnicianResource\RelationManagers;
use App\Models\User;
use App\Support\PortalAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Technicians: users with the technician role (they log in to the technician portal). */
class TechnicianResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'technicians';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): ?string
    {
        return admin_t('Suppliers & technicians');
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-wrench-screwdriver';
    }

    public static function getModelLabel(): string
    {
        return admin_t('Technician');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Technicians');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('roles', fn (Builder $q) => $q->where('name', 'technician'));
    }

    /** Skills a technician can have (key => English label, translated with admin_t). */
    public static function skillOptions(): array
    {
        return collect([
            'installation' => 'Installation',
            'measurement' => 'Measuring',
            'maintenance' => 'Maintenance',
            'repair' => 'Repairs',
            'glass' => 'Glass work',
            'electrical' => 'Electrical (lighting, heating)',
            'sliding_walls' => 'Sliding walls',
            'awnings' => 'Awnings & screens',
            'delivery' => 'Delivery',
        ])->map(fn ($label) => admin_t($label))->all();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(admin_t('Technician'))
                ->icon('heroicon-o-user')
                ->schema([
                    Forms\Components\TextInput::make('name')->label(admin_t('Name'))->required()->maxLength(255),
                    Forms\Components\TextInput::make('email')->label(admin_t('Email'))->email()->required()->maxLength(255)
                        ->unique(User::class, 'email', ignoreRecord: true)
                        ->helperText(admin_t('Also the login of the technician portal.')),
                    Forms\Components\TextInput::make('phone')->label(admin_t('Phone'))->tel()->maxLength(50),
                    Forms\Components\Select::make('locale')->label(admin_t('Language'))
                        ->options(['nl' => 'Nederlands', 'en' => 'English', 'de' => 'Deutsch', 'fr' => 'Français', 'tr' => 'Türkçe', 'ar' => 'العربية'])
                        ->default('nl'),
                    Forms\Components\CheckboxList::make('skills')
                        ->label(admin_t('Skills'))
                        ->options(fn () => static::skillOptions())
                        ->columns(['default' => 2, 'md' => 3])
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')->label(admin_t('Active'))->default(true)
                        ->helperText(admin_t('Inactive technicians cannot log in and are not offered for new jobs.')),
                ])->columns(2),
            Forms\Components\Section::make(admin_t('Work details'))
                ->icon('heroicon-o-briefcase')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('employee_id')->label(admin_t('Employee number'))->maxLength(50),
                    Forms\Components\TextInput::make('department')->label(admin_t('Team'))->maxLength(100),
                    Forms\Components\TextInput::make('vehicle_plate')->label(admin_t('Vehicle plate'))->maxLength(30),
                    Forms\Components\TextInput::make('hourly_rate')->label(admin_t('Hourly rate'))->numeric()->minValue(0)->prefix('€'),
                    Forms\Components\Textarea::make('staff_notes')->label(admin_t('Notes'))->rows(3)->columnSpanFull(),
                ])->columns(2),
            Forms\Components\Section::make(admin_t('Login'))
                ->icon('heroicon-o-key')
                ->schema([
                    Forms\Components\TextInput::make('password')
                        ->label(fn (string $operation) => $operation === 'create' ? admin_t('Password') : admin_t('New password'))
                        ->password()->revealable()
                        ->minLength(8)->maxLength(255)
                        ->dehydrated(fn ($state) => filled($state))
                        ->helperText(fn (string $operation) => $operation === 'create'
                            ? admin_t('Leave empty to e-mail the technician a link to set a password.')
                            : admin_t('Leave empty to keep the current password.')),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $open = fn ($q) => $q->whereNotIn('status', ['completed', 'cancelled']);

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount([
                'assignedAppointments as open_appointments_count' => fn ($q) => $open($q)->where('scheduled_at', '>=', now()->startOfDay()),
                'assignedProjects as open_projects_count' => $open,
            ]))
            ->columns([
                Tables\Columns\TextColumn::make('name')->label(admin_t('Name'))->searchable()->sortable()->weight('bold')
                    ->description(fn (User $record) => $record->department),
                Tables\Columns\TextColumn::make('skills')->label(admin_t('Skills'))->badge()
                    ->formatStateUsing(fn ($state) => static::skillOptions()[$state] ?? $state)
                    ->limitList(3)->expandableLimitedList(),
                Tables\Columns\TextColumn::make('email')->label(admin_t('Email'))->searchable()->copyable()
                    ->description(fn (User $record) => $record->phone),
                Tables\Columns\TextColumn::make('open_appointments_count')->label(admin_t('Upcoming appointments'))->alignCenter()->badge()->color('info'),
                Tables\Columns\TextColumn::make('open_projects_count')->label(admin_t('Open projects'))->alignCenter()->badge()->color('warning'),
                Tables\Columns\TextColumn::make('hourly_rate')->label(admin_t('Hourly rate'))->money('EUR')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ToggleColumn::make('is_active')->label(admin_t('Active')),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label(admin_t('Active')),
                Tables\Filters\SelectFilter::make('skills')->label(admin_t('Skills'))
                    ->options(fn () => static::skillOptions())
                    ->query(fn ($query, array $data) => filled($data['value']) ? $query->whereJsonContains('skills', $data['value']) : $query),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ActionGroup::make([
                    static::loginLinkAction(Tables\Actions\Action::class),
                    Tables\Actions\Action::make('removeRole')
                        ->label(admin_t('Remove from technicians'))
                        ->icon('heroicon-o-user-minus')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalDescription(admin_t('The user keeps the account and history, but is no longer a technician.'))
                        ->action(fn (User $record) => $record->removeRole('technician')),
                ]),
            ])
            ->emptyStateHeading(admin_t('No technicians yet'))
            ->emptyStateIcon('heroicon-o-wrench-screwdriver');
    }

    public static function loginLinkAction(string $class)
    {
        return $class::make('loginLink')
            ->label(admin_t('Send login link'))
            ->icon('heroicon-o-envelope')
            ->color('gray')
            ->requiresConfirmation()
            ->modalDescription(fn (User $record) => admin_t('A link to set a password is e-mailed to') . ' ' . $record->email)
            ->action(function (User $record) {
                $sent = PortalAccount::sendPasswordLink($record);
                Notification::make()
                    ->title($sent ? admin_t('Portal login link sent') : admin_t('The e-mail could not be sent.'))
                    ->body($record->email)
                    ->{$sent ? 'success' : 'danger'}()
                    ->send();
            });
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AppointmentsRelationManager::class,
            RelationManagers\ProjectsRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->where('is_active', true)->count() ?: null;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTechnicians::route('/'),
            'create' => Pages\CreateTechnician::route('/create'),
            'edit' => Pages\EditTechnician::route('/{record}/edit'),
        ];
    }
}
