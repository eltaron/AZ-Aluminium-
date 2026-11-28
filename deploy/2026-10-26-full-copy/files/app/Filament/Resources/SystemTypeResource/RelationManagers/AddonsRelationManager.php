<?php

namespace App\Filament\Resources\SystemTypeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AddonsRelationManager extends RelationManager
{
    protected static string $relationship = 'addons';
    protected static ?string $title = 'Add-ons';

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
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                        ->rows(2),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->prefix('€')
                    ->required(),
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
                Tables\Columns\TextColumn::make('price')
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
                        foreach (['name', 'description'] as $field) {
                            $raw = $record->getRawOriginal($field);
                            if (is_null($raw) || $raw === '') continue;
                            $decoded = json_decode($raw, true);
                            $data[$field] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                                ? $decoded
                                : ['en' => $raw];
                        }
                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
