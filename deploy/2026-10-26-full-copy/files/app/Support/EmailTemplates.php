<?php

namespace App\Support;

use App\Models\EmailTemplate;
use Carbon\Carbon;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Schema;

/**
 * Every email the site sends is built from a template: subject, Markdown body
 * and button label per language. Defaults live in lang/{locale}/email_templates.php,
 * admins override them on the "Email Templates" page (email_templates table).
 *
 * Placeholders are written as {name}. Text values are HTML-escaped; "blocks"
 * (quote_details, configuration, ...) are ready-made HTML snippets. A line whose
 * placeholder is empty is dropped, so optional details disappear cleanly.
 */
class EmailTemplates
{
    public const LOCALES = ['en', 'nl', 'ar', 'de', 'fr', 'tr'];

    /** key => placeholders it understands (the common ones are always available). */
    public const TEMPLATES = [
        // customer emails
        'quote_received' => ['customer_name', 'quote_number', 'quote_date', 'total', 'quote_details', 'configuration', 'next_steps'],
        'quote_sent' => ['customer_name', 'quote_number', 'quote_date', 'valid_until', 'total', 'quote_details'],
        'quote_active' => ['customer_name', 'quote_number', 'valid_until', 'total', 'message', 'quote_details'],
        'quote_under_review' => ['customer_name', 'quote_number', 'total', 'message', 'quote_details'],
        'quote_in_execution' => ['customer_name', 'quote_number', 'total', 'message', 'quote_details'],
        'quote_completed' => ['customer_name', 'quote_number', 'total', 'message', 'quote_details'],
        'quote_rejected' => ['customer_name', 'quote_number', 'total', 'message', 'alternatives', 'quote_details'],
        'invoice_created' => ['customer_name', 'invoice_number', 'issue_date', 'due_date', 'total', 'invoice_details'],
        'appointment_scheduled' => ['name', 'customer_name', 'appointment_type', 'appointment_date', 'location', 'team_message'],
        'password_reset' => ['name', 'expire_minutes'],
        'custom_message' => ['customer_name', 'subject', 'message', 'order_number'],
        // staff emails
        'staff_quote_status' => ['name', 'customer_name', 'quote_number', 'old_status', 'new_status', 'total'],
        'staff_order_status' => ['name', 'customer_name', 'order_number', 'old_status', 'new_status'],
        'staff_appointment_reminder' => ['name', 'customer_name', 'appointment_type', 'appointment_date', 'location'],
        'staff_contact_message' => ['sender_name', 'sender_email', 'sender_phone', 'message_subject', 'message'],
        'staff_pdf_submission' => ['form_type', 'user_name', 'user_email', 'submitted_at'],
        'staff_ticket_assigned' => ['name', 'ticket_title', 'priority', 'status'],
        'staff_alert' => ['title', 'message'],
    ];

    public const COMMON = ['site_name', 'contact_email', 'contact_phone'];

    /** Placeholders whose value is an HTML snippet rather than plain text. */
    public const BLOCKS = ['quote_details', 'configuration', 'next_steps', 'alternatives', 'invoice_details', 'team_message'];

    /** Emails that must always go out (they are the only way to deliver the content). */
    public const ALWAYS_ON = ['password_reset', 'custom_message'];

    public static function keys(): array
    {
        return array_keys(self::TEMPLATES);
    }

    public static function isStaff(string $key): bool
    {
        return str_starts_with($key, 'staff_');
    }

    public static function name(string $key): string
    {
        return __("email_templates.names.$key");
    }

    public static function description(string $key): string
    {
        return __("email_templates.descriptions.$key");
    }

    public static function placeholders(string $key): array
    {
        return array_merge(self::TEMPLATES[$key] ?? [], self::COMMON);
    }

