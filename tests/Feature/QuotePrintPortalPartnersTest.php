<?php

namespace Tests\Feature;

use App\Filament\Resources\QuoteResource;
use App\Filament\Resources\SupplierResource;
use App\Filament\Resources\TechnicianResource;
use App\Livewire\QuoteBuilder;
use App\Models\ConfiguratorGroup;
use App\Models\Customer;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Supplier;
use App\Models\User;
use App\Support\ConfiguratorQuoteLines;
use App\Support\QuotePdf;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class QuotePrintPortalPartnersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        foreach (['super-admin', 'admin', 'manager', 'technician', 'vendor'] as $role) {
            \Spatie\Permission\Models\Role::findOrCreate($role, 'web');
        }
        $admin = User::create(['name' => 'Admin', 'email' => 'admin-print@example.com', 'password' => 'secret123', 'is_active' => true]);
        $admin->assignRole('super-admin');
        $this->actingAs($admin);
        app()->setLocale('en');
        $this->artisan('db:seed', ['--class' => 'ConfiguratorDemoSeeder', '--force' => true]);
        Mail::fake();
        Notification::fake();
    }

    private function portalQuote(): Quote
    {
        $lw = Livewire::test(QuoteBuilder::class)
            ->set('width', 5)->set('depth', 3.5)
            ->set('name', 'Portaal Klant')
            ->set('email', 'portal-' . uniqid() . '@example.com')
            ->set('phone', '0612345678')
            ->set('address', 'Dorpsstraat 1')
            ->set('city', 'Utrecht')
            ->set('language', 'nl');
        $lw->call('submit')->assertHasNoErrors();

        return Quote::findOrFail($lw->get('submittedQuoteId'));
    }

    public function test_portal_quote_has_one_line_per_chosen_product(): void
    {
        $quote = $this->portalQuote();
        $lines = $quote->items()->orderBy('sort_order')->get();
        $selections = $quote->configurator_data['selections'];

        $this->assertCount(count($selections) + 1, $lines, 'veranda line + one line per choice');
        $this->assertNull($lines[0]->configurator_group_id);
        $this->assertStringContainsString('5 m × 3,5 m', $lines[0]->description);
        $this->assertEqualsWithDelta((float) $quote->subtotal, $lines->sum(fn ($l) => $l->netAmount()), 0.01, 'same total');

        foreach ($lines->slice(1) as $line) {
            $this->assertNotNull($line->configurator_group_id);
            $this->assertNotEmpty($line->options['variant_id']);
            $this->assertCount(1, $line->options['selections']);
        }

        // the admin sees every product with its details card
        Livewire::test(QuoteResource\Pages\EditQuote::class, ['record' => $quote->getRouteKey()])
            ->assertOk()
            ->assertSee('qpd', false)
            ->assertDontSee(admin_t('Show each chosen product as its own line'));
    }

    public function test_older_combined_line_shows_details_and_can_be_split(): void
    {
        $quote = $this->portalQuote();
        $data = $quote->configurator_data;
        $quote->items()->delete();
        QuoteItem::create(['quote_id' => $quote->id, 'product_name' => 'Custom Veranda', 'quantity' => 1, 'unit_price' => $data['subtotal'], 'subtotal' => $data['subtotal'], 'tax_rate' => 21, 'options' => $data, 'sort_order' => 0]);

        Livewire::test(QuoteResource\Pages\EditQuote::class, ['record' => $quote->getRouteKey()])
            ->assertOk()
            ->assertSee('qls', false)
            ->assertSee(admin_t('Chosen by the customer on the website'))
            ->assertSee(admin_t('Show each chosen product as its own line'));
    }

    public function test_split_service_keeps_total(): void
    {
        $quote = $this->portalQuote();
        $data = $quote->configurator_data;
        $quote->items()->delete();
        QuoteItem::create(['quote_id' => $quote->id, 'product_name' => 'Custom Veranda', 'quantity' => 1, 'unit_price' => $data['subtotal'], 'subtotal' => $data['subtotal'], 'tax_rate' => 21, 'options' => $data, 'sort_order' => 0]);

        $this->assertNotNull(ConfiguratorQuoteLines::combinedLine($quote));
        $this->assertTrue(ConfiguratorQuoteLines::split($quote));
        $lines = $quote->items()->get();
        $this->assertCount(count($data['selections']) + 1, $lines);
        $this->assertEqualsWithDelta((float) $data['subtotal'], $lines->sum(fn ($l) => $l->netAmount()), 0.01);
        $this->assertNull(ConfiguratorQuoteLines::combinedLine($quote->fresh()));
    }

    public function test_pdf_prints_in_the_chosen_language_with_chosen_sections(): void
    {
        $quote = $this->portalQuote()->fresh(['items', 'customer']);
        $roof = ConfiguratorGroup::where('slug', 'roof')->first();

        foreach (['nl', 'en', 'de', 'fr', 'tr', 'ar'] as $locale) {
            $html = view('pdf.quote', ['quote' => $quote, 'locale' => $locale, 'show' => array_fill_keys(QuotePdf::defaultSections(), true), 'lines' => QuotePdf::lines($quote, $locale, QuotePdf::defaultSections())])->render();
            $name = ConfiguratorGroup::pickLocale($roof->getTranslations('name'), $locale);
            $expected = $locale === 'ar' ? \App\Support\ArabicShaper::shape($name) : $name;
            $this->assertStringContainsString(e($expected), $html, "roof name in $locale");
            $label = __('quote_pdf.quotation', [], $locale);
            $this->assertStringContainsString(e($locale === 'ar' ? \App\Support\ArabicShaper::shape($label) : $label), $html, "title in $locale");
            $this->assertNotEmpty(QuotePdf::make($quote, $locale)->output());
        }

        // sections switched off are not printed
        $few = ['totals'];
        $html = view('pdf.quote', ['quote' => $quote, 'locale' => 'en', 'show' => array_fill_keys($few, true), 'lines' => QuotePdf::lines($quote, 'en', $few)])->render();
        $this->assertStringNotContainsString(__('quote_pdf.unit_price', [], 'en'), $html);
        $this->assertStringNotContainsString(__('quote_pdf.salesperson', [], 'en'), $html);
        $this->assertStringNotContainsString('class="footer"', $html);
        $all = array_keys(QuotePdf::SECTIONS);
        $html = view('pdf.quote', ['quote' => $quote, 'locale' => 'en', 'show' => array_fill_keys($all, true), 'lines' => QuotePdf::lines($quote, 'en', $all)])->render();
        $this->assertStringContainsString(__('quote_pdf.signature', [], 'en'), $html);
        $this->assertStringContainsString('class="specs"', $html, 'product specifications');

        // the download route takes the language and sections
        $this->get(route('admin.quote.pdf', ['quote' => $quote, 'lang' => 'ar', 'show' => 'totals,details', 'inline' => 1]))
            ->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_print_dialog_opens_the_pdf(): void
    {
        $quote = $this->portalQuote();
        Livewire::test(QuoteResource\Pages\EditQuote::class, ['record' => $quote->getRouteKey()])
            ->mountAction('print')
            ->assertActionDataSet(['lang' => 'nl'])
            ->setActionData(['lang' => 'de', 'output' => 'preview', 'show' => ['customer', 'details', 'totals']])
            ->callMountedAction()
            ->assertHasNoActionErrors();
        // the choice is remembered for the next print
        $this->assertContains('details', session('quote_print.show'));
        $this->assertSame('preview', session('quote_print.output'));
        $this->assertStringContainsString('lang=de', \App\Filament\Support\QuotePrintAction::url($quote, 'de', ['customer'], true));

        Livewire::test(QuoteResource\Pages\ListQuotes::class)->assertOk()
            ->assertTableActionExists('print');
    }

    public function test_technicians_page_creates_and_lists_technicians(): void
    {
        $email = 'tech-' . uniqid() . '@example.com';
        Livewire::test(TechnicianResource\Pages\CreateTechnician::class)
            ->fillForm(['name' => 'Karim Monteur', 'email' => $email, 'phone' => '0611111111', 'locale' => 'ar', 'skills' => ['installation', 'glass'], 'is_active' => true, 'hourly_rate' => 45])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', $email)->firstOrFail();
        $this->assertTrue($user->hasRole('technician'));
        $this->assertSame(['installation', 'glass'], $user->skills);
        $this->assertEquals(45, (float) $user->hourly_rate);
        Notification::assertSentTo($user, \Illuminate\Auth\Notifications\ResetPassword::class);

        Livewire::test(TechnicianResource\Pages\ListTechnicians::class)->assertOk()->assertCanSeeTableRecords([$user]);
        Livewire::test(TechnicianResource\Pages\EditTechnician::class, ['record' => $user->getRouteKey()])
            ->assertOk()->assertFormSet(['name' => 'Karim Monteur'])
            ->fillForm(['department' => 'Team Noord'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('Team Noord', $user->fresh()->department);

        $this->get(TechnicianResource::getUrl('index'))->assertOk()->assertSee('Karim Monteur');
        $this->get(TechnicianResource::getUrl('edit', ['record' => $user]))->assertOk();
    }

    public function test_suppliers_page_creates_supplier_with_portal_login(): void
    {
        $email = 'lev-' . uniqid() . '@example.com';
        Livewire::test(SupplierResource\Pages\CreateSupplier::class)
            ->fillForm(['company_name' => 'Glas BV', 'contact_name' => 'Piet', 'email' => $email, 'supplies' => ['glass', 'transport'], 'currency' => 'EUR', 'is_active' => true, 'create_portal_account' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $supplier = Supplier::where('email', $email)->firstOrFail();
        $this->assertSame(['glass', 'transport'], $supplier->supplies);
        $this->assertTrue(User::where('email', $email)->firstOrFail()->hasRole('vendor'));

        Livewire::test(SupplierResource\Pages\ListSuppliers::class)->assertOk()->assertCanSeeTableRecords([$supplier]);
        Livewire::test(SupplierResource\Pages\EditSupplier::class, ['record' => $supplier->getRouteKey()])
            ->assertOk()->callAction('portalAccount')->assertHasNoActionErrors();
        $this->get(SupplierResource::getUrl('index'))->assertOk()->assertSee('Glas BV');
    }
}
