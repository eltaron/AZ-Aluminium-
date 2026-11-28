<?php

namespace App\Filament\Support;

use App\Models\FormField;
use Filament\Forms;
use Filament\Forms\Get;

/** Parts of the form-field editor shared by the field wizard and the fields table. */
class FormFieldSchema
{
    /** The choices of a select / radio / checkbox field, each with an optional picture or icon. */
    public static function options(): Forms\Components\Repeater
    {
        return Forms\Components\Repeater::make('options')
            ->label(admin_t('Choices'))
            ->schema([
                Forms\Components\TextInput::make('value')
                    ->label(admin_t('Value'))
                    ->required(),
                Forms\Components\TextInput::make('label')
                    ->label(admin_t('Label')),
                Forms\Components\FileUpload::make('image')
                    ->label(admin_t('Picture'))
                    ->image()
                    ->disk('public')
                    ->directory('form-options')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->imagePreviewHeight('70'),
                Forms\Components\TextInput::make('icon')
                    ->label(admin_t('Icon'))
                    ->placeholder('fa-solid fa-house  /  🏠')
                    ->helperText(admin_t('Font Awesome class or an emoji, shown when there is no picture.')),
                Forms\Components\TextInput::make('swatch')
                    ->label(admin_t('Swatch'))
                    ->placeholder(admin_t('anthracite, creme, black, blue, orange, gray')),
                Forms\Components\TextInput::make('sub')
                    ->label(admin_t('Sub-label')),
                Forms\Components\TextInput::make('arrow')
                    ->label(admin_t('Arrow'))
                    ->placeholder('▶'),
                Forms\Components\KeyValue::make('labels')
                    ->label(admin_t('Labels per language'))
                    ->keyLabel('Locale')
                    ->valueLabel('Label'),
            ])
            ->itemLabel(fn (array $state): ?string => $state['label'] ?? $state['value'] ?? null)
            ->columns(2)
            ->collapsible()
            ->default([]);
    }

    /**
     * "Show when": pick the field of this form and the value it must have.
     *
     * @param \Closure(Get): int $definitionId
     * @param \Closure(): ?int $currentId the field being edited (left out of the list)
     */
    public static function condition(\Closure $definitionId, ?\Closure $currentId = null): Forms\Components\Fieldset
    {
        $fields = fn (Get $get) => FormField::where('form_definition_id', $definitionId($get))
            ->when($currentId && $currentId(), fn ($q) => $q->where('id', '!=', $currentId()))
            ->whereNotIn('field_type', ['section', 'heading'])
            ->orderBy('sort_order')
            ->get();

        return Forms\Components\Fieldset::make(admin_t('Show when'))
            ->schema([
                Forms\Components\Select::make('depends_on.key')
                    ->label(admin_t('Field'))
                    ->options(fn (Get $get) => $fields($get)->mapWithKeys(fn (FormField $f) => [$f->key => $f->labelFor() . ' (' . $f->key . ')'])->all())
                    ->searchable()
                    ->live()
                    ->placeholder(admin_t('Always visible'))
                    ->helperText(admin_t('Leave empty to always show this field.')),
                Forms\Components\Select::make('depends_on.value')
                    ->label(admin_t('Has the value'))
                    ->options(function (Get $get) use ($fields) {
                        $parent = $fields($get)->firstWhere('key', $get('depends_on.key'));
                        $choices = collect($parent?->options ?? [])
                            ->filter(fn ($o) => filled($o['value'] ?? null))
                            ->mapWithKeys(fn ($o) => [(string) $o['value'] => $parent->optionLabel($o)]);
                        $current = $get('depends_on.value');

                        return ['*' => admin_t('Any value (filled in)')] + $choices->all()
                            + (filled($current) && ! $choices->has($current) && $current !== '*' ? [$current => $current] : []);
                    })
                    ->default('*')
                    ->selectablePlaceholder(false)
                    ->visible(fn (Get $get) => filled($get('depends_on.key'))),
            ]);
    }
}
