<?php

namespace App\Filament\Resources\CouponResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $inverseRelationship = 'coupon';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('order_number')
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('total')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'confirmed' => 'info',
                        'in_production' => 'warning',
                        'shipped' => 'info',
                        'installed' => 'success',
                        'completed' => 'success',
'cancelled' => 'danger',
                           default => 'gray',
                       }),
                   Tables\Columns\TextColumn::make('payment_status')
                       ->badge()
                       ->color(fn (string $state): string => match ($state) {
                           'unpaid' => 'danger',
                           'partial' => 'warning',
                           'paid' => 'success',
                           'refunded' => 'danger',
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
                    ->url(fn ($record) => route('filament.admin.resources.orders.edit', $record)),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
