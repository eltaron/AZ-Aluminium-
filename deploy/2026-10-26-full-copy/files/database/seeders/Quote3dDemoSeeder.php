<?php

namespace Database\Seeders;

use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Two test products whose quote page shows a 3D scene (files from public/3d). The steps are the
 * general quote products (roof, colour, gutter, sun protection, lighting), whose choices are linked
 * here to the parts and materials of the scene; the pergola adds its own "mounting" step (back wall).
 * Safe to run again: matched by slug / English name.
 *   php artisan db:seed --class=Quote3dDemoSeeder
 */
class Quote3dDemoSeeder extends Seeder
{
    private function t(string $en, string $nl, string $ar): array
    {
        return compact('en', 'nl', 'ar');
    }

    public function run(): void
    {
        DB::transaction(function () {
            $category = ProductCategory::firstOrCreate(['slug' => 'verandas'], ['name' => ['en' => 'Verandas', 'nl' => "Veranda's"], 'is_active' => true]);

            $this->product($category, '3d-test-veranda', $this->t('3D test veranda', '3D test veranda', 'فيراندا تجربة 3D'), 'OVAR;APING_az_v3.glb', 'veranda-az-v3.glb');

            $pergola = $this->product($category, '3d-test-pergola', $this->t('3D test pergola', '3D test pergola', 'برجولة تجربة 3D'), 'pergola_az_v4.glb', 'pergola-az-v4.glb');
            $this->steps($pergola, 'mounting', $this->t('Mounting', 'Montage', 'التركيب'), 2, [
                [$this->t('Against the house wall', 'Tegen de gevel', 'على حيطة البيت'), 0, ['PART_back_wall'], true],
                [$this->t('Free-standing', 'Vrijstaand', 'قائمة بذاتها'), 350, [], false],
            ]);

            $this->linkGeneralQuoteProducts();
        });
    }

    /**
     * A product, its price list and the quote product holding its 3D scene (no choices of its
     * own, so it is not a step).
     */
    private function product(ProductCategory $category, string $slug, array $name, string $source, string $file): Product
    {
        $product = Product::updateOrCreate(['slug' => $slug], ['category_id' => $category->id, 'name' => $name, 'is_active' => true, 'warranty_years' => 10]);
        ConfiguratorPricing::updateOrCreate(
            ['product_id' => $product->id, 'min_width' => 0, 'min_depth' => 0],
            ['max_width' => 12, 'max_depth' => 6, 'base_price' => 1500, 'price_per_m2' => 180, 'price_unit' => 'm2'],
        );

        // product card image: a render of the 3D scene (public/3d/images)
        if (file_exists($render = public_path("3d/images/product-{$slug}.png"))) {
            $product->clearMediaCollection('product_thumbnails');
            $product->addMedia($render)->preservingOriginal()->toMediaCollection('product_thumbnails');
        }

        $model = 'quote-products/3d/' . $file;
        Storage::disk('public')->put($model, file_get_contents(public_path('3d/' . $source)));

        // test steps of an earlier version of this seeder: the general quote products are used now
        ConfiguratorGroup::where('product_id', $product->id)->where('slug', 'like', $slug . '-%')
            ->whereNotIn('slug', [$slug . '-scene', $slug . '-mounting'])
            ->each(function (ConfiguratorGroup $group) {
                $group->allOptions()->delete();
                $group->delete();
            });

        $scene = ConfiguratorGroup::updateOrCreate(
            ['slug' => $slug . '-scene'],
            ['product_id' => $product->id, 'name' => $this->t('3D model', '3D-model', 'موديل 3D'), 'step_number' => 1, 'is_active' => true, 'preview_type' => '3d', 'model_3d' => $model],
        );
        $scene->allOptions()->delete();

        return $product;
    }

