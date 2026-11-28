<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('admin.resources.faqs.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.faqs.plural');
    }

    public static function getModel(): string
    {
        return Faq::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-question-mark-circle';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('question.' . $locale)
                        ->label(admin_t('Question') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en'),
                    Forms\Components\RichEditor::make('answer.' . $locale)
                        ->label(admin_t('Answer') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Select::make('category')
                    ->options([
                        'installation' => admin_t('Installation'),
                        'warranty' => admin_t('Warranty'),
                        'maintenance' => admin_t('Maintenance'),
                        'products' => admin_t('Products'),
                    ]),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('sort_order')->default(0)->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0)
                    ->numeric(),
                Forms\Components\Toggle::make('is_active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->getStateUsing(fn ($record) => $record->question)
                    ->limit(50),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'installation' => 'info',
                        'warranty' => 'warning',
                        'maintenance' => 'gray',
'products' => 'success',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'installation' => admin_t('Installation'),
                        'warranty' => admin_t('Warranty'),
                        'maintenance' => admin_t('Maintenance'),
                        'products' => admin_t('Products'),
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
