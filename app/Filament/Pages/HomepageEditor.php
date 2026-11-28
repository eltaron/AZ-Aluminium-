<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\Homepage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\HtmlString;

/** Texts (all languages), pictures and visible sections of the public homepage. */
class HomepageEditor extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pages.homepage-editor';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 0;

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('admin.homepage.title');
    }

    public function getTitle(): string
    {
        return __('admin.homepage.title');
    }

    public function mount(): void
    {
        Homepage::flush();
        $fill = [];

        // show what the visitor sees today: saved text, else the built-in text
        foreach (array_keys(Homepage::textFields()) as $name) {
            foreach (Homepage::LOCALES as $locale) {
                $fill[$name][$locale] = Homepage::text($name, $locale);
            }
        }
        foreach (Homepage::TOGGLES as $name => $default) {
            $fill[$name] = Homepage::show($name);
        }
        $fill['about_image'] = Homepage::raw('about_image');
        $fill['products_images'] = array_values((array) Homepage::raw('products_images', []));
        $fill['gallery_images'] = array_values((array) Homepage::raw('gallery_images', []));
        $fill['stat1_number'] = Homepage::stat('stat1_number', '3+');
        $fill['stat2_number'] = Homepage::stat('stat2_number', '100%');
        $fill['whatsapp_number'] = Homepage::raw('whatsapp_number', Setting::get('whatsapp', 'business_number', ''));

        $this->form->fill($fill);
    }

    public function form(Form $form): Form
    {
        $tabs = [];
        foreach (Homepage::SECTIONS as $key => [$label, $fields]) {
            $tabs[] = Forms\Components\Tabs\Tab::make(admin_t($label))
                ->icon($this->sectionIcon($key))
                ->schema(array_merge(
                    $this->sectionExtras($key),
                    [
                        \App\Filament\Support\Translatable::tabs('homepage_' . $key, fn (string $locale) => collect($fields)
                            ->map(fn (string $type, string $name) => $type === 'textarea'
                                ? Forms\Components\Textarea::make("$name.$locale")->label($this->fieldLabel($name) . ' (' . strtoupper($locale) . ')')->rows(3)
                                : Forms\Components\TextInput::make("$name.$locale")->label($this->fieldLabel($name) . ' (' . strtoupper($locale) . ')')->maxLength(500))
                            ->values()->all()),
                    ],
                ));
        }

        return $form->schema([
            Forms\Components\Section::make(__('admin.homepage.section_visibility'))
                ->description(admin_t('Switch sections of the homepage on or off.'))
                ->schema([
                    Forms\Components\Grid::make(['default' => 2, 'md' => 4])->schema(
                        collect(Homepage::TOGGLES)->map(fn ($default, string $name) => Forms\Components\Toggle::make($name)
                            ->label(__('admin.homepage.' . $name)))->values()->all()
                    ),
                ])
                ->collapsible(),
            Forms\Components\Tabs::make('homepage_sections')
                ->tabs($tabs)
                ->persistTabInQueryString()
                ->columnSpanFull(),
        ])->statePath('data');
    }

    /** Pictures and other non-text settings shown above the texts of a section. */
    protected function sectionExtras(string $key): array
    {
        $upload = fn (string $name) => Forms\Components\FileUpload::make($name)
            ->disk('public')
            ->directory('homepage')
            ->image()
            ->imageEditor()
            ->maxSize(5120);

        return match ($key) {
            'hero' => [
                Forms\Components\Placeholder::make('hero_hint')->hiddenLabel()->content(new HtmlString(
                    e(admin_t('The big pictures/videos at the top of the homepage are managed under Hero Slider.')) . ' <a class="text-primary-600 underline" href="' . \App\Filament\Resources\HeroSliderResource::getUrl() . '">' . e(admin_t('Open Hero Slider')) . '</a>'
                )),
            ],
            'about' => [
                Forms\Components\Grid::make(['default' => 1, 'md' => 3])->schema([
                    $upload('about_image')->label(admin_t('About picture'))->helperText(admin_t('Shown next to the about text.')),
                    Forms\Components\TextInput::make('stat1_number')->label(admin_t('Number of statistic 1'))->maxLength(20),
                    Forms\Components\TextInput::make('stat2_number')->label(admin_t('Number of statistic 2'))->maxLength(20),
                ]),
            ],
            'products' => [
                $upload('products_images')->label(admin_t('Example pictures'))->multiple()->reorderable()->maxFiles(4)
                    ->helperText(admin_t('Only shown while there are no active products. Products and their pictures come from the Products page.')),
            ],
            'gallery' => [
                $upload('gallery_images')->label(admin_t('Example pictures'))->multiple()->reorderable()->maxFiles(4)
                    ->helperText(admin_t('Only shown while no project is marked "Show on homepage". Project photos come from the Projects page.')),
            ],
            'cta' => [
                Forms\Components\TextInput::make('whatsapp_number')->label(admin_t('WhatsApp number'))->tel()
                    ->helperText(admin_t('Number used by the WhatsApp button, with country code, e.g. +31612345678.')),
            ],
            default => [],
        };
    }

    protected function sectionIcon(string $key): string
    {
        return [
            'hero' => 'heroicon-o-photo', 'about' => 'heroicon-o-information-circle', 'products' => 'heroicon-o-cube',
            'steps' => 'heroicon-o-list-bullet', 'gallery' => 'heroicon-o-rectangle-group', 'testimonials' => 'heroicon-o-chat-bubble-left-right',
            'reviews' => 'heroicon-o-star', 'social' => 'heroicon-o-share', 'cta' => 'heroicon-o-megaphone',
        ][$key] ?? 'heroicon-o-document-text';
    }

    protected function fieldLabel(string $name): string
    {
        $labels = [
            'tagline' => admin_t('Tagline'), 'title' => admin_t('Title'), 'desc' => admin_t('Description'), 'discover' => admin_t('Button text'), 'tag' => admin_t('Tagline'),
            'default_title' => admin_t('Title'), 'default_desc' => admin_t('Description'), 'text_1' => admin_t('Text 1'), 'text_2' => admin_t('Text 2'), 'text_3' => admin_t('Text 3'),
            'countries' => admin_t('Statistic 1 text'), 'designs' => admin_t('Statistic 2 text'), 'more' => admin_t('Button text'), 'selling' => admin_t('Badge text'),
            'quote_button' => admin_t('Quote button'), 'whatsapp_button' => admin_t('WhatsApp button'),
        ];
        if (preg_match('/^step(\d)_(title|text)$/', $name, $m)) {
            return admin_t('Step') . ' ' . $m[1] . ' – ' . admin_t($m[2] === 'title' ? 'Title' : 'Text');
        }
        foreach ($labels as $suffix => $label) {
            if (str_ends_with($name, $suffix)) {
                return admin_t($label);
            }
        }

        return admin_t(ucfirst(str_replace('_', ' ', $name)));
    }

    public function save(): void
    {
        $data = $this->form->getState();
        // an empty value removes the setting (the column does not accept NULL)
        $put = fn (string $name, mixed $value) => $value === null
            ? Setting::where('group', 'homepage')->where('name', $name)->delete()
            : Setting::set('homepage', $name, $value);

        foreach (array_keys(Homepage::textFields()) as $name) {
            $values = [];
            foreach (Homepage::LOCALES as $locale) {
                $value = trim((string) ($data[$name][$locale] ?? ''));
                // keep only real changes, so unchanged texts follow the translations
                if ($value !== '' && $value !== Homepage::defaultText($name, $locale)) {
                    $values[$locale] = $value;
                }
            }
            $put($name, $values ?: null);
        }
        foreach (array_keys(Homepage::TOGGLES) as $name) {
            Setting::set('homepage', $name, (bool) ($data[$name] ?? false));
        }
        foreach (['about_image', 'stat1_number', 'stat2_number', 'whatsapp_number'] as $name) {
            $put($name, filled($data[$name] ?? null) ? $data[$name] : null);
        }
        foreach (['products_images', 'gallery_images'] as $name) {
            $put($name, array_values(array_filter((array) ($data[$name] ?? []))) ?: null);
        }

        Homepage::flush();
        Notification::make()->title(__('admin.homepage.saved'))->success()->send();
    }
}
