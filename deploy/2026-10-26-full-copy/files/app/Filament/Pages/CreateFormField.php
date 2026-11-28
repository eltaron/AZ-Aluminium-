<?php

namespace App\Filament\Pages;

use App\Filament\Resources\FormDefinitionResource;
use App\Models\FormDefinition;
use App\Models\FormField;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class CreateFormField extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $view = 'filament.pages.create-form-field';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $slug = 'form-fields/create';

    public ?array $data = [];

    protected array $fieldTypes = [
        'text' => 'Text',
        'number' => 'Number',
        'date' => 'Date',
        'textarea' => 'Textarea',
        'radio' => 'Radio',
        'checkbox' => 'Checkbox',
        'select' => 'Select',
        'photo' => 'Photo upload',
        'section' => 'Section heading',
        'heading' => 'Page heading',
    ];

    protected array $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
    protected array $localeLabels = ['en' => 'EN', 'ar' => 'AR', 'nl' => 'NL', 'de' => 'DE', 'fr' => 'FR', 'tr' => 'TR'];

    public function mount(): void
    {
        $this->form->fill([
            'form_definition_id' => request()->integer('form_definition_id'),
            'field_type' => 'text',
            'sort_order' => $this->nextSortOrder(request()->integer('form_definition_id')),
            'required' => false,
            'is_multiple' => false,
        ]);
    }

    public function form(Form $form): Form
    {
        $labelTabs = [];
        foreach ($this->locales as $locale) {
            $labelTabs[] = Tabs\Tab::make($this->localeLabels[$locale])
                ->schema([
                    TextInput::make('labels.' . $locale)
                        ->label(admin_t('Label') . ' (' . strtoupper($locale) . ')'),
                ]);
        }

        return $form
            ->schema([
                Wizard::make([
                    Step::make(admin_t('Basics'))
                        ->description(admin_t('Choose the field type and behaviour'))
                        ->columns(2)
                        ->schema([
                            Hidden::make('form_definition_id'),
                            Select::make('field_type')
                                ->label(admin_t('Field Type'))
                                ->options($this->fieldTypes)
                                ->required()
                                ->reactive()
                                ->default('text'),
                            TextInput::make('key')
                                ->label(admin_t('Field Key'))
                                ->required()
                                ->maxLength(100)
                                ->helperText(admin_t('Unique machine name used to store the value, e.g. width.')),
                            Select::make('parent_id')
                                ->label(admin_t('Parent / Group'))
                                ->options(fn (Get $get): array => $this->parentOptions((int) $get('form_definition_id')))
                                ->searchable()
                                ->nullable()
                                ->helperText(admin_t('Optional: nest this field under a section or reveal it when a parent choice matches.')),
                            TextInput::make('sort_order')
                                ->label(admin_t('Sort Order'))
                                ->numeric(),
                            Toggle::make('required')
                                ->label(admin_t('Required')),
                            Toggle::make('is_multiple')
                                ->label(admin_t('Allow multiple values')),
                        ]),
                    Step::make(admin_t('Labels'))
                        ->description(admin_t('Labels and help text in all languages'))
                        ->schema([
                            TextInput::make('label')
                                ->label(admin_t('Raw Label (optional)'))
                                ->maxLength(255)
                                ->helperText(admin_t('Used as fallback when a language label is empty.')),
                            Tabs::make('labels_tabs')
                                ->tabs($labelTabs),
                            Grid::make(2)->schema([
                                TextInput::make('placeholder')
                                    ->label(admin_t('Placeholder')),
                                TextInput::make('unit')
                                    ->label(admin_t('Unit (e.g. m, cm)')),
                            ]),
                            Textarea::make('helper')
                                ->label(admin_t('Helper text'))
                                ->rows(2),
                        ]),
                    Step::make(admin_t('Options'))
                        ->description(admin_t('Choices for select / radio / checkbox fields'))
                        ->visible(fn (Get $get): bool => in_array($get('field_type'), ['select', 'radio', 'checkbox'], true))
                        ->schema([
                            \App\Filament\Support\FormFieldSchema::options(),
                        ]),
                    Step::make(admin_t('Advanced'))
                        ->description(admin_t('Conditional logic and extra attributes'))
                        ->columns(2)
                        ->schema([
                            \App\Filament\Support\FormFieldSchema::condition(fn (Get $get): int => (int) $get('form_definition_id'))
                                ->columnSpanFull(),
                            KeyValue::make('attributes')
                                ->label(admin_t('Extra attributes'))
                                ->keyLabel('Attribute')
                                ->valueLabel('Value')
                                ->addActionLabel(admin_t('+ attribute')),
                            TextInput::make('default_value')
                                ->label(admin_t('Default Value')),
                        ]),
                ])
                    ->submitAction(view('filament.pages.create-form-field-submit')),
            ])
            ->statePath('data');
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $definition = FormDefinition::find((int) ($data['form_definition_id'] ?? 0));
        if (! $definition) {
            Notification::make()
                ->title(admin_t('Missing form'))
                ->body(admin_t('Open this wizard from a form definition page.'))
                ->danger()
                ->send();
            return;
        }

        if (FormField::where('form_definition_id', $definition->id)->where('key', $data['key'])->exists()) {
            Notification::make()
                ->title(admin_t('Key already exists'))
                ->body("A field with the key \"{$data['key']}\" already exists in this form.")
                ->danger()
                ->send();
            return;
        }

        $field = $definition->fields()->create($data);

        Notification::make()
            ->title(admin_t('Field created!'))
            ->body($field->labelFor('en'))
            ->success()
            ->send();

        $this->redirect(FormDefinitionResource::getUrl('edit', ['record' => $definition]));
    }

    protected function parentOptions(int $definitionId): array
    {
        if (! $definitionId) {
            return [];
        }

        return FormField::where('form_definition_id', $definitionId)
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (FormField $field): array => [
                $field->id => $field->labelFor('en') . ' (' . $field->key . ')',
            ])
            ->toArray();
    }

    protected function nextSortOrder(int $definitionId): int
    {
        if (! $definitionId) {
            return 0;
        }

        return (int) FormField::where('form_definition_id', $definitionId)->max('sort_order') + 1;
    }
}
