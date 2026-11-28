<?php

namespace App\Filament\Resources\FormDefinitionResource\RelationManagers;

use App\Filament\Pages\CreateFormField;
use App\Models\FormField;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class FieldsRelationManager extends RelationManager
{
    protected static string $relationship = 'fields';
    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Fields');
    }

    protected static array $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
    protected static array $localeLabels = ['en' => 'EN', 'ar' => 'AR', 'nl' => 'NL', 'de' => 'DE', 'fr' => 'FR', 'tr' => 'TR'];

    protected static array $fieldTypes = [
        'section' => 'Section',
        'heading' => 'Heading',
        'text' => 'Text',
        'number' => 'Number',
        'date' => 'Date',
        'textarea' => 'Textarea',
        'radio' => 'Radio',
        'checkbox' => 'Checkbox',
        'select' => 'Select',
        'photo' => 'Photo upload',
    ];

    protected function getParentOptions(): array
    {
        $query = FormField::query()
            ->where('form_definition_id', $this->getOwnerRecord()->id)
            ->orderBy('sort_order');

        $current = $this->getMountedTableActionRecord();
        if ($current) {
            $query->where('id', '!=', $current->id);
        }

        return $query->get()->mapWithKeys(fn (FormField $field): array => [
            $field->id => $field->labelFor('en') . ' (' . $field->key . ')',
        ])->toArray();
    }

    public function form(Form $form): Form
    {
        $locales = static::$locales;
        $localeLabels = static::$localeLabels;

        $translatableTabs = [];
        foreach ($locales as $locale) {
            $translatableTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('labels.' . $locale)
                        ->label(__('admin.form_fields.label') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('parent_id')
                        ->label(__('admin.form_fields.parent'))
                        ->options(fn (): array => $this->getParentOptions())
                        ->searchable()
                        ->nullable(),
                    Forms\Components\Select::make('field_type')
                        ->label(__('admin.form_fields.field_type'))
                        ->options(static::$fieldTypes)
                        ->required()
                        ->default('text')
                        ->reactive(),
                    Forms\Components\TextInput::make('key')
                        ->label(__('admin.form_fields.key'))
                        ->required()
                        ->maxLength(100)
                        ->helperText(__('admin.form_fields.key_hint')),
                    Forms\Components\TextInput::make('label')
                        ->label(__('admin.form_fields.raw_label'))
                        ->maxLength(255)
                        ->helperText(__('admin.form_fields.label_hint')),
                    Forms\Components\TextInput::make('sort_order')
                        ->label(__('admin.form_fields.sort_order'))
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('required')
                        ->label(__('admin.form_fields.required'))
                        ->default(false),
                    Forms\Components\Toggle::make('is_multiple')
                        ->label(__('admin.form_fields.is_multiple'))
                        ->default(false),
                ]),
                Forms\Components\Tabs::make('translations')
                    ->tabs($translatableTabs),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('placeholder')
                        ->label(__('admin.form_fields.placeholder'))
                        ->maxLength(255),
                    Forms\Components\TextInput::make('unit')
                        ->label(__('admin.form_fields.unit'))
                        ->maxLength(50),
                    Forms\Components\TextInput::make('default_value')
                        ->label(__('admin.form_fields.default_value')),
                    Forms\Components\Textarea::make('helper')
                        ->label(__('admin.form_fields.helper'))
                        ->rows(2)
                        ->columnSpanFull(),
                ]),
                \App\Filament\Support\FormFieldSchema::options()
                    ->visible(fn (Forms\Get $get): bool => in_array($get('field_type'), ['select', 'radio', 'checkbox'], true)),
                \App\Filament\Support\FormFieldSchema::condition(
                    fn () => $this->getOwnerRecord()->id,
                    fn () => $this->getMountedTableActionRecord()?->id,
                ),
                Forms\Components\KeyValue::make('attributes')
                    ->label(__('admin.form_fields.attributes'))
                    ->keyLabel('Attribute')
                    ->valueLabel('Value')
                    ->addActionLabel(admin_t('+ attribute')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->label(__('admin.form_fields.label'))
                    ->getStateUsing(fn (FormField $record): string => $record->labelFor())
                    ->limit(30),
                Tables\Columns\TextColumn::make('field_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'section', 'heading' => 'info',
                        'radio', 'checkbox', 'select' => 'warning',
                        'photo' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('parent.key')
                    ->label(__('admin.form_fields.parent'))
                    ->placeholder('—'),
                Tables\Columns\IconColumn::make('required')
                    ->boolean()
                    ->label(__('admin.form_fields.required')),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([
                Tables\Actions\Action::make('addFieldWizard')
                    ->label(__('admin.form_fields.add_wizard'))
                    ->icon('heroicon-o-sparkles')
                    ->color('success')
                    ->url(fn (): string => CreateFormField::getUrl(['form_definition_id' => $this->getOwnerRecord()->id])),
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
}
