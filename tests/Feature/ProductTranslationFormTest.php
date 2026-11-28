<?php

namespace Tests\Feature;

use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Support\TranslatablePayload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductTranslationFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['name' => 'Admin']));
    }

    protected function makeProduct(array $attributes = []): Product
    {
        $category = ProductCategory::create(['name' => ['en' => 'Verandas']]);

        return Product::create(array_merge([
            'name' => ['en' => 'Terrasoverkapping', 'nl' => 'Terrasoverkapping NL'],
            'category_id' => $category->id,
        ], $attributes));
    }

    public function test_edit_page_exposes_a_state_path_for_every_locale_and_group(): void
    {
        $product = $this->makeProduct();

        $state = Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertSuccessful()
            ->get('data');

        foreach (TranslatablePayload::locales() as $locale) {
            $this->assertArrayHasKey($locale, $state['technical_specs'], 'technical_specs.' . $locale);
            $this->assertArrayHasKey($locale, $state['faqs'], 'faqs.' . $locale);
            $this->assertArrayHasKey($locale, $state['success_stories'], 'success_stories.' . $locale);
            $this->assertArrayHasKey($locale, $state['options'], 'options.' . $locale);
            $this->assertArrayHasKey($locale, $state['name'], 'name.' . $locale);
        }
    }

    public function test_options_are_saved_per_locale(): void
    {
        $product = $this->makeProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm([
                'options' => [
                    'en' => [
                        ['label' => 'Powder coating', 'values' => ['RAL 7016', 'RAL 9005']],
                        ['label' => 'Glass type', 'values' => ['Tempered']],
                    ],
                    'ar' => [
                        ['label' => 'طلاء بودرة', 'values' => ['RAE 7016']],
                    ],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $saved = $product->fresh()->getTranslations('options');

        $this->assertSame('Powder coating', $saved['en'][0]['label']);
        $this->assertSame(['RAL 7016', 'RAL 9005'], $saved['en'][0]['values']);
        $this->assertSame('طلاء بودرة', $saved['ar'][0]['label']);
        $this->assertArrayNotHasKey('nl', $saved);
    }

    public function test_faqs_and_success_stories_are_saved_per_locale(): void
    {
        $product = $this->makeProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm([
                'faqs' => [
                    'en' => [['question' => 'Is it weatherproof?', 'answer' => 'Yes, fully.']],
                    'de' => [['question' => 'Ist es wetterfest?', 'answer' => 'Ja, vollstaendig.']],
                ],
                'success_stories' => [
                    'en' => [
                        ['image' => null, 'title' => 'Villa Rotterdam', 'location' => 'Rotterdam, NL'],
                    ],
                    'tr' => [
                        ['image' => null, 'title' => 'Villa Rotterdam TR', 'location' => 'Rotterdam, TR'],
                    ],
                ],
                'technical_specs' => [
                    'en' => ['Colour' => 'RAL 7016', 'Frame' => 'Aluminium 6063'],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $product->fresh();

        $faqs = $fresh->getTranslations('faqs');
        $stories = $fresh->getTranslations('success_stories');
        $specs = $fresh->getTranslations('technical_specs');

        $this->assertSame('Is it weatherproof?', $faqs['en'][0]['question']);
        $this->assertSame('Ist es wetterfest?', $faqs['de'][0]['question']);
        $this->assertSame('Villa Rotterdam', $stories['en'][0]['title']);
        $this->assertSame('Rotterdam, TR', $stories['tr'][0]['location']);
        $this->assertSame('Aluminium 6063', $specs['en']['Frame']);
    }

    public function test_english_is_required_but_other_locales_are_optional(): void
    {
        $product = $this->makeProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm([
                'faqs' => [
                    'en' => [['question' => '', 'answer' => '']],
                ],
            ])
            ->call('save')
            ->assertHasFormErrors(['faqs.en.0.question', 'faqs.en.0.answer']);
    }

    public function test_legacy_unlocalised_payload_is_loaded_under_english(): void
    {
        $product = $this->makeProduct();

        Product::withoutEvents(function () use ($product) {
            $product->forceFill([
                'technical_specs' => ['Kleur' => 'RAL 7016'],
                'faqs' => [['question' => 'Legacy?', 'answer' => 'Yes']],
                'success_stories' => [['title' => 'Legacy Story', 'location' => 'Legacy City']],
                'options' => [['label' => 'Legacy Group', 'values' => ['RAL 9005']]],
            ])->save();
        });

        $rawFaqs = json_decode($product->fresh()->getRawOriginal('faqs'), true);

        $this->assertSame([['question' => 'Legacy?', 'answer' => 'Yes']], $rawFaqs);

        $state = Livewire::test(EditProduct::class, ['record' => $product->fresh()->getRouteKey()])
            ->assertSuccessful()
            ->get('data');

        $this->assertSame(['Kleur' => 'RAL 7016'], $state['technical_specs']['en']);

        $this->assertSame('Legacy?', array_values($state['faqs']['en'])[0]['question']);
        $this->assertSame('Legacy Story', array_values($state['success_stories']['en'])[0]['title']);
        $this->assertSame('Legacy Group', array_values($state['options']['en'])[0]['label']);
        $this->assertSame([], $state['faqs']['ar']);
    }

    public function test_saving_a_legacy_product_upgrades_it_to_a_locale_map(): void
    {
        $product = $this->makeProduct();

        Product::withoutEvents(function () use ($product) {
            $product->forceFill([
                'faqs' => [['question' => 'Legacy?', 'answer' => 'Yes']],
            ])->save();
        });

        Livewire::test(EditProduct::class, ['record' => $product->fresh()->getRouteKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $saved = $product->fresh()->getTranslations('faqs');

        $this->assertSame('Legacy?', $saved['en'][0]['question']);
        $this->assertArrayNotHasKey('nl', $saved);
    }

    public function test_localized_accessors_return_the_active_locale(): void
    {
        $product = $this->makeProduct([
            'technical_specs' => ['en' => ['Colour' => 'Black'], 'ar' => ['Colour' => 'Aswad']],
            'faqs' => ['en' => [['question' => 'EN Q', 'answer' => 'EN A']], 'ar' => [['question' => 'AR Q', 'answer' => 'AR A']]],
            'success_stories' => ['en' => [['title' => 'EN Story', 'location' => 'Enschede']], 'ar' => [['title' => 'AR Story', 'location' => 'Tilburg']]],
            'options' => ['en' => [['label' => 'EN Group', 'values' => ['RAL 7016']]], 'ar' => [['label' => 'AR Group', 'values' => ['RAE 7016']]]],
        ]);

        $this->assertSame(['Colour' => 'Black'], $product->localizedTechnicalSpecs());

        app()->setLocale('ar');
        $product = $product->fresh();

        $this->assertSame(['Colour' => 'Aswad'], $product->localizedTechnicalSpecs());
        $this->assertSame('AR Q', $product->localizedFaqs()[0]['question']);
        $this->assertSame('AR Story', $product->localizedSuccessStories()[0]['title']);
        $this->assertSame('AR Group', $product->localizedOptions()[0]['label']);
    }

    public function test_localized_accessors_fall_back_to_english_when_locale_is_missing(): void
    {
        $product = $this->makeProduct([
            'technical_specs' => ['en' => ['Colour' => 'Black']],
            'options' => ['en' => [['label' => 'EN Group', 'values' => ['RAL 7016']]]],
        ]);

        app()->setLocale('tr');

        $this->assertSame(['Colour' => 'Black'], $product->fresh()->localizedTechnicalSpecs());
        $this->assertSame('EN Group', $product->fresh()->localizedOptions()[0]['label']);
    }

    public function test_product_page_renders_content_for_the_active_locale(): void
    {
        $product = $this->makeProduct([
            'technical_specs' => ['en' => ['Colour' => 'Black']],
            'options' => ['en' => [['label' => 'Powder coating', 'values' => ['RAL 7016']]]],
            'faqs' => ['en' => [['question' => 'Weatherproof?', 'answer' => 'Yes']]],
            'success_stories' => ['en' => [['title' => 'Villa Rotterdam', 'location' => 'Rotterdam']]],
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('product-detail', $product->slug))
            ->assertOk()
            ->assertSee('Powder coating')
            ->assertSee('RAL 7016')
            ->assertSee('Technical Specs')
            ->assertSee('Black')
            ->assertSee('Weatherproof?')
            ->assertSee('Success Stories With This System')
            ->assertSee('Villa Rotterdam')
            ->assertSee('Rotterdam');
    }

    public function test_product_page_switches_to_the_requested_locale(): void
    {
        $product = $this->makeProduct([
            'name' => ['en' => 'Terrasoverkapping', 'ar' => 'مظلة سطح'],
            'technical_specs' => ['en' => ['Colour' => 'Black'], 'ar' => ['اللون' => 'أسود']],
            'options' => ['en' => [['label' => 'Powder coating', 'values' => ['RAL 7016']]], 'ar' => [['label' => 'طلاء بودرة', 'values' => ['RAE 7016']]]],
            'faqs' => ['en' => [['question' => 'Weatherproof?', 'answer' => 'Yes']], 'ar' => [['question' => 'مقاوم للماء؟', 'answer' => 'نعم']]],
            'success_stories' => ['en' => [['title' => 'Villa Rotterdam', 'location' => 'Rotterdam']], 'ar' => [['title' => 'فيلا روتردام', 'location' => 'روتردام']]],
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'ar'])
            ->get(route('product-detail', $product->slug))
            ->assertOk()
            ->assertSee('طلاء بودرة')
            ->assertSee('RAE 7016')
            ->assertSee('مقاوم للماء؟')
            ->assertSee('فيلا روتردام')
            ->assertDontSee('RAL 7016');
    }

    public function test_success_story_carousel_shows_a_single_story_without_controls(): void
    {
        $product = $this->makeProduct([
            'success_stories' => ['en' => [['title' => 'Only Story', 'location' => 'Enschede']]],
            'is_active' => true,
        ]);

        $html = $this->withSession(['locale' => 'en'])
            ->get(route('product-detail', $product->slug))
            ->assertOk()
            ->getContent();

        // one story fills the row: nothing to navigate
        $this->assertStringContainsString('pdp-stories-track is-single', $html);
        $this->assertStringNotContainsString('class="pdp-stories-btn"', $html);
        $this->assertSame(1, substr_count($html, 'class="pdp-story"'));
        $this->assertStringContainsString('Only Story', $html);
    }

    public function test_success_story_carousel_renders_every_story(): void
    {
        $product = $this->makeProduct([
            'success_stories' => ['en' => [
                ['title' => 'Story One', 'location' => 'Enschede'],
                ['title' => 'Story Two', 'location' => 'Tilburg'],
                ['title' => 'Story Three', 'location' => 'Breda'],
            ]],
            'is_active' => true,
        ]);

        $html = $this->withSession(['locale' => 'en'])
            ->get(route('product-detail', $product->slug))
            ->assertOk()
            ->getContent();

        $this->assertSame(3, substr_count($html, 'class="pdp-story"'));
        $this->assertSame(3, substr_count($html, 'data-story-dot='));
        $this->assertSame(2, substr_count($html, 'class="pdp-stories-btn"'));
        $this->assertStringContainsString('Story Two', $html);
    }

    public function test_inactive_products_are_not_reachable(): void
    {
        $product = $this->makeProduct(['is_active' => false]);

        $this->get(route('product-detail', $product->slug))->assertNotFound();
    }
}