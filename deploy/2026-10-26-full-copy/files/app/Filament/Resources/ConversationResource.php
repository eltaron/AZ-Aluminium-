<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConversationResource\Pages;
use App\Models\Conversation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConversationResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Communication');
    }
    public static function getNavigationLabel(): string
    {
        return admin_t('Inbox');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string { return 'Conversation'; }
    public static function getPluralModelLabel(): string { return 'Inbox'; }
    public static function getModel(): string { return Conversation::class; }
    public static function getNavigationIcon(): string { return 'heroicon-o-inbox'; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('channel')->options(['whatsapp' => admin_t('WhatsApp'), 'email' => admin_t('Email'), 'facebook' => admin_t('Facebook Messenger'), 'web' => admin_t('Website')])->required(),
                Forms\Components\TextInput::make('contact_identifier')->required()->maxLength(255),
                Forms\Components\TextInput::make('contact_name')->maxLength(255),
                Forms\Components\Select::make('customer_id')->relationship('customer', 'company_name')->searchable()->preload()->nullable(),
                Forms\Components\Select::make('assigned_to')->relationship('assignedTo', 'name')->searchable()->preload()->nullable(),
                Forms\Components\Select::make('status')->options(['active' => admin_t('Active'), 'closed' => admin_t('Closed')]),
                Forms\Components\Select::make('lifecycle_stage')->options([
                    'lead' => admin_t('Lead'), 'contacted' => admin_t('Contacted'), 'qualified' => admin_t('Qualified'),
                    'quoted' => admin_t('Quoted'), 'negotiating' => admin_t('Negotiating'), 'won' => admin_t('Won'), 'lost' => admin_t('Lost'),
                ])->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('channel')->badge()->color(fn ($state) => match ($state) {
                    'whatsapp' => 'success', 'email' => 'info', 'facebook' => 'primary', 'web' => 'warning', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('contact_name')->searchable(),
                Tables\Columns\TextColumn::make('contact_identifier')->searchable(),
                Tables\Columns\TextColumn::make('customer.company_name')->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('assignedTo.name')->label(__('admin.labels.assigned_to')),
                Tables\Columns\TextColumn::make('lifecycle_stage')->badge()->color(fn ($state) => match ($state) {
                    'lead' => 'gray', 'contacted' => 'info', 'qualified' => 'primary',
                    'quoted' => 'warning', 'negotiating' => 'warning', 'won' => 'success', 'lost' => 'danger', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('messages_count')->counts('messages')->label(admin_t('Messages')),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('channel')->options(['whatsapp' => admin_t('WhatsApp'), 'email' => admin_t('Email'), 'facebook' => admin_t('Facebook Messenger'), 'web' => admin_t('Website')]),
                Tables\Filters\SelectFilter::make('lifecycle_stage')->options([
                    'lead' => admin_t('Lead'), 'contacted' => admin_t('Contacted'), 'qualified' => admin_t('Qualified'),
                    'quoted' => admin_t('Quoted'), 'negotiating' => admin_t('Negotiating'), 'won' => admin_t('Won'), 'lost' => admin_t('Lost'),
                ]),
                Tables\Filters\SelectFilter::make('status')->options(['active' => admin_t('Active'), 'closed' => admin_t('Closed')]),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getRelations(): array { return [\App\Filament\Resources\ConversationResource\RelationManagers\MessagesRelationManager::class]; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConversations::route('/'),
            'edit' => Pages\EditConversation::route('/{record}/edit'),
        ];
    }
}
