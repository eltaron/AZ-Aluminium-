<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Start payment for an invoice. Records a pending payment and redirects
     * to the configured payment gateway (when available).
     */
    public function start(Request $request, Invoice $invoice)
    {
        $customer = Customer::find(session('customer_id'));
        abort_unless($customer, 403);
        abort_unless($invoice->customer_id === $customer->id, 403);

        if (! $invoice->isPayable()) {
            return redirect()
                ->route('customer.invoices')
                ->with('error', __('frontend.customer.invoices.already_paid'));
        }

        $amount = $invoice->remainingAmount();

        $payment = app(InvoiceService::class)->recordPayment(
            $invoice,
            $amount,
            'online',
            reference: 'PGW-' . strtoupper(\Illuminate\Support\Str::random(10)),
            notes: 'Online payment initiated by customer.',
            status: 'pending',
        );

        \App\Models\CustomerEvent::record('payment_started', $customer, ['ref' => $invoice->invoice_number, 'total' => \App\Support\EmailTemplates::money($amount)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\InvoiceResource::class, $invoice));

        $gatewayUrl = config('services.payment_gateway.url', '');

        if ($gatewayUrl !== '') {
            $callback = urlencode(config('services.payment_gateway.callback', url('/payment/callback')));
            $redirect = $gatewayUrl
                . (str_contains($gatewayUrl, '?') ? '&' : '?')
                . "reference={$payment->reference}&amount={$amount}&callback={$callback}";

            return redirect()->away($redirect);
        }

        return redirect()
            ->route('customer.invoices')
            ->with('info', __('frontend.customer.invoices.gateway_pending'));
    }

    /**
     * Payment gateway callback (stub — wire provider-specific handling here).
     */
    public function callback(Request $request)
    {
        $reference = $request->input('reference');
        $status = mb_strtolower((string) $request->input('status', 'pending'));

        $payment = $reference
            ? \App\Models\Payment::where('reference', $reference)->with('invoice')->first()
            : null;

        if ($payment && in_array($status, ['paid', 'success', 'completed'], true)) {
            $payment->update(['status' => 'paid', 'paid_at' => now()]);
            if ($payment->invoice) {
                app(InvoiceService::class)->syncPaidAmount($payment->invoice->fresh());
            }
        } elseif ($payment && in_array($status, ['failed', 'cancelled', 'refunded'], true)) {
            $payment->update(['status' => $status]);
        }

        return redirect()
            ->route('customer.invoices')
            ->with('info', __('frontend.customer.invoices.gateway_returned'));
    }
}