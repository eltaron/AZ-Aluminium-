<?php

namespace App\Filament\Resources\SystemTypeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class FinishesRelationManager extends RelationManager
{
    protected static string $relationship = 'finishes';
    protected static ?string $title = 'Finishes';

    public function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('name.' . $locale)
                        ->label(admin_t('Name') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs),
                Forms\Components\TextInput::make('color_code')
                    ->maxLength(7)
                    ->placeholder(admin_t('#ffffff')),
                Forms\Components\TextInput::make('price_adjustment')
                    ->numeric()
                    ->prefix('€')
                    ->default(0),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_active')
                        ->default(true),
                ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\ColorColumn::make('color_code'),
                Tables\Columns\TextColumn::make('price_adjustment')
                    ->money('EUR'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataBeforeFill(function (array $data, $record): array {
                        $raw = $record->getRawOriginal('name');
                        if (!is_null($raw) && $raw !== '') {
                            $decoded = json_decode($raw, true);
                            $data['name'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                                ? $decoded
                                : ['en' => $raw];
                        }
                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
