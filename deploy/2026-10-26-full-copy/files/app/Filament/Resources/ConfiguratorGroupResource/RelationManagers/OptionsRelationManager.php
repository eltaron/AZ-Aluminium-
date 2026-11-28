<?php

namespace App\Filament\Resources\ConfiguratorGroupResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OptionsRelationManager extends RelationManager
{
    protected static string $relationship = 'options';
    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return admin_t('Variant');
    }

    public static function getPluralModelLabel(): string
    {
        return admin_t('Variants');
    }

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Variants');
    }

    /** One input per product attribute and language (e.g. colour: Black / Zwart / أسود). */
    protected function attributeValueFields(): array
    {
        return collect($this->getOwnerRecord()->attributeNames())
            ->map(fn (string $label, string $key) => \App\Filament\Support\Translatable::tabs('attr_' . $key, fn (string $locale) => [
                Forms\Components\TextInput::make('attribute_values.' . $key . '.' . $locale)
                    ->label($label . ' (' . strtoupper($locale) . ')')
                    ->maxLength(255),
            ]))
            ->values()
            ->all();
    }

    /** Parts to show and the material to paint, picked from the names inside the quote page's 3D model. */
    protected function modelFields(): array
    {
        $info = \App\Support\GlbModel::inspect($this->getOwnerRecord()->sceneGroup()?->model_3d);

        return [
            Forms\Components\Grid::make(['default' => 1, 'md' => 2])->schema([
                Forms\Components\Select::make('model_parts')
                    ->label(admin_t('Parts shown'))
                    ->multiple()
                    ->options(array_combine($info['parts'], $info['parts']) ?: [])
                    ->helperText(admin_t('Parts linked to no choice are always shown.')),
                Forms\Components\Select::make('model_material')
                    ->label(admin_t('Material painted with the colour'))
                    ->options(array_combine($info['materials'], $info['materials']) ?: []),
            ]),
        ];
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(admin_t('Option Details'))->schema([
                \App\Filament\Support\Translatable::tabs('option_translations', fn (string $locale) => [
                    Forms\Components\TextInput::make('name.' . $locale)
                        ->label(admin_t('Option Name') . ' (' . strtoupper($locale) . ')')
                        ->required(\App\Filament\Support\Translatable::requiredInAnyLocale('name'))
                        ->maxLength(255),
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                        ->rows(3)
                        ->maxLength(1000),
                ]),
            ]),

            Forms\Components\Section::make(admin_t('Attribute values'))
                ->description(admin_t('Value of each product attribute for this variant.'))
                ->visible(fn () => filled($this->getOwnerRecord()->attributeNames()))
                ->schema(fn () => $this->attributeValueFields()),

            Forms\Components\Section::make(admin_t('Image & Color'))->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label(admin_t('Image'))
                        ->disk('public')
                        ->directory('configurator-options')
                        ->image()
                        ->imagePreviewHeight('96')
                        ->maxSize(2048)
                        ->helperText(admin_t('Upload an image; the path is stored automatically.')),
                    Forms\Components\ColorPicker::make('color_code')
                        ->label(admin_t('Color (if applicable)'))
                        ->helperText(admin_t('For colour options only')),
                ]),
            ]),

            Forms\Components\Section::make(admin_t('3D preview'))
                ->description(admin_t('Parts of the 3D model shown while this choice is selected; the colour above paints the chosen material.'))
                ->visible(fn () => (bool) $this->getOwnerRecord()->sceneGroup())
                ->schema(fn () => $this->modelFields()),

            Forms\Components\Section::make(admin_t('Technical Specifications'))
                ->description(admin_t('Add the specs that should appear on the quote / invoice PDF.'))
                ->schema([
                    Forms\Components\Repeater::make('technical_specs')
                        ->label(admin_t('Specifications'))
                        ->schema([
                            Forms\Components\Grid::make(12)->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label(admin_t('Spec Name'))
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(4),
                                Forms\Components\TextInput::make('value')
                                    ->label(admin_t('Spec Value'))
                                    ->required()
                                    ->maxLength(500)
                                    ->columnSpan(5),
                                Forms\Components\Toggle::make('show_in_pdf')
                                    ->label(admin_t('Show on PDF'))
                                    ->default(true)
                                    ->columnSpan(3),
                            ]),
                        ])
                        ->default([])
                        ->reorderable()
                        ->collapsible()
                        ->addActionLabel(admin_t('Add specification')),
                ]),

            Forms\Components\Section::make(admin_t('Sub-Options'))
                ->description(admin_t('Sub-options the customer can also pick once this option is selected.'))
                ->collapsible()
                ->schema([
                    Forms\Components\Repeater::make('subOptions')
                        ->label(admin_t('Sub-options'))
                        ->relationship()
                        ->mutateRelationshipDataBeforeFillUsing(fn (array $data): array => static::fillTranslations($data))
                        // sub-options belong to the same quote product (group_id is required)
                        ->mutateRelationshipDataBeforeCreateUsing(fn (array $data): array => $data + ['group_id' => $this->getOwnerRecord()->getKey(), 'is_active' => true])
                        ->itemLabel(fn (array $state): ?string => \App\Models\ConfiguratorGroup::pickLocale($state['name'] ?? []) ?: null)
                        ->schema([
                            \App\Filament\Support\Translatable::tabs('sub_option_translations', fn (string $locale) => [
                                Forms\Components\TextInput::make('name.' . $locale)
                                    ->label(admin_t('Sub-option Name') . ' (' . strtoupper($locale) . ')')
                                    ->required(\App\Filament\Support\Translatable::requiredInAnyLocale('name'))
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('description.' . $locale)
                                    ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                                    ->rows(2)
                                    ->maxLength(1000),
                            ]),
                            Forms\Components\Grid::make(['default' => 1, 'sm' => 2, 'lg' => 4])->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label(admin_t('Image'))
                                    ->disk('public')
                                    ->directory('configurator-options')
                                    ->image()
                                    ->imagePreviewHeight('64')
                                    ->maxSize(2048),
                                Forms\Components\ColorPicker::make('color_code')
                                    ->label(admin_t('Color (if applicable)')),
                                ...\App\Filament\Support\OptionPriceFields::make(),
                                Forms\Components\Toggle::make('is_default')
                                    ->label(admin_t('Default'))
                                    ->default(false),
                            ]),
                            Forms\Components\Fieldset::make(admin_t('3D preview'))
                                ->visible(fn () => (bool) $this->getOwnerRecord()->sceneGroup())
                                ->schema(fn () => $this->modelFields())
                                ->columns(1),
                            Forms\Components\Fieldset::make(admin_t('Attribute values'))
                                ->visible(fn () => filled($this->getOwnerRecord()->attributeNames()))
                                ->schema(fn () => $this->attributeValueFields())
                                ->columns(1),
                            Forms\Components\Repeater::make('technical_specs')
                                ->label(admin_t('Sub-option Specifications'))
                                ->schema([
                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\TextInput::make('label')
                                            ->label(admin_t('Spec Name'))
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpan(4),
                                        Forms\Components\TextInput::make('value')
                                            ->label(admin_t('Spec Value'))
                                            ->required()
                                            ->maxLength(500)
                                            ->columnSpan(5),
                                        Forms\Components\Toggle::make('show_in_pdf')
                                            ->label(admin_t('Show on PDF'))
                                            ->default(true)
                                            ->columnSpan(3),
                                    ]),
                                ])
                                ->default([])
                                ->reorderable()
                                ->collapsible()
                                ->addActionLabel(admin_t('Add specification')),
                        ])
                        ->default([])
                        ->reorderable()
                        ->collapsible()
                        ->reorderableWithDragAndDrop()
                        ->addActionLabel(admin_t('Add sub-option')),
                ]),

            Forms\Components\Section::make(admin_t('Settings'))->schema([
                Forms\Components\Grid::make(['default' => 1, 'md' => 4])->schema([
                    ...\App\Filament\Support\OptionPriceFields::make(),
                    Forms\Components\TextInput::make('sort_order')
                        ->label(admin_t('Sort Order'))
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_default')
                        ->label(admin_t('Default Selection'))
                        ->default(false),
                ]),
                Forms\Components\Toggle::make('is_active')
                    ->label(admin_t('Active'))
                    ->default(true),
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // the name is stored per language; a broken value must not crash the page
            ->recordTitle(fn ($record) => \App\Models\ConfiguratorGroup::pickLocale($record->getAttributes()['name'] ?? '') ?: admin_t('Variant'))
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label(admin_t('Image'))
                    ->disk('public')
                    ->circular()
                    ->size(40)
                    ->placeholder(fn ($record) => $record->color_code ?: null),
                Tables\Columns\TextColumn::make('name')
                    ->label(admin_t('Name'))
                    ->state(fn ($record) => \App\Models\ConfiguratorGroup::pickLocale($record->getAttributes()['name'] ?? ''))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ColorColumn::make('color_code')
                    ->label(admin_t('Color'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('price_adjustment')
                    ->label(admin_t('Price'))
                    ->formatStateUsing(fn ($state, $record) => \App\Filament\Support\OptionPriceFields::label($record))
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_default')
                    ->label(admin_t('Default'))
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label(admin_t('Active'))
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label(admin_t('Order'))
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data): array => static::fillTranslations($data)),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /** Existing option texts were entered in Dutch before they became translatable. */
    protected static function fillTranslations(array $data): array
    {
        foreach (['name', 'description'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = \App\Filament\Support\Translatable::normalizeLocaleMap($data[$field]);
            }
        }

        return $data;
    }
}
