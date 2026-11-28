<?php

namespace App\Mail;

use App\Models\Quote;
use App\Support\EmailBranding;
use App\Support\EmailTemplates;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** The quotation itself (PDF attached) — template quote_sent. */
class QuoteSentMail extends Mailable
{
    public function __construct(
        public Quote $quote,
        public ?string $pdf = null,
    ) {}

    public function rendered(): array
    {
        return EmailTemplates::render('quote_sent', EmailTemplates::quoteVars($this->quote), $this->locale ?? app()->getLocale());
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
            with: EmailTemplates::viewData($this->rendered(), route('quote.view', ['token' => encrypt($this->quote->id)])),
        );
    }

    public function attachments(): array
    {
        if ($this->pdf === null) {
            return [];
        }

        return [
            Attachment::fromData(fn () => $this->pdf, \App\Support\QuotePdf::filename($this->quote))->withMime('application/pdf'),
        ];
    }
}
