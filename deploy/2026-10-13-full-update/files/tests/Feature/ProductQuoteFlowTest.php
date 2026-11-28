<?php

namespace Tests\Feature;

use App\Livewire\QuoteBuilder;
use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use App\Models\ConfiguratorSetting;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Quote;
use App\Services\InvoiceService;
use App\Services\QuoteService;
use App\Support\DocumentPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** A product with its own quote page: prices by size, quote request, sales order, invoice and printing. */
class ProductQuoteFlowTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private ConfiguratorOption $fixed;

    private ConfiguratorOption $perM2;

    private ConfiguratorOption $percent;

    private ConfiguratorOption $perWidth;

    private ConfiguratorOption $perDepth;

    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('en');
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'technician', 'guard_name' => 'web']);
        Mail::fake();

        foreach (['min_width' => 2, 'max_width' => 12, 'min_depth' => 2, 'max_depth' => 6, 'width_step' => 0.5, 'depth_step' => 0.5, 'default_width' => 4, 'default_depth' => 3, 'vat_rate' => 21] as $key => $value) {
            ConfiguratorSetting::setValue($key, $value);
        }

        $category = ProductCategory::create(['name' => ['en' => 'Verandas']]);
        $this->product = Product::create(['category_id' => $category->id, 'name' => ['en' => 'Test veranda'], 'slug' => 'test-veranda', 'is_active' => true, 'warranty_years' => 10]);
        // this product's price list: 1000 + 100 per m²
        ConfiguratorPricing::create(['product_id' => $this->product->id, 'min_width' => 0, 'max_width' => 12, 'min_depth' => 0, 'max_depth' => 6, 'base_price' => 1000, 'price_per_m2' => 100, 'price_unit' => 'm2']);
        // general price list, used by systems without their own
        ConfiguratorPricing::create(['min_width' => 0, 'max_width' => 12, 'min_depth' => 0, 'max_depth' => 6, 'base_price' => 5000, 'price_per_m2' => 0, 'price_unit' => 'm2']);

        $group = fn (string $slug, int $step) => ConfiguratorGroup::create(['product_id' => $this->product->id, 'name' => ucfirst($slug), 'slug' => $slug, 'step_number' => $step, 'is_active' => true]);
        $option = fn ($g, string $name, float $price, string $unit, bool $default = false) => ConfiguratorOption::create(['group_id' => $g->id, 'name' => $name, 'price_adjustment' => $price, 'price_unit' => $unit, 'is_default' => $default, 'is_active' => true]);

        $roof = $group('roof', 1);
        $this->fixed = $option($roof, 'Polycarbonate', 50, 'fixed', true);
        $this->perM2 = $option($roof, 'Glass', 10, 'm2');
        $colour = $group('colour', 2);
        $this->percent = $option($colour, 'Red', 10, 'percent', true);
        $gutter = $group('gutter', 12);
        $this->perWidth = $option($gutter, 'Gutter', 20, 'width', true);
        $this->perDepth = $option($gutter, 'Side gutter', 15, 'depth');

        // a quote product of another system never shows on this quote page
        $other = Product::create(['category_id' => $category->id, 'name' => ['en' => 'Other'], 'slug' => 'other', 'is_active' => true]);
        ConfiguratorGroup::create(['product_id' => $other->id, 'name' => 'Other only', 'slug' => 'other-only', 'step_number' => 3, 'is_active' => true])
            ->options()->create(['name' => 'X', 'price_adjustment' => 1, 'is_active' => true]);
    }

    public function test_product_page_opens_its_own_quote_page(): void
    {
        $html = $this->get(route('product-detail', 'test-veranda'))->assertOk()->getContent();

        $this->assertStringContainsString(route('product.quote', 'test-veranda'), $html);
        $this->assertStringNotContainsString('pdf-form/', $html);
        $this->get(route('product.quote', 'test-veranda'))->assertOk()->assertSee('Test veranda');
        $this->get('/quote?product=test-veranda&width=5')->assertRedirect(route('product.quote', ['slug' => 'test-veranda', 'width' => 5]));
    }

    public function test_size_is_the_first_step_and_every_quote_product_gets_a_step(): void
    {
        $builder = Livewire::test(QuoteBuilder::class, ['productSlug' => 'test-veranda'])->instance();

        $this->assertSame(6, $builder->totalSteps); // size + roof + colour + gutter + overview + contact
        $this->assertNull($builder->getGroupByStep(1));
        $this->assertSame(['roof', 'colour', 'gutter'], collect([2, 3, 4])->map(fn ($s) => $builder->getGroupByStep($s)->slug)->all());
    }

    public function test_prices_follow_the_size(): void
    {
        $t = Livewire::test(QuoteBuilder::class, ['productSlug' => 'test-veranda'])->set('width', 4)->set('depth', 3);
        $b = $t->instance();

        $this->assertEquals(2200, $b->basePrice);                 // 1000 + 100 × 12 m²
        $this->assertEquals(50, $b->optionPrice($this->fixed));
        $this->assertEquals(120, $b->optionPrice($this->perM2));  // 10 × 12 m²
        $this->assertEquals(220, $b->optionPrice($this->percent)); // 10 % of 2200
        $this->assertEquals(80, $b->optionPrice($this->perWidth)); // 20 × 4 m
        $this->assertEquals(45, $b->optionPrice($this->perDepth)); // 15 × 3 m
        $this->assertEquals(2200 + 50 + 220 + 80, $b->subtotal);

        $b = $t->set('width', 5)->instance();
        $this->assertEquals(2500, $b->basePrice);
        $this->assertEquals(250, $b->optionPrice($this->percent));
        $this->assertEquals(100, $b->optionPrice($this->perWidth));
        $this->assertEquals(round($b->subtotal * 1.21, 2), $b->total);

        // the admin quote lines count the percentage on the same veranda price
        $this->assertEquals(250, ConfiguratorPricing::optionPrice($this->percent->fresh(), 5, 3));
    }

    public function test_quote_request_becomes_quote_order_and_invoice(): void
    {
        $t = Livewire::test(QuoteBuilder::class, ['productSlug' => 'test-veranda'])
            ->set('width', 5)->set('depth', 3)
            ->call('selectOption', $this->perM2->group_id, $this->perM2->id);
        $expected = $t->instance()->total;

        $t->set('name', 'Flow Test')->set('email', 'flow@example.com')->set('phone', '0612345678')
            ->set('address', 'Teststraat 1')->set('city', 'Arnhem')->set('postalCode', '6841GB')
            ->call('submit');

        $quote = Quote::with('items')->latest('id')->firstOrFail();
        $this->assertEquals($expected, (float) $quote->total);
        $this->assertEquals(2500, (float) $quote->items->first()->unit_price);
        $this->assertSame(4, $quote->items->count()); // veranda + roof + colour + gutter
        $this->assertEquals(150 + 250 + 100, $quote->items->slice(1)->sum('unit_price'));

        $order = app(QuoteService::class)->convertToOrder($quote);
        $this->assertSame(4, $order->items()->count());
        $this->assertGreaterThan(5000, strlen(DocumentPdf::make($order->fresh(), 'ar')->output()));

        $invoice = app(InvoiceService::class)->convertFromOrder($order->fresh('items'));
        $this->assertSame(4, $invoice->items()->count());
        $pdf = DocumentPdf::make($invoice->fresh(), 'nl', array_keys(DocumentPdf::sections('invoice')));
        $this->assertGreaterThan(5000, strlen($pdf->output()));
    }
}
