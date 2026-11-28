<?php

namespace App\Filament\Resources\QuoteResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class SupplierQuotesRelationManager extends RelationManager
{
    protected static string $relationship = 'supplierQuotes';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('supplier_id')->relationship('supplier', 'company_name')->required(),
            Forms\Components\TextInput::make('amount')->required()->numeric()->prefix('€'),
            Forms\Components\DatePicker::make('valid_until'),
            Forms\Components\Select::make('status')->options(['draft' => admin_t('Draft'), 'sent' => admin_t('Sent'), 'accepted' => admin_t('Accepted'), 'rejected' => admin_t('Rejected')])->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('supplier.company_name')->label(admin_t('Supplier')),
                Tables\Columns\TextColumn::make('amount')->money('EUR'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
