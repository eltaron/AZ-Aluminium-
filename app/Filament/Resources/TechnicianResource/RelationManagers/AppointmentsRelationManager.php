<?php

namespace App\Filament\Resources\TechnicianResource\RelationManagers;

use App\Filament\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Support\EmailTemplates;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignedAppointments';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Appointments');
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('scheduled_at', 'desc')
            ->recordUrl(fn (Appointment $record) => EmailTemplates::adminUrl(AppointmentResource::class, $record))
            ->columns([
                Tables\Columns\TextColumn::make('scheduled_at')->label(admin_t('When'))->sortable()
                    ->formatStateUsing(fn ($state) => $state?->locale(app()->getLocale())->translatedFormat('D j M Y, H:i')),
                Tables\Columns\TextColumn::make('customer.contact_name')->label(admin_t('Customer'))
                    ->description(fn (Appointment $record) => $record->location),
                Tables\Columns\TextColumn::make('type')->label(admin_t('Type'))
                    ->formatStateUsing(fn ($state) => EmailTemplates::appointmentType($state)),
                Tables\Columns\TextColumn::make('status')->label(admin_t('Status'))->badge()
                    ->formatStateUsing(fn ($state) => admin_t(ucfirst(str_replace('_', ' ', (string) $state))))
                    ->color(fn ($state) => match ($state) { 'completed' => 'success', 'cancelled' => 'danger', 'in_progress' => 'warning', default => 'info' }),
            ])
            ->emptyStateHeading(admin_t('No appointments planned'));
    }
}
