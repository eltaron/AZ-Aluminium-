<?php

namespace App\Mail;

use App\Support\EmailBranding;
use App\Support\EmailTemplates;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Any email template with ready values (used for one-off emails and test sends). */
class TemplatedMail extends Mailable
{
    public function __construct(
        public string $templateKey,
        public array $vars = [],
        public ?string $url = null,
        public ?array $content = null,
    ) {}

    public function rendered(): array
    {
        return EmailTemplates::render($this->templateKey, $this->vars, $this->locale ?? app()->getLocale(), $this->content);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(EmailBranding::fromAddress(), EmailBranding::fromName()),
            subject: $this->rendered()['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.templated',
            with: EmailTemplates::viewData($this->rendered(), $this->url),
        );
    }
}
