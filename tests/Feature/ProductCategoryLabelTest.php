<?php

namespace Tests\Feature;

use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductCategoryLabelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['name' => 'Admin']));
    }

    public function test_name_falls_back_to_english_when_current_locale_is_null(): void
    {
        $category = ProductCategory::create([
            'name' => ['en' => 'Window & Door Frames', 'ar' => null, 'nl' => null, 'de' => null, 'fr' => null, 'tr' => null],
        ]);

        $this->assertSame('Window & Door Frames', $category->fresh()->name);
    }

    public function test_name_returns_empty_string_when_all_locales_are_blank(): void
    {
        $category = ProductCategory::create([
            'name' => ['en' => null, 'nl' => null],
        ]);

        $this->assertSame('', $category->fresh()->name);
    }

    public function test_product_edit_page_renders_with_null_locale_categories(): void
    {
        $category = ProductCategory::create([
            'name' => ['en' => 'Window & Door Frames', 'ar' => null, 'nl' => null],
        ]);

        $product = Product::create([
            'name' => ['en' => 'Frame Test'],
            'category_id' => $category->id,
        ]);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertSuccessful();
    }

    public function test_product_edit_page_renders_when_category_name_is_fully_empty(): void
    {
        $category = ProductCategory::create(['name' => ['en' => null]]);

        $product = Product::create([
            'name' => ['en' => 'Frame Test 2'],
            'category_id' => $category->id,
        ]);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertSuccessful();
    }

    public function test_record_label_helper_never_returns_null(): void
    {
        $category = ProductCategory::create(['name' => ['en' => null]]);

        $label = \App\Support\RecordLabel::make($category, 'name', ['slug']);

        $this->assertIsString($label);
        $this->assertNotSame('', $label);
    }
}