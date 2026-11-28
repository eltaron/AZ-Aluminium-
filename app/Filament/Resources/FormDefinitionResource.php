<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormDefinitionResource\Pages;
use App\Filament\Resources\FormDefinitionResource\RelationManagers\FieldsRelationManager;
use App\Models\FormDefinition;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FormDefinitionResource extends Resource
{
    protected static ?string $model = FormDefinition::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 6;

    public static function getModelLabel(): string
    {
        return __('admin.resources.form_definitions.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.form_definitions.plural');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                \App\Filament\Support\Translatable::tabs('form_translations', fn (string $locale) => [
                    Forms\Components\TextInput::make('name.' . $locale)
                        ->required(\App\Filament\Support\Translatable::requiredInAnyLocale('name'))
                        ->maxLength(255)
                        ->label(__('admin.form_definitions.name') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->rows(2)
                        ->label(__('admin.form_definitions.description') . ' (' . strtoupper($locale) . ')'),
                ]),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(100)
                    ->helperText(__('admin.form_definitions.slug_hint'))
                    ->label(__('admin.form_definitions.slug')),
                Forms\Components\TextInput::make('file')
                    ->maxLength(255)
                    ->helperText(__('admin.form_definitions.file_hint'))
                    ->label(__('admin.form_definitions.file')),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->default(true)
                        ->label(__('admin.form_definitions.is_active')),
                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0)
                        ->label(__('admin.form_definitions.sort_order')),
                ]),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('fields_count')
                    ->counts('fields')
                    ->label(__('admin.form_definitions.fields_count'))
                    ->numeric(),
                Tables\Columns\TextColumn::make('description')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label(__('admin.form_definitions.is_active')),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(__('admin.form_definitions.is_active')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            FieldsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFormDefinitions::route('/'),
            'create' => Pages\CreateFormDefinition::route('/create'),
            'edit' => Pages\EditFormDefinition::route('/{record}/edit'),
        ];
    }
}
