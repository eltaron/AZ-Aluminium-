<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $inverseRelationship = 'customer';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge(),
                Tables\Columns\TextColumn::make('scheduled_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'requested' => 'warning',
                        'scheduled' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
'no_show' => 'warning',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label(admin_t('Assigned To')),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->form([
                        Forms\Components\TextInput::make('title')
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'consultation' => admin_t('Consultation'),
                                'measurement' => admin_t('Measurement'),
                                'installation' => admin_t('Installation'),
                                'maintenance' => admin_t('Maintenance'),
                                'other' => admin_t('Other'),
                            ]),
                        Forms\Components\DateTimePicker::make('scheduled_at')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'requested' => admin_t('Requested'),
                                'scheduled' => admin_t('Scheduled'),
                                'completed' => admin_t('Completed'),
                                'cancelled' => admin_t('Cancelled'),
                                'no_show' => admin_t('No Show'),
                            ]),
                        Forms\Components\Select::make('assigned_to')
                            ->relationship('assignedTo', 'name'),
                        Forms\Components\Textarea::make('notes'),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
