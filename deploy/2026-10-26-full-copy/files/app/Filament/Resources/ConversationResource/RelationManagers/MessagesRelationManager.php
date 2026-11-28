<?php

namespace App\Filament\Resources\ConversationResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('body')->required(),
            Forms\Components\Select::make('direction')->options(['inbound' => admin_t('Inbound'), 'outbound' => admin_t('Outbound')])->required(),
            Forms\Components\Select::make('created_by')->relationship('createdBy', 'name')->nullable(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('body')
            ->columns([
                Tables\Columns\TextColumn::make('body')->limit(60),
                Tables\Columns\TextColumn::make('direction')->badge()->color(fn ($state) => $state === 'inbound' ? 'info' : 'success'),
                Tables\Columns\TextColumn::make('createdBy.name')->label(admin_t('By')),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
