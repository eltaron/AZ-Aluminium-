<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Mail\InvoiceCreatedMail;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InvoiceLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private Customer $customer;
    private Order $order;
    private InvoiceService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $this->service = app(InvoiceService::class);

        $this->customer = Customer::create([
            'company_name' => 'Invoice Co',
            'contact_name' => 'Invoice User',
            'email' => 'invoice@example.com',
            'status' => 'active',
        ]);

        $this->order = Order::create([
            'customer_id' => $this->customer->id,
            'status' => 'confirmed',
            'subtotal' => 1000.00,
            'discount' => 0,
            'total' => 1210.00,
        ]);

        OrderItem::create([
            'order_id' => $this->order->id,
            'product_name' => 'Aluminum Door',
            'quantity' => 2,
            'unit_price' => 500.00,
            'tax_rate' => 21.00,
            'total' => 1210.00,
        ]);
    }

    // ─── CONVERT ORDER → INVOICE ─────────────────────────────────

    public function test_convert_from_order_creates_invoice(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        $this->assertNotNull($invoice->id);
        $this->assertSame($this->order->id, $invoice->order_id);
        $this->assertSame($this->customer->id, $invoice->customer_id);
        $this->assertSame('pending', $invoice->status);
        $this->assertSame('1000.00', $invoice->subtotal);
        $this->assertSame('21.00', $invoice->tax_rate);
        $this->assertSame('210.00', $invoice->tax_amount);
        $this->assertSame('1210.00', $invoice->total);
        $this->assertNotNull($invoice->invoice_number);
        $this->assertDatabaseHas('invoices', [
            'order_id' => $this->order->id,
            'customer_id' => $this->customer->id,
            'status' => 'pending',
        ]);
    }

    public function test_convert_from_order_creates_invoice_items(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        $items = InvoiceItem::where('invoice_id', $invoice->id)->get();
        $this->assertCount(1, $items);
        $this->assertSame('Aluminum Door', $items->first()->description);
        $this->assertSame(2, $items->first()->quantity);
        $this->assertSame('500.00', $items->first()->unit_price);
    }

    public function test_convert_from_order_is_idempotent(): void
    {
        $first = $this->service->convertFromOrder($this->order);
        $second = $this->service->convertFromOrder($this->order);

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, Invoice::where('order_id', $this->order->id)->count());
    }

    public function test_convert_from_order_sends_invoice_email(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        Mail::assertSent(InvoiceCreatedMail::class, function (InvoiceCreatedMail $mail) use ($invoice) {
            return $mail->hasTo('invoice@example.com')
                && $mail->invoice->is($invoice);
        });
    }

    // ─── RECORD PAYMENTS ─────────────────────────────────────────

    public function test_record_full_payment_marks_invoice_paid(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        $payment = $this->service->recordPayment($invoice, 1210.00, 'cash');

        $this->assertSame('paid', $payment->status);
        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertSame('1210.00', $invoice->paid_amount);
        $this->assertTrue($invoice->isFullyPaid());
        $this->assertEquals(0, $invoice->remainingAmount());
    }

    public function test_record_partial_payment_marks_invoice_partial(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        $this->service->recordPayment($invoice, 500.00, 'cash');

        $invoice->refresh();
        $this->assertSame('partial', $invoice->status);
        $this->assertSame('500.00', $invoice->paid_amount);
        $this->assertFalse($invoice->isFullyPaid());
    }

    public function test_record_multiple_partial_payments_accumulate(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        $this->service->recordPayment($invoice, 300.00, 'cash');
        $this->service->recordPayment($invoice, 300.00, 'cash');
        $this->service->recordPayment($invoice, 610.00, 'cash');

        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertSame('1210.00', $invoice->paid_amount);
        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'amount' => 300.00,
        ]);
    }

    public function test_record_payment_stores_payment_record(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret123']);
        $admin->assignRole('admin');

        $payment = $this->service->recordPayment($invoice, 200.00, 'bank_transfer', 'TRX-123', null, 'down payment', $admin);

        $this->assertSame('paid', $payment->status);
        $this->assertSame('bank_transfer', $payment->method);
        $this->assertSame('TRX-123', $payment->reference);
        $this->assertSame($admin->id, $payment->created_by);
    }

    // ─── SYNC PAID AMOUNT ────────────────────────────────────────

    public function test_sync_paid_amount_after_gateway_callback(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 1210.00,
            'method' => 'online',
            'status' => 'pending',
        ]);

        $this->service->syncPaidAmount($invoice->fresh());
        $invoice->refresh();
        $this->assertSame('pending', $invoice->status);
        $this->assertSame('0.00', $invoice->paid_amount);

        Payment::where('invoice_id', $invoice->id)->update(['status' => 'paid']);
        $this->service->syncPaidAmount($invoice->fresh());
        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertSame('1210.00', $invoice->paid_amount);
    }

    // ─── CUSTOMER PAY FLOW ───────────────────────────────────────

    public function test_customer_pay_creates_pending_payment_and_redirects_to_gateway(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        config(['services.payment_gateway.url' => 'https://gateway.example.com/pay']);

        $response = $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('customer.invoices.pay', $invoice))
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'method' => 'online',
            'status' => 'pending',
        ]);

        $payment = Payment::where('invoice_id', $invoice->id)->first();
        $this->assertStringStartsWith('https://gateway.example.com/pay', $response->headers->get('Location'));
        $this->assertStringContainsString($payment->reference, $response->headers->get('Location'));
    }

    public function test_customer_pay_redirects_back_when_gateway_not_configured(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        config(['services.payment_gateway.url' => '']);

        $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('customer.invoices.pay', $invoice))
            ->assertRedirect(route('customer.invoices'));
    }

    public function test_customer_cannot_pay_another_customers_invoice(): void
    {
        $other = Customer::create([
            'company_name' => 'Other Co',
            'contact_name' => 'Other User',
            'email' => 'other@example.com',
        ]);

        $invoice = $this->service->convertFromOrder($this->order);

        $this->withSession(['customer_id' => $other->id])
            ->get(route('customer.invoices.pay', $invoice))
            ->assertForbidden();
    }

    public function test_paid_invoice_cannot_be_paid_again(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        $this->service->recordPayment($invoice, 1210.00, 'cash');

        $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('customer.invoices.pay', $invoice))
            ->assertRedirect(route('customer.invoices'));
    }

    // ─── CALLBACK ────────────────────────────────────────────────

    public function test_callback_marks_pending_payment_paid(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);

        $invoice = $invoice->fresh();
        $payment = $this->service->recordPayment(
            $invoice,
            1210.00,
            'online',
            reference: 'PGW-REF1',
            notes: 'Online payment initiated by customer.',
            status: 'pending',
        );

        $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('payment.callback', ['reference' => 'PGW-REF1', 'status' => 'paid']))
            ->assertRedirect(route('customer.invoices'));

        $payment->refresh();
        $this->assertSame('paid', $payment->status);

        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertSame('1210.00', $invoice->paid_amount);
    }

    // ─── CUSTOMER VISIBILITY GATE ────────────────────────────────

    public function test_invoices_page_lists_viewable_invoices(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        $invoice->update(['customer_can_view_details' => true]);

        $response = $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('customer.invoices'))
            ->assertOk()
            ->assertSee($invoice->invoice_number);
    }

    public function test_invoices_page_shows_vat_and_download_for_hidden_details(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        $invoice->update(['customer_can_view_details' => false]);

        $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('customer.invoices'))
            ->assertOk()
            ->assertSee('21.0%')
            ->assertSee('pdfUrl');
    }

    public function test_invoice_pdf_download_allowed_for_owner_when_details_hidden(): void
    {
        $invoice = $this->service->convertFromOrder($this->order);
        $invoice->update(['customer_can_view_details' => false]);

        $this->withSession(['customer_id' => $this->customer->id])
            ->get(route('customer.invoices.pdf', $invoice))
            ->assertOk();
    }

    public function test_invoice_pdf_download_forbidden_for_other_customer(): void
    {
        $other = Customer::create([
            'company_name' => 'Other Co',
            'contact_name' => 'Other User',
            'email' => 'other@example.com',
        ]);

        $invoice = $this->service->convertFromOrder($this->order);

        $this->withSession(['customer_id' => $other->id])
            ->get(route('customer.invoices.pdf', $invoice))
            ->assertForbidden();
    }
}