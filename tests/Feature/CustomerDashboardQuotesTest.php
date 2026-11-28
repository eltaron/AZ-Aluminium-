<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Project;
use App\Models\Quote;
use App\Models\QuoteItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerDashboardQuotesTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): Customer
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $customer = Customer::create([
            'email' => 'dash-quotes@example.com',
            'contact_name' => 'Dash User',
            'company_name' => 'Dash Co',
            'status' => 'customer',
        ]);
        session()->put('customer_id', $customer->id);
        return $customer;
    }

    public function test_dashboard_renders_with_quote_banner(): void
    {
        $customer = $this->customer();
        Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-2026-0001',
            'status' => 'active',
            'subtotal' => 1250.00,
            'total' => 1500.00,
            'valid_until' => now()->addDays(14),
        ]);

        $this->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Q-2026-0001', false);
    }

    public function test_dashboard_renders_without_quote(): void
    {
        $this->customer();

        $this->get(route('customer.dashboard'))->assertOk();
    }

    public function test_quotes_page_renders_active_and_expired_tabs(): void
    {
        $customer = $this->customer();

        $active = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-2026-0002',
            'status' => 'active',
            'subtotal' => 800.00,
            'total' => 900.00,
            'valid_until' => now()->addDays(10),
        ]);
        QuoteItem::create([
            'quote_id' => $active->id,
            'product_name' => 'Aluminium Frame',
            'sku' => 'AF-100',
            'description' => 'Test product',
            'quantity' => 2,
            'unit_price' => 400.00,
            'subtotal' => 800.00,
        ]);

        $expired = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-2026-0003',
            'status' => 'pending',
            'subtotal' => 500.00,
            'total' => 600.00,
            'valid_until' => now()->subDays(3),
        ]);

        $this->get(route('customer.quotes'))
            ->assertOk()
            ->assertSee('quotesContainerActive', false)
            ->assertSee('quotesContainerExpired', false)
            ->assertSee('Q-2026-0002', false)
            ->assertSee('Q-2026-0003', false);
    }

    public function test_quotes_page_hides_price_for_expired_quote(): void
    {
        $customer = $this->customer();

        $expired = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-2026-0004',
            'status' => 'pending',
            'subtotal' => 500.00,
            'total' => 600.00,
            'valid_until' => now()->subDays(5),
        ]);

        $this->withSession(['customer_id' => $customer->id])
            ->get(route('customer.quotes'))
            ->assertOk()
            ->assertSee('price-hidden', false)
            ->assertSee('showPrice', false);
    }

    public function test_quotes_page_includes_item_selections_and_specs(): void
    {
        $customer = $this->customer();

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-2026-0006',
            'status' => 'active',
            'subtotal' => 800.00,
            'total' => 900.00,
            'valid_until' => now()->addDays(10),
        ]);

        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Custom Veranda',
            'quantity' => 1,
            'unit_price' => 800.00,
            'subtotal' => 800.00,
            'options' => [
                'selections' => [
                    'gutter' => [
                        'group_name' => 'Gutter',
                        'option_name' => 'Standard Gutter',
                        'technical_specs' => [
                            ['label' => 'Material', 'value' => 'Aluminium 6063', 'show_in_pdf' => true],
                        ],
                    ],
                ],
            ],
        ]);

        $this->get(route('customer.quotes'))
            ->assertOk()
            ->assertSee('Standard Gutter')
            ->assertSee('Aluminium 6063');
    }

    public function test_dashboard_translation_keys_resolve_in_all_locales(): void
    {
        $viewKeys = [
            'frontend.customer.dashboard.quote_issued',
            'frontend.customer.dashboard.valid_until',
            'frontend.customer.dashboard.review_accept',
            'frontend.customer.dashboard.view_project',
            'frontend.customer.dashboard.view_details',
            'frontend.customer.dashboard.recent_projects',
            'frontend.customer.dashboard.no_projects',
            'frontend.customer.dashboard.no_projects_desc',
        ];
        $quoteKeys = [
            'frontend.customer.quotes.tab_active',
            'frontend.customer.quotes.tab_expired',
            'frontend.customer.quotes.terms_agree',
            'frontend.customer.quotes.terms_link',
            'frontend.customer.quotes.accept_note',
            'frontend.customer.quotes.price_hidden',
            'frontend.customer.quotes.no_preview',
        ];

        foreach (['en', 'nl', 'ar', 'de', 'fr', 'tr'] as $locale) {
            app()->setLocale($locale);
            foreach (array_merge($viewKeys, $quoteKeys) as $key) {
                $translated = trans($key);
                $this->assertNotSame(
                    $key,
                    $translated,
                    "Translation key [$key] is missing in locale [$locale]."
                );
            }
        }
    }

    public function test_quotes_accept_endpoint_returns_success(): void
    {
        $customer = $this->customer();
        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-2026-0005',
            'status' => 'active',
            'subtotal' => 800.00,
            'total' => 900.00,
            'valid_until' => now()->addDays(10),
        ]);

        $this->post(route('customer.quotes.accept', $quote->id), [
            'terms_accepted' => true,
        ], [
            'Accept' => 'application/json',
        ])->assertOk()
            ->assertJson(['success' => true]);
    }
}