    private function steps(Product $product, string $key, array $name, int $step, array $options): void
    {
        $group = ConfiguratorGroup::updateOrCreate(
            ['slug' => $product->slug . '-' . $key],
            ['product_id' => $product->id, 'name' => $name, 'step_number' => $step, 'is_active' => true, 'preview_type' => '2d', 'model_3d' => null],
        );
        $group->allOptions()->delete();
        foreach ($options as $j => [$optionName, $price, $parts, $default]) {
            $group->allOptions()->create([
                'name' => $optionName,
                'image' => $this->image("{$group->slug}-{$j}.png"),
                'price_adjustment' => $price,
                'price_unit' => 'fixed',
                'model_parts' => $parts ?: null,
                'is_default' => $default,
                'sort_order' => $j,
                'is_active' => true,
            ]);
        }
    }

    /**
     * Quote products (by slug; most are general, shown on every quote page) → parts / materials of the 3D scenes.
     * [group slug => [choice name => [parts, material, colour]]]; sub-options under 'Choice/Sub', names in any
     * language, alternatives separated by |.
     */
    private function linkGeneralQuoteProducts(): void
    {
        $links = [
            'roof' => [
                'Polycarbonate' => [['PART_roof_glass']],
                'Polycarbonate/Opal|حليبي' => [[], 'glass_clear', '#F4F1E8'],
                'Polycarbonate/Clear|شفاف' => [[], 'glass_clear', '#FFFFFF'],
                'Polycarbonate/Bronze' => [[], 'glass_clear', '#B08A5A'],
                'Laminated glass' => [['PART_roof_glass']],
                'Laminated glass/Clear' => [[], 'glass_clear', '#FFFFFF'],
                'Laminated glass/Tinted' => [[], 'glass_clear', '#6E7F86'],
            ],
            'colour' => collect(['Anthracite RAL 7016', 'Black RAL 9005', 'Cream white RAL 9001', 'Traffic white RAL 9016', 'Anodised silver'])
                ->mapWithKeys(fn ($name) => [$name => [[], 'frame_aluminium']])->all(),
            'gutter' => [
                'Standard gutter' => [['PART_gutter']],
                'Premium gutter' => [['PART_gutter']],
            ],
            'sun_protection' => [
                'Zip screen' => [['PART_curtains']],
            ],
            'lighting' => [
                'LED spots' => [['PART_led_lights']],
                'LED strip' => [['PART_led_lights']],
                'LED strip/Warm white' => [[], 'led_warm', '#FFD08A'],
                'LED strip/RGB colours with app' => [[], 'led_warm', '#8A6CFF'],
                'Premium lighting' => [['PART_led_lights']],
            ],
        ];

        foreach ($links as $slug => $choices) {
            $group = ConfiguratorGroup::where('slug', $slug)->first();
            if (! $group) {
                continue;
            }
            $options = $group->allOptions()->get();
            foreach ($choices as $path => $link) {
                [$parentName, $subName] = array_pad(explode('/', $path, 2), 2, null);
                $named = fn (ConfiguratorOption $o, string $names) => (bool) array_intersect(explode('|', $names), array_filter($o->getTranslations('name')));
                $option = $options->first(fn (ConfiguratorOption $o) => ! $o->parent_id && $named($o, $parentName));
                if ($option && $subName) {
                    $option = $options->first(fn (ConfiguratorOption $o) => $o->parent_id === $option->id && $named($o, $subName));
                }
                if (! $option) {
                    continue;
                }
                $option->update(array_filter([
                    'model_parts' => $link[0] ?: null,
                    'model_material' => $link[1] ?? null,
                    // keep the colour of a colour choice; sub-options get the tint they paint
                    'color_code' => $option->color_code ?: ($link[2] ?? null),
                ], fn ($v) => $v !== null) + ['model_parts' => $link[0] ?: null]);
            }
        }
    }

    /** Choice image rendered from the 3D scene with that choice applied (public/3d/images), copied to storage. */
    private function image(string $file): ?string
    {
        if (! file_exists($source = public_path('3d/images/' . $file))) {
            return null;
        }
        Storage::disk('public')->put('configurator-options/3d-demo/' . $file, file_get_contents($source));

        return 'configurator-options/3d-demo/' . $file;
    }
}
