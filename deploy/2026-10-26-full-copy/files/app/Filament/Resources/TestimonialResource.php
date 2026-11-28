<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 6;

    public static function getModelLabel(): string
    {
        return __('admin.resources.testimonials.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.testimonials.plural');
    }

    public static function getModel(): string
    {
        return Testimonial::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-star';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('content.' . $locale)
                        ->label(admin_t('Content') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\TextInput::make('customer_name')->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('company')
                    ->maxLength(255),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs)
                    ->columnSpanFull(),
                Forms\Components\Select::make('rating')->default(5)->required()
                    ->options(array_combine(range(1, 5), range(1, 5))),
                Forms\Components\Toggle::make('is_active'),
                SpatieMediaLibraryFileUpload::make('company_logos')
                    ->collection('company_logos')
                    ->directory('testimonials/logos')
                    ->visibility('public'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company'),
                Tables\Columns\TextColumn::make('rating')
                    ->formatStateUsing(fn ($state) => str_repeat('★', $state) . str_repeat('☆', 5 - $state)),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
