<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectMilestonesRelationManager extends RelationManager
{
    protected static string $relationship = 'milestones';

    public function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $titleTabs = [];
        $descriptionTabs = [];
        foreach ($locales as $locale) {
            $titleTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('title.' . $locale)
                        ->label(admin_t('Title') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en')
                        ->maxLength(255),
                ]);
            $descriptionTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                        ->rows(2),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Tabs::make('title_translations')
                    ->tabs($titleTabs)
                    ->columnSpanFull(),
                Forms\Components\Tabs::make('description_translations')
                    ->tabs($descriptionTabs)
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('due_date'),
                Forms\Components\DatePicker::make('completed_date')
                    ->nullable(),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => admin_t('Pending'),
                        'in_progress' => admin_t('In Progress'),
                        'completed' => admin_t('Completed'),
                    ]),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('description')
                    ->limit(50),
                Tables\Columns\TextColumn::make('due_date')
                    ->date(),
                Tables\Columns\TextColumn::make('completed_date')
                    ->date(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'in_progress' => 'info',
'completed' => 'success',
                           default => 'gray',
                       }),
                   Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, $record): array {
                        foreach (['title', 'description'] as $field) {
                            $raw = $record->getRawOriginal($field);
                            if (is_null($raw) || $raw === '') {
                                continue;
                            }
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
