<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerAcceptQuoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_accepts_active_quote(): void
    {
        Mail::fake();
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'customer', 'guard_name' => 'web']);

        $customer = Customer::create([
            'company_name' => 'Repro Co',
            'contact_name' => 'Repro User',
            'email' => 'repro@example.com',
            'status' => 'active',
        ]);

        $user = User::create([
            'name' => 'Repro User',
            'email' => 'repro@example.com',
            'password' => 'secret123',
        ]);
        $user->assignRole('customer');

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'status' => 'active',
            'subtotal' => 1000.00,
            'total' => 1000.00,
            'created_by' => $user->id,
        ]);
        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Aluminum Window',
            'quantity' => 2,
            'unit_price' => 500.00,
            'subtotal' => 1000.00,
        ]);

        $this->withSession(['customer_id' => $customer->id])
            ->post(route('customer.quotes.accept', $quote), ['terms_accepted' => true])
            ->assertOk();

        $quote->refresh();
        $this->assertSame('completed', $quote->status);
        $this->assertDatabaseHas('orders', ['quote_id' => $quote->id, 'customer_id' => $customer->id]);
    }

    public function test_customer_cannot_accept_non_active_quote(): void
    {
        Mail::fake();
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'customer', 'guard_name' => 'web']);

        $customer = Customer::create([
            'company_name' => 'Repro Co',
            'contact_name' => 'Repro User',
            'email' => 'repro2@example.com',
            'status' => 'active',
        ]);

        $user = User::create([
            'name' => 'Repro User',
            'email' => 'repro2@example.com',
            'password' => 'secret123',
        ]);
        $user->assignRole('customer');

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'status' => 'sent',
            'subtotal' => 500.00,
            'total' => 500.00,
            'created_by' => $user->id,
        ]);

        $this->withSession(['customer_id' => $customer->id])
            ->post(route('customer.quotes.accept', $quote))
            ->assertStatus(422);

        $quote->refresh();
        $this->assertSame('sent', $quote->status);
        $this->assertDatabaseMissing('orders', ['quote_id' => $quote->id]);
    }
}