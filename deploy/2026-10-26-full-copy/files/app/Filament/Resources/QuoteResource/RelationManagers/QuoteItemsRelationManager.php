<?php

namespace App\Filament\Resources\QuoteResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->nullable(),
                Forms\Components\TextInput::make('product_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('sku')
                    ->maxLength(100),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->default(1),
                Forms\Components\TextInput::make('unit_price')
                    ->numeric()
                    ->prefix('€'),
                Forms\Components\TextInput::make('subtotal')
                    ->numeric()
                    ->prefix('€'),
                Forms\Components\Section::make(admin_t('Configuration'))
                    ->schema([
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('options.width')->label(admin_t('Width'))->numeric(),
                            Forms\Components\TextInput::make('options.depth')->label(admin_t('Depth'))->numeric(),
                            Forms\Components\TextInput::make('options.area')->label(admin_t('Area'))->numeric(),
                        ]),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('options.base_price')->label(admin_t('Base Price'))->numeric()->prefix('€'),
                            Forms\Components\TextInput::make('options.options_adjustment')->label(admin_t('Options Adjustment'))->numeric()->prefix('€'),
                            Forms\Components\TextInput::make('options.subtotal')->label(admin_t('Subtotal'))->numeric()->prefix('€'),
                        ]),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('options.vat')->label(admin_t('VAT'))->numeric()->prefix('€'),
                            Forms\Components\TextInput::make('options.total')->label(admin_t('Total'))->numeric()->prefix('€'),
                        ]),
                        Forms\Components\Repeater::make('options.selections')
                            ->label(admin_t('Selected Options'))
                            ->schema([
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('group_name')->label(admin_t('Group')),
                                    Forms\Components\TextInput::make('option_name')->label(admin_t('Option')),
                                ]),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('sub_option_name')->label(admin_t('Sub-option')),
                                    Forms\Components\TextInput::make('color_code')->label(admin_t('Colour Code')),
                                ]),
                                Forms\Components\Repeater::make('technical_specs')
                                    ->label(admin_t('Technical Specs'))
                                    ->schema([
                                        Forms\Components\TextInput::make('label')->label(admin_t('Label')),
                                        Forms\Components\TextInput::make('value')->label(admin_t('Value')),
                                        Forms\Components\Toggle::make('show_in_pdf')->label(admin_t('Show in PDF'))->default(true),
                                    ])
                                    ->columns(3)
                                    ->addActionLabel(admin_t('Add spec')),
                                Forms\Components\Repeater::make('sub_technical_specs')
                                    ->label(admin_t('Sub-option Specs'))
                                    ->schema([
                                        Forms\Components\TextInput::make('label')->label(admin_t('Label')),
                                        Forms\Components\TextInput::make('value')->label(admin_t('Value')),
                                        Forms\Components\Toggle::make('show_in_pdf')->label(admin_t('Show in PDF'))->default(true),
                                    ])
                                    ->columns(3)
                                    ->addActionLabel(admin_t('Add spec')),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['group_name'] ?? $state['option_name'] ?? null)
                            ->collapsible()
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([
                Tables\Columns\TextColumn::make('product_name'),
                Tables\Columns\TextColumn::make('sku'),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->money('EUR'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->money('EUR'),
                Tables\Columns\TextColumn::make('details')
                    ->label(admin_t('Selected Options & Specs'))
                    ->state(fn ($record) => collect($record->normalizedSelections())
                        ->flatMap(function ($selection) {
                            $lines = [];
                            $head = trim(
                                ($selection['group_name'] ?? '')
                                . (!empty($selection['option_name']) ? ': ' . $selection['option_name'] : '')
                            );
                            if (!empty($selection['sub_option_name'])) {
                                $head .= ' » ' . $selection['sub_option_name'];
                            }
                            if ($head !== '') {
                                $lines[] = $head;
                            }
                            foreach ($selection['specs'] as $spec) {
                                $lines[] = ($spec['label'] ?? '') . ': ' . ($spec['value'] ?? '');
                            }
                            return $lines;
                        })
                        ->all())
                    ->listWithLineBreaks()
                    ->wrap()
                    ->toggleable(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
