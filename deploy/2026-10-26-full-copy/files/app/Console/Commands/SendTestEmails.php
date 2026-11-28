<?php

namespace App\Console\Commands;

use App\Mail\InvoiceCreatedMail;
use App\Mail\QuoteConfirmationMail;
use App\Mail\QuoteLifecycleMail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Services\InvoiceService;
use App\Services\QuoteService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestEmails extends Command
{
    protected $signature = 'app:send-test-emails {--email=eltaroon1082000@gmail.com} {--locales=nl,en,de,fr,tr,ar} {--dry-run : Render instead of sending}';

    protected $description = 'Send every branded email type (all locales) to a test address';

    public function handle(): int
    {
        $email = $this->option('email');
        $locales = explode(',', $this->option('locales'));
        $dryRun = (bool) $this->option('dry-run');

        foreach ($locales as $locale) {
            if (!in_array($locale, ['en', 'ar', 'nl', 'de', 'fr', 'tr'], true)) {
                $this->warn("Skipping unknown locale: {$locale}");
                continue;
            }
            try {
                $this->sendLocaleBatch($email, $locale, $dryRun);
                $this->info("[" . ($dryRun ? 'render' : 'send') . "] {$locale} batch done");
            } catch (\Throwable $e) {
                $this->error("[{$locale}] " . $e->getMessage());
            }
        }

        return self::SUCCESS;
    }

    private function sendMailable(string $email, string $locale, bool $dryRun, string $label, $mailable): void
    {
        if ($dryRun) {
            $html = $mailable->locale($locale)->render();
            $this->info("  [{$label}|{$locale}] " . strlen($html) . ' bytes rendered');
        } else {
            Mail::to($email)->locale($locale)->send($mailable);
            $this->info("  [{$label}|{$locale}] sent");
        }
    }

    private function sendLocaleBatch(string $email, string $locale, bool $dryRun): void
    {
        $customer = Customer::findOrCreateWithDedup([
            'email' => $email,
            'contact_name' => 'Test Customer',
            'company_name' => 'Test Company BV',
            'phone' => '+31 6 1234 5678',
            'address' => 'Teststraat 1',
            'city' => 'Amsterdam',
            'country' => 'NL',
            'postal_code' => '1011 AB',
            'language' => $locale,
        ]);

        $configuratorData = [
            'width' => 6.0,
            'depth' => 4.0,
            'area' => 24.0,
            'base_price' => 1250.00,
            'options_adjustment' => 50.00,
            'subtotal' => 1300.00,
            'vat' => 273.00,
            'total' => 1573.00,
            'selections' => [
                'roof' => [
                    'group_name' => 'Roof Type',
                    'option_name' => 'Glass - Clear',
                    'price_adjustment' => 50.00,
                    'technical_specs' => [
                        ['label' => 'Material', 'value' => '6mm Tempered Glass'],
                        ['label' => 'Shade', 'value' => 'Clear'],
                    ],
                    'sub_option_name' => 'Premium Coating',
                    'sub_option_price_adjustment' => 25.00,
                    'sub_technical_specs' => [
                        ['label' => 'Coating', 'value' => 'UV Protective'],
                    ],
                ],
                'gutter' => [
                    'group_name' => 'Gutter System',
                    'option_name' => 'Hidden Gutter',
                    'price_adjustment' => 150.00,
                    'technical_specs' => [],
                    'sub_option_name' => null,
                    'sub_option_price_adjustment' => null,
                    'sub_technical_specs' => [],
                ],
            ],
        ];

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'status' => 'pending',
            'configurator_data' => $configuratorData,
            'subtotal' => 1300.00,
            'total' => 1573.00,
            'valid_until' => now()->addDays(30),
        ]);

        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Custom Veranda',
            'description' => 'Veranda 6.0m × 4.0m — Roof: Glass (Premium Coating), Gutter: Hidden',
            'quantity' => 1,
            'unit_price' => 1300.00,
            'subtotal' => 1300.00,
            'options' => $configuratorData,
        ]);

        $ref = $quote->quote_number;

        $this->sendMailable($email, $locale, $dryRun, 'quote-confirmation', new QuoteConfirmationMail($quote));

        app()->setLocale($locale);
        if ($dryRun) {
            $this->info('  [quote|' . $locale . '] ' . strlen(view('emails.quote', ['quote' => $quote])->render()) . ' bytes rendered');
        } else {
            Mail::send('emails.quote', ['quote' => $quote], function ($message) use ($email, $ref, $quote) {
                $message->to($email)
                    ->from(\App\Support\EmailBranding::fromAddress(), \App\Support\EmailBranding::fromName())
                    ->subject(__('email.quote.subject', ['ref' => $ref]))
                    ->attachData(app(QuoteService::class)->generateQuotePdf($quote), "quote-{$ref}.pdf");
            });
        }

        if ($dryRun) {
            $this->info('  [quote-minimal|' . $locale . '] ' . strlen(view('emails.quote-minimal', ['quoteNumber' => $ref])->render()) . ' bytes rendered');
        } else {
            Mail::send([], [], function ($message) use ($email, $ref) {
                $message->to($email)
                    ->from(\App\Support\EmailBranding::fromAddress(), \App\Support\EmailBranding::fromName())
                    ->subject(__('email.quote_minimal.subject', ['ref' => $ref]) . ' - ' . \App\Support\EmailBranding::siteName())
                    ->html(view('emails.quote-minimal', ['quoteNumber' => $ref])->render());
            });
        }
        app()->setLocale(config('app.locale', 'en'));

        foreach (['active', 'under_review', 'in_execution', 'completed', 'rejected'] as $stage) {
            $this->sendMailable($email, $locale, $dryRun, "lifecycle-{$stage}", new QuoteLifecycleMail(
                $quote,
                $stage,
                $stage === 'rejected' ? 'Reason: site access temporarily unavailable.' : null,
                $stage === 'rejected' ? "Alternative option B; contact us for details." : null,
            ));
        }

        $order = Order::create([
            'quote_id' => $quote->id,
            'customer_id' => $customer->id,
            'status' => 'confirmed',
            'subtotal' => 1300.00,
            'discount' => 0,
            'total' => 1573.00,
            'notes' => 'Test order from send-test-emails',
            'billing_address' => 'Teststraat 1, Amsterdam',
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad((int) Invoice::max('id') + 1, 4, '0', STR_PAD_LEFT),
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'subtotal' => 1300.00,
            'tax_rate' => 21,
            'tax_amount' => 273.00,
            'discount' => 0,
            'total' => 1573.00,
            'paid_amount' => 0,
            'status' => 'pending',
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
        ]);

        $this->sendMailable($email, $locale, $dryRun, 'invoice-created', new InvoiceCreatedMail($invoice));
    }
}