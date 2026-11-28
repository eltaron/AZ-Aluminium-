<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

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
            Forms\Components\Textarea::make('message')->required(),
            Forms\Components\Select::make('user_id')->relationship('user', 'name')->nullable(),
            Forms\Components\Toggle::make('is_internal')->label(admin_t('Internal Note')),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('message')
            ->columns([
                Tables\Columns\TextColumn::make('message')->limit(80),
                Tables\Columns\TextColumn::make('user.name')->label(admin_t('By')),
                Tables\Columns\IconColumn::make('is_internal')->boolean()->label(admin_t('Internal')),
                Tables\Columns\TextColumn::make('attachments')
                    ->label(admin_t('Attachments'))
                    ->formatStateUsing(function ($state, $record) {
                        $items = $record->attachments ?? [];
                        if (!count($items)) return null;
                        $links = [];
                        foreach ($items as $item) {
                            $url = $item['url'] ?? asset('storage/' . ($item['path'] ?? ''));
                            $name = $item['name'] ?? basename($item['path'] ?? 'attachment');
                            $links[] = '[' . $name . '](' . $url . ')';
                        }
                        return implode(' ', $links);
                    })
                    ->limit(40),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
