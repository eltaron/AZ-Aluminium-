<?php
namespace App\Filament\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class Settings extends Page
{
    public static function getNavigationLabel(): string
    {
        return admin_t('Settings');
    }

    public function getTitle(): string
    {
        return admin_t('Settings');
    }

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.settings';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('System');
    }
    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    protected function loadLocaleValue(string $group, string $name, mixed $default = ''): array
    {
        $raw = Setting::get($group, $name, $default);
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            return ['en' => $raw];
        }
        return ['en' => $raw];
    }

    public function mount(): void
    {
        $this->form->fill($this->notificationSettings() + [
            'site_name' => $this->loadLocaleValue('general', 'site_name', 'AZ Aluminium'),
            'site_email' => Setting::get('general', 'site_email', ''),
            'site_phone' => Setting::get('general', 'site_phone', ''),
            'site_address' => $this->loadLocaleValue('general', 'site_address', ''),
            'working_hours' => $this->loadLocaleValue('general', 'working_hours', 'Mon–Fri: 08:00–18:00, Sat: 09:00–15:00'),
            'tax_rate_default' => Setting::get('general', 'tax_rate_default', 21),
            'currency' => Setting::get('general', 'currency', 'EUR'),
            'quote_valid_days' => Setting::get('general', 'quote_valid_days', 30),
            'quotes_company_website' => Setting::get('quotes', 'company_website', ''),
            'quotes_company_vat' => Setting::get('quotes', 'company_vat', ''),
            'quotes_company_kvk' => Setting::get('quotes', 'company_kvk', ''),
            'quotes_company_iban' => Setting::get('quotes', 'company_iban', ''),
            'quotes_terms_url' => Setting::get('quotes', 'terms_url', ''),
            'quotes_number_prefix' => Setting::get('quotes', 'number_prefix', 'S'),
            'quotes_number_next' => Setting::get('quotes', 'number_next', 1),
            'quotes_default_payment_terms' => Setting::get('quotes', 'default_payment_terms', 'immediate'),
            'whatsapp_number' => Setting::get('whatsapp', 'business_number', ''),
            'whatsapp_api_key' => Setting::get('whatsapp', 'api_key', ''),
            'email_imap_host' => Setting::get('email', 'imap_host', ''),
            'email_imap_port' => Setting::get('email', 'imap_port', '993'),
            'email_imap_username' => Setting::get('email', 'imap_username', ''),
            'email_imap_password' => Setting::get('email', 'imap_password', ''),
            'email_smtp_host' => Setting::get('email', 'smtp_host', ''),
            'email_smtp_port' => Setting::get('email', 'smtp_port', '587'),
            'email_smtp_username' => Setting::get('email', 'smtp_username', ''),
            'email_smtp_password' => Setting::get('email', 'smtp_password', ''),
            'google_calendar_id' => Setting::get('google', 'calendar_id', ''),
            'google_api_key' => Setting::get('google', 'api_key', ''),
            'google_place_id' => Setting::get('google', 'place_id', ''),
            'google_reviews_api_key' => Setting::get('google', 'reviews_api_key', ''),
            'facebook_page_id' => Setting::get('facebook', 'page_id', ''),
            'facebook_access_token' => Setting::get('facebook', 'access_token', ''),
            'instagram_business_id' => Setting::get('instagram', 'business_id', ''),
            'trustpilot_business_unit_id' => Setting::get('trustpilot', 'business_unit_id', ''),
            'trustpilot_api_key' => Setting::get('trustpilot', 'api_key', ''),
            'trustpilot_template_id' => Setting::get('trustpilot', 'template_id', '53aa8912dec7e10d38f59f36'),
            'trustpilot_locale' => Setting::get('trustpilot', 'locale', 'en-GB'),
            'trustpilot_profile_url' => Setting::get('trustpilot', 'profile_url', ''),
            'social_facebook' => Setting::get('social', 'facebook', '#'),
            'social_instagram' => Setting::get('social', 'instagram', '#'),
            'social_linkedin' => Setting::get('social', 'linkedin', '#'),
            'social_youtube' => Setting::get('social', 'youtube', '#'),
            'footer_about' => $this->loadLocaleValue('footer', 'about', ''),
            'footer_resources_title' => $this->loadLocaleValue('footer', 'resources_title', ''),
            'footer_support_title' => $this->loadLocaleValue('footer', 'support_title', ''),
            'footer_office_title' => $this->loadLocaleValue('footer', 'office_title', ''),
            'footer_copyright' => $this->loadLocaleValue('footer', 'copyright', ''),
            'footer_show_resources' => Setting::get('footer', 'show_resources', true),
            'footer_show_support' => Setting::get('footer', 'show_support', true),
            'footer_show_office' => Setting::get('footer', 'show_office', true),
            'footer_show_iso' => Setting::get('footer', 'show_iso', true),
            'footer_show_ce' => Setting::get('footer', 'show_ce', true),
            'footer_show_eu' => Setting::get('footer', 'show_eu', true),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Settings')->tabs([
                Forms\Components\Tabs\Tab::make(admin_t('General'))->schema([
                    Forms\Components\Tabs::make('locale_translations')
                        ->tabs(function () {
                            $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                            return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                                ->schema([
                                    Forms\Components\TextInput::make("site_name.$locale")
                                        ->label(admin_t('Site Name') . ' (' . strtoupper($locale) . ')')
                                        ->required($locale === 'en'),
                                    Forms\Components\Textarea::make("site_address.$locale")
                                        ->label(admin_t('Address') . ' (' . strtoupper($locale) . ')'),
                                    Forms\Components\TextInput::make("working_hours.$locale")
                                        ->label(admin_t('Working Hours') . ' (' . strtoupper($locale) . ')'),
                                ]), array_keys($localeLabels), $localeLabels);
                        })
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('site_email')->email(),
                    Forms\Components\TextInput::make('site_phone'),
                    Forms\Components\Select::make('tax_rate_default')->options([10.5 => '10.5%', 19 => '19%', 21 => '21%']),
                    Forms\Components\Select::make('currency')->options(['EUR' => 'EUR', 'USD' => 'USD', 'GBP' => 'GBP']),
                    Forms\Components\TextInput::make('quote_valid_days')->numeric()->suffix('days'),
                ])->columns(2),
                Forms\Components\Tabs\Tab::make(admin_t('Quotes'))->schema([
                    Forms\Components\Section::make(admin_t('Company details on the quotation PDF'))->schema([
                        Forms\Components\TextInput::make('quotes_company_website')->label(admin_t('Website'))->placeholder('azaluminium.nl'),
                        Forms\Components\TextInput::make('quotes_company_vat')->label(admin_t('VAT number (BTW)')),
                        Forms\Components\TextInput::make('quotes_company_kvk')->label(admin_t('Chamber of Commerce (KVK)')),
                        Forms\Components\TextInput::make('quotes_company_iban')->label(admin_t('IBAN')),
                        Forms\Components\TextInput::make('quotes_terms_url')->label(admin_t('Terms & Conditions link'))->url()->columnSpanFull(),
                    ])->columns(2),
                    Forms\Components\Section::make(admin_t('Numbering & defaults'))->schema([
                        Forms\Components\TextInput::make('quotes_number_prefix')->label(admin_t('Number prefix'))->required()->maxLength(5),
                        Forms\Components\TextInput::make('quotes_number_next')->label(admin_t('Next number'))->numeric()->minValue(1)
                            ->helperText(admin_t('E.g. 3136 to continue after S03135. Numbers never go back below existing quotes.')),
                        Forms\Components\Select::make('quotes_default_payment_terms')->label(admin_t('Default payment terms'))
                            ->options(fn () => \App\Filament\Resources\QuoteResource::paymentTermOptions()),
                    ])->columns(3),
                ]),
                Forms\Components\Tabs\Tab::make(admin_t('Notifications'))->icon('heroicon-o-bell')->schema([
                    Forms\Components\Section::make(admin_t('Customer activity'))
                        ->description(admin_t('Choose which customer steps appear in the notifications of the admins (bell icon). Every step is also shown on the dashboard.'))
                        ->schema([
                            Forms\Components\Grid::make(['default' => 1, 'md' => 2, 'xl' => 3])->schema(
                                collect(\App\Models\CustomerEvent::EVENTS)->map(fn (array $event, string $key) => Forms\Components\Toggle::make('notify_event_' . $key)
                                    ->label(admin_t($event[0])))->values()->all()
                            ),
                        ]),
                    Forms\Components\Section::make(admin_t('E-mail'))->schema([
                        Forms\Components\Toggle::make('notify_email')
                            ->label(admin_t('Also send these notifications by e-mail'))
                            ->helperText(admin_t('Uses the "System alert" e-mail template.')),
                    ]),
                ]),
                Forms\Components\Tabs\Tab::make(admin_t('Social Links'))->schema([
                    Forms\Components\TextInput::make('social_facebook')->prefixIcon('heroicon-o-link')->label(admin_t('Facebook URL')),
                    Forms\Components\TextInput::make('social_instagram')->prefixIcon('heroicon-o-link')->label(admin_t('Instagram URL')),
                    Forms\Components\TextInput::make('social_linkedin')->prefixIcon('heroicon-o-link')->label(admin_t('LinkedIn URL')),
                    Forms\Components\TextInput::make('social_youtube')->prefixIcon('heroicon-o-link')->label(admin_t('YouTube URL')),
                ])->columns(2),
                Forms\Components\Tabs\Tab::make(admin_t('WhatsApp'))->schema([
                    Forms\Components\TextInput::make('whatsapp_number'),
                    Forms\Components\TextInput::make('whatsapp_api_key')->password()->revealable(),
                ]),
                Forms\Components\Tabs\Tab::make(admin_t('Email'))->schema([
                    Forms\Components\TextInput::make('email_imap_host'),
                    Forms\Components\TextInput::make('email_imap_port')->numeric(),
                    Forms\Components\TextInput::make('email_imap_username'),
                    Forms\Components\TextInput::make('email_imap_password')->password()->revealable(),
                    Forms\Components\TextInput::make('email_smtp_host'),
                    Forms\Components\TextInput::make('email_smtp_port')->numeric(),
                    Forms\Components\TextInput::make('email_smtp_username'),
                    Forms\Components\TextInput::make('email_smtp_password')->password()->revealable(),
                ]),
                Forms\Components\Tabs\Tab::make(admin_t('Google'))->schema([
                    Forms\Components\TextInput::make('google_calendar_id'),
                    Forms\Components\TextInput::make('google_api_key')->password()->revealable(),
                    Forms\Components\Section::make(__('admin.settings.tab_reviews'))->schema([
                        Forms\Components\TextInput::make('google_place_id')->label(__('admin.settings.google_place_id')),
                        Forms\Components\TextInput::make('google_reviews_api_key')
                            ->password()
                            ->revealable()
                            ->label(__('admin.settings.google_reviews_api_key'))
                            ->helperText(__('admin.settings.google_reviews_hint')),
                    ]),
                ]),
                Forms\Components\Tabs\Tab::make(admin_t('Facebook'))->schema([
                    Forms\Components\TextInput::make('facebook_page_id'),
                    Forms\Components\TextInput::make('facebook_access_token')->password()->revealable(),
                    Forms\Components\TextInput::make('instagram_business_id')
                        ->label(__('admin.settings.instagram_business_id'))
                        ->helperText(__('admin.settings.instagram_business_hint')),
                ]),
                Forms\Components\Tabs\Tab::make(admin_t('Trustpilot'))->schema([
                    Forms\Components\TextInput::make('trustpilot_business_unit_id')
                        ->label(__('admin.settings.trustpilot_business_unit_id')),
                    Forms\Components\TextInput::make('trustpilot_api_key')
                        ->password()
                        ->revealable()
                        ->label(__('admin.settings.trustpilot_api_key'))
                        ->helperText(__('admin.settings.trustpilot_api_key_hint')),
                    Forms\Components\TextInput::make('trustpilot_template_id')
                        ->label(__('admin.settings.trustpilot_template_id'))
                        ->default('53aa8912dec7e10d38f59f36'),
                    Forms\Components\TextInput::make('trustpilot_locale')
                        ->label(__('admin.settings.trustpilot_locale'))
                        ->default('en-GB'),
                    Forms\Components\TextInput::make('trustpilot_profile_url')
                        ->url()
                        ->label(__('admin.settings.trustpilot_profile_url')),
                    Forms\Components\Placeholder::make('trustpilot_hint')
                        ->content(__('admin.settings.trustpilot_reviews_hint')),
                ]),
                Forms\Components\Tabs\Tab::make(__('admin.settings.tab_footer'))->schema([
                    Forms\Components\Tabs::make('footer_locale_translations')
                        ->tabs(function () {
                            $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];
                            return array_map(fn ($locale, $label) => Forms\Components\Tabs\Tab::make($label)
                                ->schema([
                                    Forms\Components\Textarea::make("footer_about.$locale")
                                        ->label(__('admin.footer.footer_about') . ' (' . strtoupper($locale) . ')'),
                                    Forms\Components\TextInput::make("footer_resources_title.$locale")
                                        ->label(__('admin.footer.resources_title') . ' (' . strtoupper($locale) . ')'),
                                    Forms\Components\TextInput::make("footer_support_title.$locale")
                                        ->label(__('admin.footer.support_title') . ' (' . strtoupper($locale) . ')'),
                                    Forms\Components\TextInput::make("footer_office_title.$locale")
                                        ->label(__('admin.footer.office_title') . ' (' . strtoupper($locale) . ')'),
                                    Forms\Components\TextInput::make("footer_copyright.$locale")
                                        ->label(__('admin.footer.copyright') . ' (' . strtoupper($locale) . ')'),
                                ]), array_keys($localeLabels), $localeLabels);
                        })
                        ->columnSpanFull(),
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\Toggle::make('footer_show_resources')->label(__('admin.footer.show_resources')),
                        Forms\Components\Toggle::make('footer_show_support')->label(__('admin.footer.show_support')),
                        Forms\Components\Toggle::make('footer_show_office')->label(__('admin.footer.show_office')),
                        Forms\Components\Toggle::make('footer_show_iso')->label(__('admin.footer.show_iso')),
                        Forms\Components\Toggle::make('footer_show_ce')->label(__('admin.footer.show_ce')),
                        Forms\Components\Toggle::make('footer_show_eu')->label(__('admin.footer.show_eu')),
                    ]),
                ]),
            ])->columnSpanFull(),
        ])->statePath('data');
    }

    /** Notification switches (every customer step is on by default, e-mail off). */
    protected function notificationSettings(): array
    {
        $values = ['notify_email' => \App\Models\CustomerEvent::emailEnabled()];
        foreach (array_keys(\App\Models\CustomerEvent::EVENTS) as $key) {
            $values['notify_event_' . $key] = \App\Models\CustomerEvent::enabled($key);
        }

        return $values;
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $map = [
            'site_name' => ['general', 'site_name'],
            'site_email' => ['general', 'site_email'],
            'site_phone' => ['general', 'site_phone'],
            'site_address' => ['general', 'site_address'],
            'working_hours' => ['general', 'working_hours'],
            'tax_rate_default' => ['general', 'tax_rate_default'],
            'currency' => ['general', 'currency'],
            'quote_valid_days' => ['general', 'quote_valid_days'],
            'quotes_company_website' => ['quotes', 'company_website'],
            'quotes_company_vat' => ['quotes', 'company_vat'],
            'quotes_company_kvk' => ['quotes', 'company_kvk'],
            'quotes_company_iban' => ['quotes', 'company_iban'],
            'quotes_terms_url' => ['quotes', 'terms_url'],
            'quotes_number_prefix' => ['quotes', 'number_prefix'],
            'quotes_number_next' => ['quotes', 'number_next'],
            'quotes_default_payment_terms' => ['quotes', 'default_payment_terms'],
            'whatsapp_number' => ['whatsapp', 'business_number'],
            'whatsapp_api_key' => ['whatsapp', 'api_key'],
            'email_imap_host' => ['email', 'imap_host'],
            'email_imap_port' => ['email', 'imap_port'],
            'email_imap_username' => ['email', 'imap_username'],
            'email_imap_password' => ['email', 'imap_password'],
            'email_smtp_host' => ['email', 'smtp_host'],
            'email_smtp_port' => ['email', 'smtp_port'],
            'email_smtp_username' => ['email', 'smtp_username'],
            'email_smtp_password' => ['email', 'smtp_password'],
            'google_calendar_id' => ['google', 'calendar_id'],
            'google_api_key' => ['google', 'api_key'],
            'google_place_id' => ['google', 'place_id'],
            'google_reviews_api_key' => ['google', 'reviews_api_key'],
            'facebook_page_id' => ['facebook', 'page_id'],
            'facebook_access_token' => ['facebook', 'access_token'],
            'instagram_business_id' => ['instagram', 'business_id'],
            'trustpilot_business_unit_id' => ['trustpilot', 'business_unit_id'],
            'trustpilot_api_key' => ['trustpilot', 'api_key'],
            'trustpilot_template_id' => ['trustpilot', 'template_id'],
            'trustpilot_locale' => ['trustpilot', 'locale'],
            'trustpilot_profile_url' => ['trustpilot', 'profile_url'],
            'social_facebook' => ['social', 'facebook'],
            'social_instagram' => ['social', 'instagram'],
            'social_linkedin' => ['social', 'linkedin'],
            'social_youtube' => ['social', 'youtube'],
            'footer_about' => ['footer', 'about'],
            'footer_resources_title' => ['footer', 'resources_title'],
            'footer_support_title' => ['footer', 'support_title'],
            'footer_office_title' => ['footer', 'office_title'],
            'footer_copyright' => ['footer', 'copyright'],
            'footer_show_resources' => ['footer', 'show_resources'],
            'footer_show_support' => ['footer', 'show_support'],
            'footer_show_office' => ['footer', 'show_office'],
            'footer_show_iso' => ['footer', 'show_iso'],
            'footer_show_ce' => ['footer', 'show_ce'],
            'footer_show_eu' => ['footer', 'show_eu'],
        ];
        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'notify_')) {
                Setting::set('notifications', $key === 'notify_email' ? 'email' : substr($key, strlen('notify_')), (bool) $value);
                continue;
            }
            if (isset($map[$key])) {
                Setting::set($map[$key][0], $map[$key][1], is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : ($value ?? ''));
            }
        }
        $this->sendSuccessNotification();
    }

    protected function sendSuccessNotification(): void
    {
        \Filament\Notifications\Notification::make()->title(__('admin.settings.saved'))->success()->send();
    }
}
