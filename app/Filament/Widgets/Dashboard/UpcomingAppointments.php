<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Support\EmailTemplates;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingAppointments extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 1];

    public function getTableHeading(): string
    {
        return admin_t('Upcoming appointments');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Appointment::query()->with(['customer', 'assignedTo'])
                ->where('scheduled_at', '>=', now()->startOfDay())
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->orderBy('scheduled_at'))
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (Appointment $record) => EmailTemplates::adminUrl(AppointmentResource::class, $record))
            ->columns([
                Tables\Columns\TextColumn::make('scheduled_at')->label(admin_t('When'))
                    ->formatStateUsing(fn ($state) => $state?->locale(app()->getLocale())->translatedFormat('D j M, H:i'))
                    ->description(fn (Appointment $record) => $record->scheduled_at?->isToday() ? admin_t('Today') : $record->scheduled_at?->locale(app()->getLocale())->diffForHumans())
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('customer.contact_name')->label(admin_t('Customer'))
                    ->description(fn (Appointment $record) => EmailTemplates::appointmentType($record->type)),
                Tables\Columns\TextColumn::make('assignedTo.name')->label(admin_t('Assigned to'))->placeholder('—')->color('gray'),
            ])
            ->emptyStateHeading(admin_t('No appointments planned'))
            ->emptyStateIcon('heroicon-o-calendar');
    }
}
