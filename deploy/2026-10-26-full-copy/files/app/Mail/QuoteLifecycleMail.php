<?php

namespace App\Mail;

use App\Models\Quote;
use App\Support\EmailBranding;
use App\Support\EmailTemplates;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteLifecycleMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Quote $quote,
        public string $stage,
        public ?string $message = null,
        public ?string $alternatives = null,
    ) {}

    /** Email template for this lifecycle stage. */
    public function templateKey(): string
    {
        return match ($this->stage) {
            'active' => 'quote_active',
            'under_review' => 'quote_under_review',
            'in_execution' => 'quote_in_execution',
            'completed' => 'quote_completed',
            'rejected' => 'quote_rejected',
            default => 'quote_active',
        };
    }

    public function rendered(): array
    {
        return EmailTemplates::render($this->templateKey(), EmailTemplates::quoteVars($this->quote, [
            'message' => $this->message,
            'alternatives' => fn () => EmailTemplates::block('note', [
                'title' => __('email.quote_lifecycle.alternatives'),
                'text' => $this->alternatives,
            ]),
        ]), $this->locale ?? app()->getLocale());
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
        $url = $this->stage === 'rejected' ? route('contact') : route('customer.login');

        return new Content(
            markdown: 'emails.templated',
            with: EmailTemplates::viewData($this->rendered(), $url),
        );
    }
}
