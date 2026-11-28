<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ContactMessageResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Customers');
    }
    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.resources.contact_messages.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.contact_messages.plural');
    }

    public static function getModel(): string
    {
        return ContactMessage::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-envelope';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Toggle::make('is_read'),
                Forms\Components\Tabs::make('translations')
                    ->tabs(function () {
                        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                        return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                            ->schema([
                                Forms\Components\RichEditor::make('reply.' . $locale)
                                    ->label(admin_t('Reply') . ' (' . strtoupper($locale) . ')'),
                            ]), array_keys($localeLabels), $localeLabels);
                    })
                    ->columnSpanFull(),
                Forms\Components\Select::make('replied_by')
                    ->relationship('repliedBy', 'name')
                    ->hidden()
                    ->default(Auth::id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_read')
                    ->boolean()
                    ->trueIcon('heroicon-o-envelope-open')
                    ->falseIcon('heroicon-o-envelope'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('replied_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_read'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('created_at', '<=', $data['until']))),
            ])
            ->actions([
                Tables\Actions\Action::make('markAsRead')
                    ->label(__('admin.labels.mark_as_read'))
                    ->icon('heroicon-o-envelope-open')
                    ->action(fn (ContactMessage $record) => $record->update(['is_read' => true]))
                    ->visible(fn (ContactMessage $record) => !$record->is_read),
                Tables\Actions\Action::make('reply')
                    ->label(__('admin.labels.reply'))
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->form([
                        Forms\Components\RichEditor::make('reply')
                            ->required(),
                    ])
                    ->action(function (array $data, ContactMessage $record): void {
                        $record->update([
                            'reply' => $data['reply'],
                            'replied_at' => now(),
                            'replied_by' => Auth::id(),
                            'is_read' => true,
                        ]);
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'edit' => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            $count = static::getModel()::whereNull('read_at')->count();
            return $count ?: null;
        });
    }
}