    /** Built-in text for one language. */
    public static function defaults(string $key, string $locale): array
    {
        $t = trans("email_templates.templates.$key", [], $locale);
        if (! is_array($t)) {
            $t = trans("email_templates.templates.$key", [], 'en');
        }

        return [
            'subject' => (string) ($t['subject'] ?? ''),
            'body' => (string) ($t['body'] ?? ''),
            'button' => (string) ($t['button'] ?? ''),
        ];
    }

    public static function record(string $key): ?EmailTemplate
    {
        static $hasTable = null;
        $hasTable ??= Schema::hasTable('email_templates');

        return $hasTable ? EmailTemplate::where('key', $key)->first() : null;
    }

    /** Effective text for one language: the admin's override, else the default. */
    public static function content(string $key, string $locale, ?EmailTemplate $record = null): array
    {
        $record ??= self::record($key);
        $defaults = self::defaults($key, $locale);

        return collect($defaults)->map(function (string $default, string $field) use ($record, $locale) {
            $custom = $record?->{$field}[$locale] ?? null;

            return filled($custom) ? (string) $custom : $default;
        })->all();
    }

    public static function isActive(string $key): bool
    {
        if (in_array($key, self::ALWAYS_ON, true)) {
            return true;
        }

        return self::record($key)?->is_active ?? true;
    }

    /** Drop the mail channel when the admin switched this email off. */
    public static function channels(string $key, array $channels): array
    {
        return self::isActive($key) ? $channels : array_values(array_diff($channels, ['mail']));
    }

    public static function localeFor(mixed $notifiable): string
    {
        $locale = null;
        if ($notifiable instanceof \Illuminate\Contracts\Translation\HasLocalePreference) {
            $locale = $notifiable->preferredLocale();
        }
        $locale ??= $notifiable->language ?? null;

        return in_array($locale, self::LOCALES, true) ? $locale : app()->getLocale();
    }

    /**
     * Fill a template. $vars values may be strings, numbers, dates or closures
     * (evaluated in the email's language, only when the placeholder is used).
     *
     * @return array{subject: string, body: string, button: string, locale: string}
     */
    public static function render(string $key, array $vars = [], ?string $locale = null, ?array $content = null): array
    {
        $locale = in_array($locale, self::LOCALES, true) ? $locale : app()->getLocale();

        return self::inLocale($locale, function () use ($key, $vars, $locale, $content) {
            $content ??= self::content($key, $locale);
            $vars += [
                'site_name' => EmailBranding::siteName(),
                'contact_email' => EmailBranding::contactEmail(),
                'contact_phone' => EmailBranding::contactPhone(),
            ];
            // known placeholders that were not supplied count as empty
            $vars += array_fill_keys(self::placeholders($key), '');
            $used = implode("\n", $content);

            $plain = [];
            $html = [];
            foreach ($vars as $name => $value) {
                if (! str_contains($used, '{' . $name . '}')) {
                    continue;
                }
                $value = self::stringify($value instanceof \Closure ? $value() : $value, $locale);
                $plain['{' . $name . '}'] = trim(strip_tags($value));
                $html['{' . $name . '}'] = in_array($name, self::BLOCKS, true)
                    ? self::compactHtml($value)
                    : nl2br(e($value), false);
            }

            // Lines that only make sense with a value (e.g. "**Location:** {location}") vanish when it is empty.
            $empty = array_keys(array_filter($plain, fn (string $v) => $v === ''));
            $lines = array_filter(
                preg_split('/\r\n|\n|\r/', $content['body']),
                fn (string $line) => ! collect($empty)->contains(fn (string $ph) => str_contains($line, $ph)),
            );
            $body = preg_replace("/\n{3,}/", "\n\n", strtr(implode("\n", $lines), $html));

            return [
                'subject' => trim(preg_replace('/\s+/', ' ', strtr($content['subject'], $plain))),
                'body' => trim($body),
                'button' => trim(strtr($content['button'], $plain)),
                'locale' => $locale,
            ];
        });
    }

