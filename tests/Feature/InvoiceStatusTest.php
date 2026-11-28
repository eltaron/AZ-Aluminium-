<?php

namespace Tests\Feature;

use App\Filament\Resources\InvoiceResource\Pages\ListInvoices;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InvoiceStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['name' => 'Admin']));
    }

    protected function makeInvoice(string $status): Invoice
    {
        $customer = \App\Models\Customer::create([
            'contact_name' => 'Test',
            'email' => uniqid('test') . '@example.com',
        ]);
        $order = \App\Models\Order::create([
            'order_number' => 'ORD-' . uniqid(),
            'customer_id' => $customer->id,
            'subtotal' => 100,
            'total' => 121,
            'status' => 'confirmed',
        ]);

        return Invoice::create([
            'invoice_number' => 'INV-' . uniqid(),
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'subtotal' => 100,
            'tax_rate' => 21,
            'tax_amount' => 21,
            'discount' => 0,
            'total' => 121,
            'paid_amount' => 0,
            'status' => $status,
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
        ]);
    }

    public static function statusProvider(): array
    {
        return [
            ['draft'],
            ['pending'],
            ['sent'],
            ['partial'],
            ['paid'],
            ['overdue'],
            ['cancelled'],
            ['totally_unknown_status'],
            [''],
        ];
    }

    #[DataProvider('statusProvider')]
    public function test_status_color_never_throws_for_any_state(string $status): void
    {
        $this->assertIsString(Invoice::statusColor($status));
        $this->assertIsString(Invoice::statusLabel($status));
    }

    public function test_status_color_and_label_map_known_values(): void
    {
        $this->assertSame('success', Invoice::statusColor(Invoice::STATUS_PAID));
        $this->assertSame('danger', Invoice::statusColor(Invoice::STATUS_OVERDUE));
        $this->assertSame('gray', Invoice::statusColor(Invoice::STATUS_DRAFT));
        $this->assertSame('Paid', Invoice::statusLabel(Invoice::STATUS_PAID));
        $this->assertSame('Totally_unknown_status', Invoice::statusLabel('totally_unknown_status'));
        $this->assertSame('gray', Invoice::statusColor(null));
    }

    public function test_status_options_include_every_constant(): void
    {
        $options = Invoice::statusOptions();

        foreach (Invoice::STATUSES as $status) {
            $this->assertArrayHasKey($status, $options);
        }
    }

    public function test_is_payable_rejects_terminal_and_draft_states(): void
    {
        $this->assertFalse($this->makeInvoice(Invoice::STATUS_PAID)->isPayable());
        $this->assertFalse($this->makeInvoice(Invoice::STATUS_CANCELLED)->isPayable());
        $this->assertFalse($this->makeInvoice(Invoice::STATUS_DRAFT)->isPayable());
        $this->assertTrue($this->makeInvoice(Invoice::STATUS_PENDING)->isPayable());
        $this->assertTrue($this->makeInvoice(Invoice::STATUS_OVERDUE)->isPayable());
    }

    public function test_invoice_list_renders_with_legacy_draft_status(): void
    {
        $this->makeInvoice(Invoice::STATUS_DRAFT);

        Livewire::test(ListInvoices::class)->assertSuccessful();
    }

    public function test_invoice_list_renders_with_unknown_status(): void
    {
        $this->makeInvoice('legacy_weird_value');

        Livewire::test(ListInvoices::class)->assertSuccessful();
    }
}