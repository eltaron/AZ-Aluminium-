<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class WarrantyClaimsRelationManager extends RelationManager
{
    protected static string $relationship = 'warrantyClaims';

    protected static ?string $inverseRelationship = 'order';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('claim_number')
            ->columns([
                Tables\Columns\TextColumn::make('claim_number')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('product.name')
                    ->label(admin_t('Product')),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'info',
                        'in_progress' => 'primary',
'completed' => 'success',
                           'rejected' => 'danger',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->sortable(),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->url(fn ($record) => route('filament.admin.resources.warranty-claims.edit', $record)),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
