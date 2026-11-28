<?php

namespace App\Filament\Pages;

use App\Mail\TemplatedMail;
use App\Models\EmailTemplate;
use App\Models\Setting;
use App\Support\EmailTemplates as Templates;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

/** Content of every email the site sends (per language) + branding and sender. */
class EmailTemplates extends Page implements HasTable
{
    use InteractsWithTable;

    public static function getNavigationLabel(): string
    {
        return admin_t('Email Templates');
    }

    public function getTitle(): string
    {
        return admin_t('Email Templates');
    }

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static string $view = 'filament.pages.email-templates';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('System');
    }
    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    public function mount(): void
    {
        // one row per known email, so every email shows up in the list
        $existing = EmailTemplate::pluck('key')->all();
        foreach (array_diff(Templates::keys(), $existing) as $key) {
            EmailTemplate::create(['key' => $key, 'is_active' => true]);
        }

        $this->form->fill([
            'logo_path' => Setting::get('email_templates', 'logo_path', 'front/images/logo-white.png'),
            'primary_color' => Setting::get('email_templates', 'primary_color', '#1b405e'),
            'from_name' => Setting::get('email_templates', 'from_name', 'AZ Aluminium'),
            'from_address' => Setting::get('email_templates', 'from_address', 'info@azaluminium.com'),
            'footer' => collect(Templates::LOCALES)->mapWithKeys(fn (string $locale) => [
                $locale => Setting::get('email_templates', 'footer_' . $locale, ''),
            ])->all(),
        ]);
    }

    // ─── Branding & sender ───────────────────────────────────────────────

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(admin_t('Branding'))
                ->description(admin_t('Logo and colour used at the top of every email.'))
                ->schema([
                    Forms\Components\TextInput::make('logo_path')
                        ->label(admin_t('Logo Path'))
                        ->helperText(admin_t('Relative to the public/ directory, e.g. front/images/logo-white.png')),
                    Forms\Components\ColorPicker::make('primary_color')
                        ->label(admin_t('Primary Color'))
                        ->default('#1b405e'),
                ])->columns(2),
            Forms\Components\Section::make(admin_t('Sender'))
                ->description(admin_t('Name and address the emails are sent from.'))
                ->schema([
                    Forms\Components\TextInput::make('from_name')->label(admin_t('Sender name')),
                    Forms\Components\TextInput::make('from_address')->label(admin_t('Sender email'))->email(),
                ])->columns(2),
            Forms\Components\Section::make(admin_t('Footer'))
                ->description(admin_t('Extra text at the bottom of every email.'))
                ->schema([
                    \App\Filament\Support\Translatable::tabs('email_footer', fn (string $locale) => [
                        Forms\Components\Textarea::make("footer.$locale")
                            ->label(admin_t('Footer text') . ' (' . strtoupper($locale) . ')')
                            ->rows(3),
                    ]),
                ]),
        ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $locale => $v) {
                    Setting::set('email_templates', "{$key}_{$locale}", $v ?? '');
                }
            } else {
                Setting::set('email_templates', $key, $value ?? '');
            }
        }

        Notification::make()->title(__('admin.settings.saved'))->success()->send();
    }

    // ─── Email list ──────────────────────────────────────────────────────

    public function table(Table $table): Table
    {
        $order = collect(Templates::keys())->map(fn ($k) => "'" . $k . "'")->implode(',');

        return $table
            ->query(EmailTemplate::query()->whereIn('key', Templates::keys())->orderByRaw("FIELD(`key`, $order)"))
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->label(admin_t('Email'))
                    ->formatStateUsing(fn (string $state) => Templates::name($state))
                    ->description(fn (EmailTemplate $record) => Templates::description($record->key))
                    ->weight('semibold')
                    ->wrap()
                    ->searchable(query: fn ($query, string $search) => $query->whereIn('key', collect(Templates::keys())
                        ->filter(fn ($k) => str_contains(mb_strtolower(Templates::name($k) . ' ' . Templates::description($k)), mb_strtolower($search)))
                        ->all())),
                Tables\Columns\TextColumn::make('audience')
                    ->label(admin_t('Sent to'))
                    ->state(fn (EmailTemplate $record) => Templates::isStaff($record->key) ? admin_t('Staff') : admin_t('Customer'))
                    ->badge()
                    ->color(fn (EmailTemplate $record) => Templates::isStaff($record->key) ? 'gray' : 'info'),
                Tables\Columns\TextColumn::make('subject_preview')
                    ->label(admin_t('Subject'))
                    ->state(fn (EmailTemplate $record) => Templates::content($record->key, \App\Filament\Support\Translatable::mainLocale(), $record)['subject'])
                    ->limit(55)
                    ->color('gray')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('customized')
                    ->label(admin_t('Customised'))
                    ->state(fn (EmailTemplate $record) => $record->customizedLocales() ? array_map('strtoupper', $record->customizedLocales()) : [admin_t('Default text')])
                    ->badge()
                    ->color(fn (EmailTemplate $record) => $record->customizedLocales() ? 'success' : 'gray'),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(admin_t('Active'))
                    ->disabled(fn (EmailTemplate $record) => in_array($record->key, Templates::ALWAYS_ON, true))
                    ->tooltip(fn (EmailTemplate $record) => in_array($record->key, Templates::ALWAYS_ON, true) ? admin_t('This email is always sent.') : null),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label(admin_t('Last change'))
                    ->since()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('audience')
                    ->label(admin_t('Sent to'))
                    ->options(['customer' => admin_t('Customer'), 'staff' => admin_t('Staff')])
                    ->query(fn ($query, array $data) => match ($data['value'] ?? null) {
                        'staff' => $query->where('key', 'like', 'staff\_%'),
                        'customer' => $query->where('key', 'not like', 'staff\_%'),
                        default => $query,
                    }),
                Tables\Filters\TernaryFilter::make('is_active')->label(admin_t('Active')),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label(admin_t('Preview'))
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->modalHeading(fn (EmailTemplate $record) => Templates::name($record->key))
                    ->modalWidth('5xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(admin_t('Close'))
                    ->modalContent(fn (EmailTemplate $record) => view('filament.email-templates.preview', [
                        'previews' => $this->previews($record),
                    ])),
                Tables\Actions\EditAction::make()
                    ->slideOver()
                    ->modalWidth('4xl')
                    ->modalHeading(fn (EmailTemplate $record) => Templates::name($record->key))
                    ->modalDescription(fn (EmailTemplate $record) => Templates::description($record->key))
                    ->form(fn (EmailTemplate $record) => $this->templateForm($record))
                    ->fillForm(fn (EmailTemplate $record) => $this->fillTemplate($record))
                    ->using(fn (EmailTemplate $record, array $data) => $this->saveTemplate($record, $data))
                    ->successNotificationTitle(admin_t('Email template saved')),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('sendTest')
                        ->label(admin_t('Send test email'))
                        ->icon('heroicon-o-paper-airplane')
                        ->form([
                            Forms\Components\TextInput::make('email')
                                ->label(admin_t('Send to'))
                                ->email()
                                ->required()
                                ->default(fn () => auth()->user()?->email),
                            Forms\Components\Select::make('locale')
                                ->label(admin_t('Language'))
                                ->options(\App\Filament\Support\Translatable::LOCALES)
                                ->default(\App\Filament\Support\Translatable::mainLocale())
                                ->required(),
                        ])
                        ->action(function (EmailTemplate $record, array $data) {
                            try {
                                Mail::to($data['email'])->locale($data['locale'])
                                    ->send(new TemplatedMail($record->key, Templates::sampleVars($record->key), url('/')));
                                Notification::make()->title(admin_t('Test email sent'))->body($data['email'])->success()->send();
                            } catch (\Throwable $e) {
                                Notification::make()->title(admin_t('The email could not be sent'))->body($e->getMessage())->danger()->send();
                            }
                        }),
                    Tables\Actions\Action::make('reset')
                        ->label(admin_t('Restore default text'))
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalDescription(admin_t('Your changes to this email in all languages will be removed.'))
                        ->visible(fn (EmailTemplate $record) => (bool) $record->customizedLocales())
                        ->action(function (EmailTemplate $record) {
                            $record->update(['subject' => null, 'body' => null, 'button' => null]);
                            Notification::make()->title(admin_t('Default text restored'))->success()->send();
                        }),
                ]),
            ])
            ->recordAction('edit')
            ->paginated(false)
            ->emptyStateHeading(admin_t('No emails found'));
    }

    protected function templateForm(EmailTemplate $record): array
    {
        $chips = collect(Templates::placeholders($record->key))
            ->map(fn (string $ph) => '<span title="' . e(__("email_templates.placeholders.$ph")) . '" style="display:inline-block;margin:0 6px 6px 0;padding:2px 8px;border-radius:6px;font-family:monospace;font-size:12px;'
                . (in_array($ph, Templates::BLOCKS, true) ? 'background:#fef3c7;color:#92400e;' : 'background:#e0f2fe;color:#075985;') . '">{' . $ph . '}</span>'
                . '<span style="font-size:12px;color:#6b7280;margin-inline-end:14px;">' . e(__("email_templates.placeholders.$ph")) . '</span>')
            ->implode('');

        return [
            Forms\Components\Toggle::make('is_active')
                ->label(admin_t('Send this email'))
                ->helperText(admin_t('Switch off to stop sending this email (notifications in the panel keep working).'))
                ->hidden(in_array($record->key, Templates::ALWAYS_ON, true)),
            Forms\Components\Section::make(admin_t('Placeholders'))
                ->description(admin_t('Type these codes in the subject or text; they are replaced with the real values. Yellow codes insert a ready-made block.'))
                ->collapsible()
                ->compact()
                ->schema([
                    Forms\Components\Placeholder::make('placeholders')->hiddenLabel()->content(new HtmlString($chips)),
                ]),
            \App\Filament\Support\Translatable::tabs('email_template_' . $record->key, fn (string $locale) => [
                Forms\Components\TextInput::make("subject.$locale")
                    ->label(admin_t('Subject') . ' (' . strtoupper($locale) . ')')
                    ->required()
                    ->maxLength(255),
                Forms\Components\MarkdownEditor::make("body.$locale")
                    ->label(admin_t('Email text') . ' (' . strtoupper($locale) . ')')
                    ->helperText(admin_t('Markdown: # heading, **bold**, *italic*, - list. Leave an empty line between paragraphs.'))
                    ->toolbarButtons(['heading', 'bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo'])
                    ->required(),
                Forms\Components\TextInput::make("button.$locale")
                    ->label(admin_t('Button text') . ' (' . strtoupper($locale) . ')')
                    ->helperText(admin_t('Leave empty to hide the button.'))
                    ->maxLength(80)
                    ->hidden($record->key === 'custom_message'),
            ]),
        ];
    }

    /** The form shows the text that is sent today (custom text, else the default). */
    protected function fillTemplate(EmailTemplate $record): array
    {
        $data = ['is_active' => $record->is_active, 'subject' => [], 'body' => [], 'button' => []];
        foreach (Templates::LOCALES as $locale) {
            foreach (Templates::content($record->key, $locale, $record) as $field => $value) {
                $data[$field][$locale] = $value;
            }
        }

        return $data;
    }

    /** Only differences from the default text are stored, so improved defaults still reach untouched emails. */
    protected function saveTemplate(EmailTemplate $record, array $data): EmailTemplate
    {
        $values = ['subject' => [], 'body' => [], 'button' => []];
        foreach (Templates::LOCALES as $locale) {
            $defaults = Templates::defaults($record->key, $locale);
            foreach ($values as $field => $_) {
                $value = trim(str_replace("\r\n", "\n", (string) ($data[$field][$locale] ?? '')));
                if ($value !== '' && $value !== trim($defaults[$field])) {
                    $values[$field][$locale] = $value;
                }
            }
        }

        $record->update([
            'subject' => $values['subject'] ?: null,
            'body' => $values['body'] ?: null,
            'button' => $values['button'] ?: null,
            'is_active' => in_array($record->key, Templates::ALWAYS_ON, true) ? true : (bool) ($data['is_active'] ?? true),
        ]);

        return $record;
    }

    /** Rendered email per language, with example data. */
    protected function previews(EmailTemplate $record): array
    {
        $vars = Templates::sampleVars($record->key);

        return collect(Templates::LOCALES)->mapWithKeys(function (string $locale) use ($record, $vars) {
            $mail = Templates::render($record->key, $vars, $locale, Templates::content($record->key, $locale, $record));

            return [$locale => ['subject' => $mail['subject'], 'html' => Templates::renderHtml($mail, url('/'))]];
        })->all();
    }
}