    /** Notification mail built from a template (with branding and language). */
    public static function mailMessage(string $key, array $vars, ?string $url, mixed $notifiable): MailMessage
    {
        $locale = self::localeFor($notifiable);
        $mail = self::render($key, $vars, $locale);

        return (new MailMessage)
            ->from(EmailBranding::fromAddress(), EmailBranding::fromName())
            ->subject($mail['subject'])
            ->markdown('emails.templated', self::viewData($mail, $url));
    }

    public static function viewData(array $mail, ?string $url): array
    {
        return [
            'body' => $mail['body'],
            'button' => $mail['button'],
            'url' => $url,
        ];
    }

    /** Full HTML of an email, for the admin preview and tests. */
    public static function renderHtml(array $mail, ?string $url = null): string
    {
        return self::inLocale($mail['locale'], fn () => (string) app(\Illuminate\Mail\Markdown::class)
            ->render('emails.templated', self::viewData($mail, $url)));
    }

    // ─── Placeholder values shared by several emails ───────────────────────

    public static function customerName(mixed $customer): \Closure
    {
        return fn () => $customer?->contact_name ?: ($customer?->company_name ?: __('email.common.valued_customer'));
    }

    public static function quoteVars(\App\Models\Quote $quote, array $extra = []): array
    {
        return $extra + [
            'customer_name' => self::customerName($quote->customer),
            'quote_number' => $quote->quote_number,
            'quote_date' => fn () => self::date($quote->quote_date ?? $quote->created_at),
            'valid_until' => fn () => self::date($quote->valid_until),
            'total' => self::money($quote->total),
            'quote_details' => fn () => self::block('quote-details', ['quote' => $quote]),
            'configuration' => fn () => self::block('configuration', ['quote' => $quote]),
            'next_steps' => fn () => self::block('next-steps'),
        ];
    }

    public static function invoiceVars(\App\Models\Invoice $invoice): array
    {
        return [
            'customer_name' => self::customerName($invoice->customer),
            'invoice_number' => $invoice->invoice_number,
            'issue_date' => fn () => self::date($invoice->issue_date),
            'due_date' => fn () => self::date($invoice->due_date),
            'total' => self::money($invoice->total),
            'invoice_details' => fn () => self::block('invoice-details', ['invoice' => $invoice]),
        ];
    }

    public static function appointmentVars(\App\Models\Appointment $appointment, mixed $recipient = null): array
    {
        return [
            'name' => $recipient instanceof \App\Models\Customer ? self::customerName($recipient) : ($recipient->name ?? ''),
            'customer_name' => self::customerName($appointment->customer),
            'appointment_type' => fn () => self::appointmentType($appointment->type),
            'appointment_date' => fn () => self::date($appointment->scheduled_at, true),
            'location' => $appointment->location,
            'team_message' => fn () => self::block('note', ['title' => __('email_templates.team_message'), 'text' => $appointment->customer_message]),
        ];
    }

