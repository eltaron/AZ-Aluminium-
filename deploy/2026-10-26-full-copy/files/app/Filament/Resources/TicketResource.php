<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Models\Ticket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Tabs;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TicketResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Support');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string { return __('admin.resources.tickets.singular'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.tickets.plural'); }
    public static function getModel(): string { return Ticket::class; }
    public static function getNavigationIcon(): string { return 'heroicon-o-lifebuoy'; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('ticket_number')->required()->unique(ignoreRecord: true),
                Tabs::make('translations')->tabs(function () {
                    $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
                    $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                    return array_map(fn ($locale) => Tabs\Tab::make($localeLabels[$locale])->schema([
                        Forms\Components\TextInput::make('subject.' . $locale)->label(admin_t('Subject') . ' (' . strtoupper($locale) . ')')->required(fn (\Filament\Forms\Get $get) => $locale === 'en' && collect($locales)->every(fn ($l) => blank($get('subject.' . $l)))),
                        Forms\Components\Textarea::make('description.' . $locale)->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')->required(fn (\Filament\Forms\Get $get) => $locale === 'en' && collect($locales)->every(fn ($l) => blank($get('description.' . $l)))),
                    ]), $locales);
                })->columnSpanFull(),
                Forms\Components\Select::make('customer_id')->relationship('customer', 'company_name')->searchable()->preload()->required(),
                Forms\Components\Select::make('order_id')->relationship('order', 'order_number')->searchable()->preload()->nullable(),
                Forms\Components\Select::make('assigned_to')->relationship('assignedTo', 'name')->searchable()->preload()->nullable(),
                Forms\Components\Select::make('priority')->options(['low' => admin_t('Low'), 'medium' => admin_t('Medium'), 'high' => admin_t('High'), 'urgent' => admin_t('Urgent')])->required(),
                Forms\Components\Select::make('status')->options(['open' => admin_t('Open'), 'in_progress' => admin_t('In Progress'), 'resolved' => admin_t('Resolved'), 'closed' => admin_t('Closed')])->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')->searchable()->badge(),
                Tables\Columns\TextColumn::make('subject')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('customer.company_name')->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('priority')->badge()->color(fn ($state) => match ($state) {
                    'low' => 'gray', 'medium' => 'info', 'high' => 'warning', 'urgent' => 'danger', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'open' => 'danger', 'in_progress' => 'warning', 'resolved' => 'success', 'closed' => 'gray', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('assignedTo.name')->label(__('admin.labels.assigned_to')),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('priority')->options(['low' => admin_t('Low'), 'medium' => admin_t('Medium'), 'high' => admin_t('High'), 'urgent' => admin_t('Urgent')]),
                Tables\Filters\SelectFilter::make('status')->options(['open' => admin_t('Open'), 'in_progress' => admin_t('In Progress'), 'resolved' => admin_t('Resolved'), 'closed' => admin_t('Closed')]),
                Tables\Filters\SelectFilter::make('assigned_to')->relationship('assignedTo', 'name'),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getRelations(): array { return [\App\Filament\Resources\TicketResource\RelationManagers\MessagesRelationManager::class]; }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            $count = static::getModel()::whereIn('status', ['open', 'in_progress'])->count();
            return $count ?: null;
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
