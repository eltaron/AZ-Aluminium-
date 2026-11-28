<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'purchaseOrders';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('supplier_id')->relationship('supplier', 'company_name')->required(),
            Forms\Components\TextInput::make('po_number')->required()->maxLength(50),
            Forms\Components\TextInput::make('total')->required()->numeric()->prefix('€'),
            Forms\Components\Select::make('status')->options(['draft' => admin_t('Draft'), 'sent' => admin_t('Sent'), 'confirmed' => admin_t('Confirmed'), 'received' => admin_t('Received'), 'cancelled' => admin_t('Cancelled')])->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('po_number')
            ->columns([
                Tables\Columns\TextColumn::make('po_number')->searchable(),
                Tables\Columns\TextColumn::make('supplier.company_name')->label(admin_t('Supplier')),
                Tables\Columns\TextColumn::make('total')->money('EUR'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
