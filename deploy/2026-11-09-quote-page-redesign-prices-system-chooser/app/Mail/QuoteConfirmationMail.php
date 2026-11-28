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

/** "We received your quote request" — template quote_received. */
class QuoteConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Quote $quote,
    ) {}

    public function rendered(): array
    {
        return EmailTemplates::render('quote_received', EmailTemplates::quoteVars($this->quote, $this->quote->customerSeesPrices() ? [] : [
            // the customer configured without prices: no totals in the confirmation
            'total' => '',
            'quote_details' => fn () => EmailTemplates::block('quote-details', ['quote' => $this->quote, 'hideTotal' => true]),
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
        return new Content(
            markdown: 'emails.templated',
            with: EmailTemplates::viewData($this->rendered(), route('customer.login')),
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
