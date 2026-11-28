<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use App\Models\Invoice;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class InvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'invoices';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('invoice_number')->required()->maxLength(50),
            Forms\Components\Select::make('status')->options(Invoice::statusOptions())->default(Invoice::STATUS_PENDING)->required(),
            Forms\Components\TextInput::make('total')->required()->numeric()->prefix('€'),
            Forms\Components\DatePicker::make('issue_date'),
            Forms\Components\DatePicker::make('due_date'),
            Forms\Components\Hidden::make('customer_id')
                ->default(fn () => $this->ownerRecord->customer_id),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('invoice_number')
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->searchable(),
                Tables\Columns\TextColumn::make('total')->money('EUR'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => Invoice::statusLabel($state))
                    ->color(fn (?string $state) => Invoice::statusColor($state)),
                Tables\Columns\TextColumn::make('due_date')->date(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
