<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class OrderItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->nullable(),
                Forms\Components\TextInput::make('product_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('sku')
                    ->maxLength(100),
                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->default(1),
                Forms\Components\TextInput::make('unit_price')
                    ->numeric()
                    ->prefix('€'),
                Forms\Components\TextInput::make('subtotal')
                    ->numeric()
                    ->prefix('€'),
                Forms\Components\KeyValue::make('options'),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => admin_t('Pending'),
                        'in_production' => admin_t('In Production'),
                        'completed' => admin_t('Completed'),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([
                Tables\Columns\TextColumn::make('product_name'),
                Tables\Columns\TextColumn::make('sku'),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->money('EUR'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->money('EUR'),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
