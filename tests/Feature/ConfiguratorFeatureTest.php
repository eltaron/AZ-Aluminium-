<?php

namespace Tests\Feature;

use App\Livewire\QuoteBuilder;
use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use App\Models\ConfiguratorSetting;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Services\InvoiceService;
use App\Services\QuoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ConfiguratorFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // PDF headings are translated; these assertions use the English texts
        app()->setLocale('en');

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'technician', 'guard_name' => 'web']);

        Mail::fake();

        ConfiguratorSetting::setValue('min_width', 2);
        ConfiguratorSetting::setValue('max_width', 12);
        ConfiguratorSetting::setValue('min_depth', 2);
        ConfiguratorSetting::setValue('max_depth', 6);
        ConfiguratorSetting::setValue('width_step', 0.5);
        ConfiguratorSetting::setValue('depth_step', 0.5);
        ConfiguratorSetting::setValue('default_width', 4);
        ConfiguratorSetting::setValue('default_depth', 3);
        ConfiguratorSetting::setValue('vat_rate', 21);

        ConfiguratorPricing::create([
            'min_width' => 2, 'max_width' => 12, 'min_depth' => 2, 'max_depth' => 6,
            'base_price' => 2800, 'price_per_m2' => 0,
        ]);
    }

    protected function makeGutterGroup(): ConfiguratorGroup
    {
        $group = ConfiguratorGroup::create([
            'name' => 'Gutter',
            'slug' => 'gutter',
            'step_number' => 1,
            'min_selections' => 1,
            'max_selections' => 1,
            'is_active' => true,
        ]);

        $option = ConfiguratorOption::create([
            'group_id' => $group->id,
            'name' => 'Standard Gutter',
            'price_adjustment' => 0,
            'is_default' => true,
            'is_active' => true,
            'technical_specs' => [
                ['label' => 'Material', 'value' => 'Aluminium 6063', 'show_in_pdf' => true],
                ['label' => 'Finish', 'value' => 'Powder coated RAL', 'show_in_pdf' => true],
                ['label' => 'Internal note', 'value' => 'Only visible internally', 'show_in_pdf' => false],
            ],
        ]);

        ConfiguratorOption::create([
            'group_id' => $group->id,
            'parent_id' => $option->id,
            'name' => 'With rain chain',
            'price_adjustment' => 50,
            'is_active' => true,
            'technical_specs' => [
                ['label' => 'Chain material', 'value' => 'Stainless steel', 'show_in_pdf' => true],
            ],
        ]);

        ConfiguratorOption::create([
            'group_id' => $group->id,
            'parent_id' => $option->id,
            'name' => 'Without rain chain',
            'price_adjustment' => 0,
            'is_active' => true,
        ]);

        return $group;
    }

    public function test_group_options_only_include_root_options(): void
    {
        $group = $this->makeGutterGroup();

        $this->assertCount(1, $group->options()->get());
        $this->assertCount(1, $group->activeOptions()->get());
        $this->assertCount(3, $group->allOptions()->get());
    }

    public function test_option_has_parent_and_sub_options_relations(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();

        $this->assertCount(2, $option->subOptions()->get());
        $this->assertCount(2, $option->activeSubOptions()->get());

        foreach ($option->activeSubOptions()->get() as $sub) {
            $this->assertEquals($option->id, $sub->parent->id);
        }
    }

    public function test_visible_technical_specs_filters_show_in_pdf(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();

        $this->assertCount(3, $option->technical_specs);
        $this->assertCount(2, $option->visibleTechnicalSpecs);
    }

    public function test_quote_builder_auto_selects_default_sub_option_and_adds_price(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();

        Livewire::test(QuoteBuilder::class)
            ->assertSet('selections.' . $group->id, $option->id)
            ->assertSet('subSelections.' . $group->id, $option->activeSubOptions()->get()->first()->id)
            ->assertSet('optionsAdjustment', 50);
    }

    public function test_quote_builder_switching_option_resets_sub_option(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();

        $second = ConfiguratorOption::create([
            'group_id' => $group->id,
            'name' => 'Premium Gutter',
            'price_adjustment' => 350,
            'is_default' => false,
            'is_active' => true,
        ]);

        // Premium gutter has no sub-options -> selection cleared.
        Livewire::test(QuoteBuilder::class)
            ->call('selectOption', $group->id, $second->id)
            ->assertSet('selections.' . $group->id, $second->id)
            ->assertSet('subSelections.' . $group->id, null)
            ->assertSet('optionsAdjustment', 350);
    }

    public function test_quote_builder_submit_persists_sub_option_and_specs(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();
        $sub = $option->activeSubOptions()->get()->first();

        Livewire::test(QuoteBuilder::class)
            ->set('width', 4)
            ->set('depth', 3)
            ->set('name', 'Jan de Vries')
            ->set('email', 'jan@configurator.test')
            ->set('phone', '0612345678')
            ->set('address', 'Stationsstraat 12')
            ->set('city', 'Utrecht')
            ->call('submit')
            ->assertHasNoErrors();

        $quote = Quote::firstWhere('customer_id', Customer::where('email', 'jan@configurator.test')->first()->id);
        $this->assertNotNull($quote);

        $selection = $quote->configurator_data['selections']['gutter'];
        $this->assertEquals($option->name, $selection['option_name']);
        $this->assertEquals($sub->name, $selection['sub_option_name']);
        $this->assertEquals(50, $selection['sub_option_price_adjustment']);
        $this->assertEquals(50, $selection['price_adjustment']);

        $this->assertCount(2, $selection['technical_specs']);
        $this->assertEquals([['label' => 'Chain material', 'value' => 'Stainless steel', 'show_in_pdf' => true]], $selection['sub_technical_specs']);

        // the veranda line, then one line per chosen product with its variant and sub-option
        $items = QuoteItem::where('quote_id', $quote->id)->orderBy('sort_order')->get();
        $this->assertCount(2, $items);
        $this->assertStringContainsString('4 m × 3 m', $items[0]->description);
        $gutterLine = $items[1];
        $this->assertSame($group->id, $gutterLine->configurator_group_id);
        $this->assertSame($option->id, $gutterLine->options['variant_id']);
        $this->assertSame($sub->id, $gutterLine->options['sub_option_id']);
        $this->assertStringContainsString('Standard Gutter — With rain chain', $gutterLine->description);
        $this->assertEquals(50, (float) $gutterLine->unit_price);
    }

    public function test_quote_pdf_renders_sub_options_and_specs(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();
        $sub = $option->activeSubOptions()->get()->first();

        $customer = Customer::create([
            'company_name' => 'Glass Co BV',
            'contact_name' => 'Jan de Vries',
            'email' => 'jan@pdf.test',
            'address' => 'Utrecht',
            'status' => 'active',
        ]);

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-TEST-0001',
            'status' => 'pending',
            'configurator_data' => [
                'width' => 4,
                'depth' => 3,
                'area' => 12,
                'selections' => [
                    'gutter' => [
                        'group_name' => 'Gutter',
                        'option_id' => $option->id,
                        'option_name' => $option->name,
                        'price_adjustment' => 50,
                        'color_code' => null,
                        'technical_specs' => $option->getVisibleTechnicalSpecsAttribute(),
                        'sub_option_id' => $sub->id,
                        'sub_option_name' => $sub->name,
                        'sub_option_price_adjustment' => $sub->price_adjustment,
                        'sub_technical_specs' => $sub->getVisibleTechnicalSpecsAttribute(),
                    ],
                ],
                'base_price' => 2800,
                'options_adjustment' => 50,
                'subtotal' => 2850,
                'vat' => 598.50,
                'total' => 3448.50,
            ],
            'subtotal' => 2850,
            'total' => 3448.50,
        ]);

        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Custom Veranda',
            'quantity' => 1,
            'unit_price' => 2850,
            'subtotal' => 2850,
            'options' => $quote->configurator_data,
        ]);

        $html = view('pdf.quote', ['quote' => $quote])->render();

        $this->assertStringContainsString('Configured Veranda', $html);
        $this->assertStringContainsString('Standard Gutter', $html);
        $this->assertStringContainsString('» With rain chain', $html);
        $this->assertStringContainsString('Material', $html);
        $this->assertStringContainsString('Aluminium 6063', $html);
        $this->assertStringContainsString('Chain material', $html);
        $this->assertStringContainsString('Stainless steel', $html);
        $this->assertStringNotContainsString('Only visible internally', $html);
    }

    public function test_invoice_pdf_renders_specs_from_linked_quote(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();
        $sub = $option->activeSubOptions()->get()->first();

        $customer = Customer::create([
            'company_name' => 'Glass Co BV',
            'contact_name' => 'Jan de Vries',
            'email' => 'jan@invoice.test',
            'address' => 'Utrecht',
            'status' => 'active',
        ]);

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-INV-0001',
            'status' => 'completed',
            'configurator_data' => [
                'selections' => [
                    'gutter' => [
                        'group_name' => 'Gutter',
                        'option_id' => $option->id,
                        'option_name' => $option->name,
                        'price_adjustment' => 50,
                        'color_code' => null,
                        'technical_specs' => $option->getVisibleTechnicalSpecsAttribute(),
                        'sub_option_id' => $sub->id,
                        'sub_option_name' => $sub->name,
                        'sub_option_price_adjustment' => $sub->price_adjustment,
                        'sub_technical_specs' => $sub->getVisibleTechnicalSpecsAttribute(),
                    ],
                ],
            ],
            'subtotal' => 2850,
            'total' => 3448.50,
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'quote_id' => $quote->id,
            'order_number' => 'ORD-INV-0001',
            'status' => 'confirmed',
            'subtotal' => 2850,
            'total' => 3448.50,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'quote_item_id' => null,
            'product_name' => 'Custom Veranda',
            'quantity' => 1,
            'unit_price' => 2850,
            'subtotal' => 2850,
            'options' => $quote->configurator_data,
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-0001',
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'subtotal' => 2850,
            'tax_rate' => 21,
            'tax_amount' => 598.50,
            'discount' => 0,
            'total' => 3448.50,
            'paid_amount' => 0,
            'status' => 'pending',
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
        ]);

        $html = view('pdf.invoice', ['invoice' => $invoice])->render();

        $this->assertStringContainsString('Configured Veranda', $html);
        $this->assertStringContainsString('Standard Gutter', $html);
        $this->assertStringContainsString('» With rain chain', $html);
        $this->assertStringContainsString('Aluminium 6063', $html);
        $this->assertStringContainsString('Chain material', $html);
    }

    public function test_quote_item_options_propagate_through_order_to_invoice(): void
    {
        $group = $this->makeGutterGroup();
        $option = $group->options()->first();
        $sub = $option->activeSubOptions()->get()->first();

        $customer = Customer::create([
            'company_name' => 'Glass Co BV',
            'contact_name' => 'Jan de Vries',
            'email' => 'jan@chain.test',
            'address' => 'Utrecht',
            'status' => 'active',
        ]);

        $selections = [
            'gutter' => [
                'group_name' => 'Gutter',
                'option_id' => $option->id,
                'option_name' => $option->name,
                'technical_specs' => $option->getVisibleTechnicalSpecsAttribute(),
                'sub_option_name' => $sub->name,
                'sub_technical_specs' => $sub->getVisibleTechnicalSpecsAttribute(),
            ],
        ];

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-CHAIN-0001',
            'status' => 'active',
            'configurator_data' => ['selections' => $selections],
            'subtotal' => 2850,
            'total' => 3448.50,
        ]);

        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Custom Veranda',
            'description' => 'Gutter: Standard Gutter (With rain chain)',
            'quantity' => 1,
            'unit_price' => 2850,
            'subtotal' => 2850,
            'options' => ['width' => 4, 'depth' => 3, 'selections' => $selections],
        ]);

        $order = app(QuoteService::class)->convertToOrder($quote);
        $orderItem = OrderItem::where('order_id', $order->id)->first();

        $this->assertSame('Gutter: Standard Gutter (With rain chain)', $orderItem->description);
        $this->assertSame($option->name, $orderItem->options['selections']['gutter']['option_name']);

        $invoice = app(InvoiceService::class)->convertFromOrder($order);
        $invoiceItem = InvoiceItem::where('invoice_id', $invoice->id)->first();

        $this->assertSame('Gutter: Standard Gutter (With rain chain)', $invoiceItem->description);
        $this->assertSame($option->name, $invoiceItem->options['selections']['gutter']['option_name']);

        $html = view('pdf.invoice', ['invoice' => $invoice])->render();
        $this->assertStringContainsString('Standard Gutter', $html);
        $this->assertStringContainsString('Aluminium 6063', $html);
        $this->assertStringContainsString('Stainless steel', $html);
        $this->assertStringNotContainsString('Only visible internally', $html);
    }

    public function test_older_quotes_without_specs_render_without_error(): void
    {
        $customer = Customer::create([
            'company_name' => 'Old Co',
            'contact_name' => 'Old User',
            'email' => 'old@quote.test',
            'address' => 'Utrecht',
            'status' => 'active',
        ]);

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'quote_number' => 'Q-OLD-0001',
            'status' => 'pending',
            'configurator_data' => [
                'selections' => [
                    'gutter' => ['group_name' => 'Gutter', 'option_id' => null, 'option_name' => 'Standard Gutter', 'price_adjustment' => 0, 'color_code' => null],
                ],
            ],
            'subtotal' => 0,
            'total' => 0,
        ]);

        $html = view('pdf.quote', ['quote' => $quote])->render();

        $this->assertStringContainsString('Standard Gutter', $html);
        $this->assertStringNotContainsString('Aluminium 6063', $html);
        $this->assertStringNotContainsString('Chain material', $html);
    }
}