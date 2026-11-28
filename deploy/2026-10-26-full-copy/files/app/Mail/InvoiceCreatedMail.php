<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Support\EmailBranding;
use App\Support\EmailTemplates;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InvoiceCreatedMail extends Mailable
{
    public function __construct(
        public Invoice $invoice,
    ) {}

    public function rendered(): array
    {
        return EmailTemplates::render('invoice_created', EmailTemplates::invoiceVars($this->invoice), $this->locale ?? app()->getLocale());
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
            with: EmailTemplates::viewData($this->rendered(), route('customer.invoices')),
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => app(InvoiceService::class)->generateInvoicePdf($this->invoice),
                "invoice-{$this->invoice->invoice_number}.pdf",
                'application/pdf',
            ),
        ];
    }
}
