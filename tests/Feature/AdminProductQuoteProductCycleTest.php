<?php

namespace Tests\Feature;

use App\Filament\Resources\ConfiguratorGroupResource\Pages\CreateConfiguratorGroup;
use App\Filament\Resources\ConfiguratorGroupResource\Pages\EditConfiguratorGroup;
use App\Filament\Resources\ConfiguratorGroupResource\RelationManagers\OptionsRelationManager;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\RelationManagers\QuoteProductsRelationManager;
use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Livewire\QuoteBuilder;
use App\Models\User;
use App\Support\GlbModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** Admin: new product → its quote product → choices (create, edit, sub-options) → customer quote page. */
class AdminProductQuoteProductCycleTest extends TestCase
{
    use RefreshDatabase;

    private ProductCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('en');
        $this->actingAs(User::factory()->create(['name' => 'Admin']));
        $this->category = ProductCategory::create(['name' => ['en' => 'Verandas']]);
    }

    private function createProduct(): Product
    {
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => ['en' => 'Cycle veranda', 'nl' => 'Cyclus veranda'],
                'category_id' => $this->category->id,
                'slug' => 'cycle-veranda',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        return Product::where('slug', 'cycle-veranda')->firstOrFail();
    }

    private function createQuoteProduct(Product $product): ConfiguratorGroup
    {
        Livewire::withQueryParams(['product_id' => $product->id])
            ->test(CreateConfiguratorGroup::class)
            ->assertSet('data.products', [$product->id])
            ->fillForm([
                'name' => ['en' => 'Roof', 'nl' => 'Dak'],
                'slug' => 'cycle-roof',
                'step_number' => 3,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        return ConfiguratorGroup::where('slug', 'cycle-roof')->firstOrFail();
    }

    public function test_full_cycle_product_quote_product_and_choices(): void
    {
        $product = $this->createProduct();
        $this->assertSame('Cycle veranda', $product->getTranslation('name', 'en'));

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])->assertSuccessful();

        $group = $this->createQuoteProduct($product);
        $this->assertSame([$product->id], $group->products()->pluck('products.id')->all());

        Livewire::test(QuoteProductsRelationManager::class, ['ownerRecord' => $product, 'pageClass' => EditProduct::class])
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$group]);

        Livewire::test(EditConfiguratorGroup::class, ['record' => $group->getRouteKey()])->assertSuccessful();

        $manager = fn () => Livewire::test(OptionsRelationManager::class, ['ownerRecord' => $group, 'pageClass' => EditConfiguratorGroup::class]);

        // new choice
        $manager()
            ->callTableAction('create', data: [
                'name' => ['en' => 'Glass', 'nl' => 'Glas'],
                'description' => ['en' => 'Safety glass'],
                'price_unit' => 'm2',
                'price_adjustment' => 25,
                'is_active' => true,
            ])
            ->assertHasNoTableActionErrors();

        $option = ConfiguratorOption::where('group_id', $group->id)->firstOrFail();
        $this->assertSame('Glas', $option->getTranslation('name', 'nl'));
        $this->assertSame('m2', $option->price_unit);

        // edit it and add a sub-option
        $manager()
            ->mountTableAction('edit', $option)
            ->assertTableActionDataSet(['name.en' => 'Glass', 'name.nl' => 'Glas'])
            ->setTableActionData([
                'name' => ['en' => 'Clear glass', 'nl' => 'Helder glas'],
                'price_adjustment' => 30,
                'subOptions' => [
                    ['name' => ['en' => 'Tinted'], 'price_unit' => 'fixed', 'price_adjustment' => 40, 'is_default' => false, 'technical_specs' => []],
                ],
            ])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();

        $option->refresh();
        $this->assertSame('Clear glass', $option->getTranslation('name', 'en'));
        $this->assertEquals(30, $option->price_adjustment);
        $sub = $option->subOptions()->firstOrFail();
        $this->assertSame($group->id, $sub->group_id);
        $this->assertSame('Tinted', $sub->getTranslation('name', 'en'));

        // re-opening an option with sub-options fills both
        $manager()
            ->mountTableAction('edit', $option)
            ->assertTableActionDataSet(['name.en' => 'Clear glass'])
            ->assertHasNoTableActionErrors();

        // customer quote page of the product shows the step and the choice
        $this->get(route('product.quote', 'cycle-veranda'))->assertOk();
        Livewire::test(\App\Livewire\QuoteBuilder::class, ['productSlug' => 'cycle-veranda'])
            ->call('nextStep')
            ->assertSee('Helder glas') // site language: Dutch
            ->assertSee('Tinted');
    }

    public function test_choices_stored_in_old_formats_open_in_the_edit_dialog(): void
    {
        $group = ConfiguratorGroup::create(['name' => ['en' => 'Colour'], 'slug' => 'legacy-colour', 'step_number' => 4, 'is_active' => true]);
        $plain = ConfiguratorOption::create(['group_id' => $group->id, 'name' => ['en' => 'x'], 'is_active' => true]);
        $double = ConfiguratorOption::create(['group_id' => $group->id, 'name' => ['en' => 'x'], 'is_active' => true]);
        $sub = ConfiguratorOption::create(['group_id' => $group->id, 'parent_id' => $double->id, 'name' => ['en' => 'x'], 'is_active' => true]);

        // plain Dutch text from before translations, and a map encoded twice by the old "Duplicate"
        DB::table('configurator_options')->where('id', $plain->id)->update(['name' => 'Antraciet', 'description' => 'Mat']);
        DB::table('configurator_options')->where('id', $double->id)->update(['name' => json_encode(['nl' => json_encode(['en' => 'White', 'nl' => 'Wit'])])]);
        DB::table('configurator_options')->where('id', $sub->id)->update(['name' => 'Structuur']);

        $manager = fn () => Livewire::test(OptionsRelationManager::class, ['ownerRecord' => $group, 'pageClass' => EditConfiguratorGroup::class]);

        $manager()->assertSuccessful()->assertCanSeeTableRecords([$plain, $double]);

        $manager()
            ->mountTableAction('edit', $plain)
            ->assertTableActionDataSet(['name.nl' => 'Antraciet', 'description.nl' => 'Mat'])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();
        $this->assertSame('Antraciet', $plain->fresh()->getTranslation('name', 'nl'));

        $manager()
            ->mountTableAction('edit', $double)
            ->assertTableActionDataSet(['name.en' => 'White', 'name.nl' => 'Wit'])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();
        $this->assertSame('White', $double->fresh()->getTranslation('name', 'en'));
        $this->assertSame('Structuur', $sub->fresh()->getTranslation('name', 'nl'));
    }

    public function test_3d_model_is_uploaded_and_choices_switch_its_parts(): void
    {
        Storage::fake('public');
        $product = $this->createProduct();
        $glb = UploadedFile::fake()->createWithContent('veranda.glb', file_get_contents(public_path('3d/OVAR;APING_az_v3.glb')));

        Livewire::withQueryParams(['product_id' => $product->id])
            ->test(CreateConfiguratorGroup::class)
            ->fillForm([
                'name' => ['en' => 'Roof'],
                'slug' => 'cycle-3d-roof',
                'step_number' => 1,
                'preview_type' => '3d',
            ])
            ->set('data.model_3d', [$glb])
            ->call('create')
            ->assertHasNoFormErrors();

        $roof = ConfiguratorGroup::where('slug', 'cycle-3d-roof')->firstOrFail();
        $this->assertSame('3d', $roof->preview_type);
        Storage::disk('public')->assertExists($roof->model_3d);
        $info = GlbModel::inspect($roof->model_3d);
        $this->assertContains('PART_roof_glass', $info['parts']);
        $this->assertContains('frame_aluminium', $info['materials']);
        // these parts are empty objects in this file: nothing to show
        $this->assertSame(['PART_curtains', 'PART_house_door', 'PART_house_wall', 'PART_side_wall'], $info['empty']);

        Livewire::test(EditConfiguratorGroup::class, ['record' => $roof->getRouteKey()])
            ->assertSuccessful()
            ->assertSee('PART_side_wall');

        // choices of the roof itself and of another quote product of the same product use that scene
        $colour = ConfiguratorGroup::create(['product_id' => $product->id, 'name' => ['en' => 'Colour'], 'slug' => 'cycle-3d-colour', 'step_number' => 2, 'is_active' => true]);
        $this->assertTrue($colour->sceneGroup()->is($roof));

        $manager = fn ($group) => Livewire::test(OptionsRelationManager::class, ['ownerRecord' => $group, 'pageClass' => EditConfiguratorGroup::class]);
        $manager($roof)->callTableAction('create', data: ['name' => ['en' => 'Glass roof'], 'model_parts' => ['PART_roof_glass'], 'is_default' => true, 'is_active' => true])->assertHasNoTableActionErrors();
        $manager($roof)->callTableAction('create', data: ['name' => ['en' => 'Open roof'], 'is_active' => true])->assertHasNoTableActionErrors();
        $manager($colour)->callTableAction('create', data: ['name' => ['en' => 'White'], 'color_code' => '#ffffff', 'model_material' => 'frame_aluminium', 'is_active' => true])->assertHasNoTableActionErrors();

        $glass = ConfiguratorOption::where('group_id', $roof->id)->where('is_default', true)->firstOrFail();
        $open = ConfiguratorOption::where('group_id', $roof->id)->where('is_default', false)->firstOrFail();
        $this->assertSame(['PART_roof_glass'], $glass->model_parts);

        $this->get(route('product.quote', 'cycle-veranda'))->assertOk()
            ->assertSee('data-quote-3d="' . asset('storage/' . $roof->model_3d) . '"', false)
            ->assertSee('quote-3d.js');

        $builder = Livewire::test(QuoteBuilder::class, ['productSlug' => 'cycle-veranda']);
        $state = $builder->instance()->sceneState;
        $this->assertSame(['PART_roof_glass'], $state['show']);
        $this->assertSame(['frame_aluminium' => '#ffffff'], $state['colors']);

        $builder->call('selectOption', $roof->id, $open->id);
        $state = $builder->instance()->sceneState;
        $this->assertSame([], $state['show']);
        $this->assertSame(['PART_roof_glass'], $state['hide']);
    }

    public function test_quote_page_keeps_the_2d_preview_without_a_3d_model(): void
    {
        $product = $this->createProduct();
        $group = $this->createQuoteProduct($product);
        $group->options()->create(['name' => ['en' => 'Glass'], 'is_active' => true]);

        $this->get(route('product.quote', 'cycle-veranda'))->assertOk()
            ->assertDontSee('data-quote-3d=', false)
            ->assertSee('veranda-preview-container', false);
    }
}
