<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Mail\InvoiceCreatedMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceService
{
    public function __construct(
        private NotificationService $notificationService,
    ) {}

    /**
     * Create an invoice from an order (the order is created automatically when
     * a customer approves a quote). Idempotent — returns the existing invoice
     * if the order has already been converted.
     */
    public function convertFromOrder(Order $order): Invoice
    {
        if ($order->invoices()->exists()) {
            return $order->invoices()->first();
        }

        $subtotal = (float) $order->subtotal;
        $discount = (float) ($order->discount ?? 0);
        $taxRate = (float) ($order->items->first()?->tax_rate ?? 21.00);
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal - $discount + $taxAmount, 2);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(Invoice::max('id') + 1 ?? 1, 4, '0', STR_PAD_LEFT),
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'discount' => $discount,
            'total' => $total,
            'paid_amount' => 0,
            'status' => 'pending',
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
        ]);

        foreach ($order->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item->description ?? $item->product_name ?? $item->name ?? 'Item',
                'options' => $item->options ?? null,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total' => $item->total ?? ($item->unit_price * $item->quantity),
            ]);
        }

        if ($invoice->customer) {
            $this->notificationService->customerNotice(
                $invoice->customer,
                'Invoice Created',
                "An invoice {$invoice->invoice_number} for {$invoice->total} EUR is now available.",
                'invoice',
                url('/customer/invoices')
            );
        }

        $this->sendInvoiceEmail($invoice);

        return $invoice;
    }

    /**
     * Record a manual or gateway payment against an invoice and re-evaluate
     * the invoice status (paid / partial / pending).
     */
    public function recordPayment(
        Invoice $invoice,
        float $amount,
        string $method = 'cash',
        ?string $reference = null,
        ?Carbon $paidAt = null,
        ?string $notes = null,
        ?User $createdBy = null,
        string $status = 'paid',
    ): Payment {
        $amount = round($amount, 2);
        $paidAt = $paidAt ?? now();

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'method' => $method,
            'status' => $status,
            'reference' => $reference ?? 'PAY-' . strtoupper(Str::random(8)),
            'paid_at' => $status === 'paid' ? $paidAt : null,
            'notes' => $notes,
            'created_by' => $createdBy?->id,
        ]);

        if ($status !== 'paid') {
            return $payment;
        }

        $newPaidAmount = round((float) $invoice->paid_amount + $amount, 2);
        $data = ['paid_amount' => $newPaidAmount];

        if ($newPaidAmount >= (float) $invoice->total) {
            $data['paid_amount'] = $invoice->total;
            $data['status'] = 'paid';
            $data['paid_at'] = $invoice->paid_at ?? $paidAt;
        } else {
            $data['status'] = 'partial';
        }

        $invoice->update($data);

        return $payment->fresh();
    }

    public function generateInvoicePdf(Invoice $invoice): string
    {
        $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);
        return $pdf->output();
    }

    /**
     * Send the invoice (PDF attached) to the customer's email address.
     * Failures are logged, never thrown.
     */
    public function sendInvoiceEmail(Invoice $invoice): void
    {
        if (!$invoice->customer || !$invoice->customer->email || !\App\Support\EmailTemplates::isActive('invoice_created')) {
            return;
        }

        try {
            Mail::to($invoice->customer->email, $invoice->customer->contact_name ?? 'Customer')
                ->locale($invoice->customer->language ?: app()->getLocale())
                ->send(new InvoiceCreatedMail($invoice));
        } catch (\Exception $e) {
            \Log::error('Failed to send invoice email: ' . $e->getMessage());
        }
    }

    /**
     * Re-sum all successful payments and update the invoice paid_amount / status.
     */
    public function syncPaidAmount(Invoice $invoice): void
    {
        $paid = (float) $invoice->payments()->where('status', 'paid')->sum('amount');
        $total = (float) $invoice->total;

        $data = ['paid_amount' => round(min($paid, $total), 2)];

        if ($paid >= $total) {
            $data['status'] = 'paid';
            $data['paid_at'] = $invoice->paid_at ?? now();
        } elseif ($paid > 0) {
            $data['status'] = 'partial';
        } else {
            $data['status'] = 'pending';
            $data['paid_at'] = null;
        }

        $invoice->update($data);
    }
}