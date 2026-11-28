<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ProductReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $inverseRelationship = 'product';

    public function table(Table $table): Table
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('review.' . $locale)
                        ->label(admin_t('Review') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(admin_t('Customer')),
                Tables\Columns\TextColumn::make('rating')
                    ->badge()
                    ->color(fn(int $state): string => match ($state) {
                        1, 2 => 'danger',
                        3 => 'warning',
4, 5 => 'success',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('review')
                    ->limit(50),
                Tables\Columns\IconColumn::make('is_approved')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->sortable(),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, $record): array {
                        $raw = $record->getRawOriginal('review');
                        if (!is_null($raw) && $raw !== '') {
                            $decoded = json_decode($raw, true);
                            $data['review'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                                ? $decoded
                                : ['en' => $raw];
                        }
                        return $data;
                    })
                    ->form([
                        Forms\Components\Select::make('rating')
                            ->options([1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5])
                            ->required(),
                        Forms\Components\Tabs::make('translations')
                            ->tabs($translatableTabs),
                        Forms\Components\Toggle::make('is_approved'),
                    ]),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