    /** Example values for the admin preview / test email (real records when available). */
    public static function sampleVars(string $key): array
    {
        $vars = [
            'customer_name' => 'Jan de Vries',
            'name' => 'Jan de Vries',
            'quote_number' => 'S03135',
            'quote_date' => fn () => self::date(now()),
            'valid_until' => fn () => self::date(now()->addDays(30)),
            'total' => self::money(12450.5),
            'message' => 'This is an example message written by your team.',
            'alternatives' => fn () => self::block('note', ['title' => __('email.quote_lifecycle.alternatives'), 'text' => 'Polycarbonate roof instead of glass (−€ 950)']),
            'invoice_number' => 'INV-2026-0042',
            'issue_date' => fn () => self::date(now()),
            'due_date' => fn () => self::date(now()->addDays(14)),
            'appointment_type' => fn () => self::appointmentType('survey'),
            'appointment_date' => fn () => self::date(now()->addDays(3)->setTime(10, 0), true),
            'location' => 'Dorpsstraat 1, Nijmegen',
            'team_message' => fn () => self::block('note', ['title' => __('email_templates.team_message'), 'text' => 'Please make sure the garden is accessible.']),
            'expire_minutes' => 60,
            'subject' => 'Your order',
            'order_number' => 'SO-2026-0007',
            'old_status' => fn () => self::status('sent'),
            'new_status' => fn () => self::status('accepted'),
            'sender_name' => 'Jan de Vries',
            'sender_email' => 'jan@example.com',
            'sender_phone' => '+31 6 12345678',
            'message_subject' => 'Question about a veranda',
            'form_type' => 'Measurement form',
            'user_name' => 'Jan de Vries',
            'user_email' => 'jan@example.com',
            'submitted_at' => fn () => self::date(now(), true),
            'ticket_title' => 'Leaking gutter',
            'priority' => fn () => self::status('high'),
            'status' => fn () => self::status('open'),
            'title' => 'New quote request S03135',
        ];

        if ($quote = \App\Models\Quote::whereNotNull('configurator_data')->latest('id')->first()) {
            $vars = self::quoteVars($quote) + $vars;
        }
        if ($invoice = \App\Models\Invoice::latest('id')->first()) {
            $invoiceVars = self::invoiceVars($invoice);
            $vars = $key === 'invoice_created'
                ? $invoiceVars + $vars
                : array_merge($vars, array_intersect_key($invoiceVars, array_flip(['invoice_number', 'issue_date', 'due_date', 'invoice_details'])));
        }

        return $vars;
    }

    /** Link to a record in the admin panel (view page, else edit page, else the list). */
    public static function adminUrl(string $resource, mixed $record = null): string
    {
        try {
            $pages = $resource::getPages();
            foreach (['view', 'edit'] as $page) {
                if ($record && isset($pages[$page])) {
                    return $resource::getUrl($page, ['record' => $record]);
                }
            }

            return $resource::getUrl('index');
        } catch (\Throwable $e) {
            return url('/admin');
        }
    }

    public static function block(string $view, array $data = []): string
    {
        return view('emails.blocks.' . $view, $data)->render();
    }

    public static function money(mixed $amount): string
    {
        return '€ ' . number_format((float) $amount, 2, ',', '.');
    }

    public static function status(?string $status): string
    {
        if (! $status) {
            return '';
        }
        $label = __("email_templates.statuses.$status");

        return $label === "email_templates.statuses.$status" ? ucfirst(str_replace('_', ' ', $status)) : $label;
    }

    public static function appointmentType(?string $type): string
    {
        if (! $type) {
            return '';
        }
        $label = __("email_templates.appointment_types.$type");

        return $label === "email_templates.appointment_types.$type" ? str_replace('_', ' ', $type) : $label;
    }

    public static function date(mixed $date, bool $withTime = false): string
    {
        if (blank($date)) {
            return '';
        }
        $carbon = Carbon::parse($date)->locale(app()->getLocale());

        return $withTime ? $carbon->translatedFormat('j F Y, H:i') : $carbon->translatedFormat('j F Y');
    }

    public static function inLocale(string $locale, callable $callback): mixed
    {
        $original = app()->getLocale();
        app()->setLocale($locale);
        try {
            return $callback();
        } finally {
            app()->setLocale($original);
        }
    }

    private static function stringify(mixed $value, string $locale): string
    {
        if ($value instanceof \DateTimeInterface) {
            return self::date($value);
        }
        if (is_array($value)) {
            return $value[$locale] ?? (string) (reset($value) ?: '');
        }

        return (string) ($value ?? '');
    }

    /** Markdown treats blank lines / indentation inside HTML as text, so keep blocks on one line. */
    private static function compactHtml(string $html): string
    {
        $html = trim(preg_replace('/>\s+</', '><', $html));

        return $html === '' ? '' : preg_replace('/\s*\n\s*/', ' ', $html);
    }
}
