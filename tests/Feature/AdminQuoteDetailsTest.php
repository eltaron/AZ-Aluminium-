<?php

namespace Tests\Feature;

use App\Filament\Resources\QuoteResource\Pages\ViewQuote;
use App\Filament\Resources\QuoteResource\RelationManagers\QuoteItemsRelationManager;
use App\Models\Customer;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminQuoteDetailsTest extends TestCase
{
    use RefreshDatabase;

    private function makeQuote(): Quote
    {
        $customer = Customer::create([
            'company_name' => 'Details Co',
            'contact_name' => 'Jane',
            'email' => 'details@example.com',
            'status' => 'active',
        ]);

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-DETAILS-0001',
            'status' => 'active',
            'configurator_data' => ['selections' => [], 'width' => 4, 'depth' => 3],
            'subtotal' => 1000,
            'total' => 1210,
        ]);

        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Custom Veranda',
            'quantity' => 1,
            'unit_price' => 1000,
            'subtotal' => 1000,
            'options' => [
                'width' => 4,
                'depth' => 3,
                'selections' => [
                    'gutter' => [
                        'group_name' => 'Gutter',
                        'option_name' => 'Standard Gutter',
                        'sub_option_name' => 'With rain chain',
                        'technical_specs' => [
                            ['label' => 'Material', 'value' => 'Aluminium 6063', 'show_in_pdf' => true],
                        ],
                        'sub_technical_specs' => [
                            ['label' => 'Chain material', 'value' => 'Stainless steel', 'show_in_pdf' => true],
                        ],
                    ],
                ],
            ],
        ]);

        return $quote;
    }

    public function test_admin_quote_view_renders_item_details(): void
    {
        config(['app.env' => 'local']);
        $this->actingAs(User::factory()->admin()->create());

        $quote = $this->makeQuote();

        $this->get('/admin/quotes/' . $quote->id)->assertOk();
    }

    public function test_quote_items_table_shows_selections_and_specs(): void
    {
        config(['app.env' => 'local']);
        $this->actingAs(User::factory()->admin()->create());

        $quote = $this->makeQuote();

        Livewire::test(QuoteItemsRelationManager::class, [
            'ownerRecord' => $quote,
            'pageClass' => ViewQuote::class,
        ])
            ->assertSee('Standard Gutter')
            ->assertSee('Aluminium 6063')
            ->assertSee('Stainless steel');
    }

    public function test_quote_items_relation_manager_create_form_builds(): void
    {
        config(['app.env' => 'local']);
        $this->actingAs(User::factory()->admin()->create());

        $quote = $this->makeQuote();

        Livewire::test(QuoteItemsRelationManager::class, [
            'ownerRecord' => $quote,
            'pageClass' => ViewQuote::class,
        ])->mountTableAction('create')->assertOk();
    }

    public function test_quote_items_relation_manager_edit_form_builds(): void
    {
        config(['app.env' => 'local']);
        $this->actingAs(User::factory()->admin()->create());

        $quote = $this->makeQuote();
        $item = $quote->items()->first();

        Livewire::test(QuoteItemsRelationManager::class, [
            'ownerRecord' => $quote,
            'pageClass' => ViewQuote::class,
        ])->mountTableAction('edit', $item->getKey())->assertOk();
    }
}
