<?php

namespace Database\Seeders;

use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use App\Models\ConfiguratorSetting;
use Illuminate\Database\Seeder;

class ConfiguratorSeeder extends Seeder
{
    public function run(): void
    {
        ConfiguratorGroup::query()->delete();
        ConfiguratorOption::query()->delete();
        ConfiguratorPricing::query()->delete();
        ConfiguratorSetting::query()->delete();

        $this->seedGroups();
        $this->seedPricing();
        $this->seedSettings();
    }

    private function seedGroups(): void
    {
        $groups = [
            [
                'name' => 'Gutter',
                'slug' => 'gutter',
                'description' => 'Choose your gutter type',
                'icon' => 'heroicon-o-bars-3-bottom-left',
                'step_number' => 1,
                'min_selections' => 1,
                'max_selections' => 1,
                'sort_order' => 1,
                'options' => [
                    ['name' => 'Standard Gutter', 'description' => 'Standard aluminum gutter', 'image' => 'front/images/configurator/gutter-standard.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'Premium Gutter', 'description' => 'Premium oversized gutter', 'image' => 'front/images/configurator/gutter-premium.svg', 'price_adjustment' => 350, 'sort_order' => 2],
                    ['name' => 'Hidden Gutter', 'description' => 'Integrated hidden gutter system', 'image' => 'front/images/configurator/gutter-hidden.svg', 'price_adjustment' => 750, 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'Colour',
                'slug' => 'colour',
                'description' => 'Select your frame colour',
                'icon' => 'heroicon-o-swatch',
                'step_number' => 3,
                'min_selections' => 1,
                'max_selections' => 1,
                'sort_order' => 2,
                'options' => [
                    ['name' => 'RAL 9010 Pure White', 'description' => 'Classic white finish', 'color_code' => '#F5F5F0', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'RAL 9005 Jet Black', 'description' => 'Modern black finish', 'color_code' => '#0D0D0D', 'price_adjustment' => 200, 'sort_order' => 2],
                    ['name' => 'RAL 7016 Anthracite Grey', 'description' => 'Popular dark grey', 'color_code' => '#35383D', 'price_adjustment' => 200, 'sort_order' => 3],
                    ['name' => 'RAL 9001 Cream', 'description' => 'Warm cream tone', 'color_code' => '#F4E8C8', 'price_adjustment' => 200, 'sort_order' => 4],
                    ['name' => 'RAL 7035 Light Grey', 'description' => 'Light neutral grey', 'color_code' => '#C8C8C8', 'price_adjustment' => 200, 'sort_order' => 5],
                    ['name' => 'RAL 1019 Beige Grey', 'description' => 'Warm beige-grey', 'color_code' => '#C2B6A4', 'price_adjustment' => 200, 'sort_order' => 6],
                    ['name' => 'RAL 6009 Moss Green', 'description' => 'Natural green tone', 'color_code' => '#2E4A36', 'price_adjustment' => 200, 'sort_order' => 7],
                    ['name' => 'Anodized Silver', 'description' => 'Premium anodized finish', 'color_code' => '#B0B0B0', 'price_adjustment' => 400, 'sort_order' => 8],
                ],
            ],
            [
                'name' => 'Roof Material',
                'slug' => 'roof',
                'description' => 'Choose your roof type',
                'icon' => 'heroicon-o-square-3-stack-3d',
                'step_number' => 4,
                'min_selections' => 1,
                'max_selections' => 1,
                'sort_order' => 3,
                'options' => [
                    ['name' => 'Polycarbonate Clear', 'description' => 'Transparent polycarbonate panels', 'image' => 'front/images/configurator/roof-poly-clear.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'Polycarbonate Opal', 'description' => 'Frosted opal polycarbonate', 'image' => 'front/images/configurator/roof-poly-opal.svg', 'price_adjustment' => 150, 'sort_order' => 2],
                    ['name' => 'Polycarbonate Bronze', 'description' => 'Tinted bronze polycarbonate', 'image' => 'front/images/configurator/roof-poly-bronze.svg', 'price_adjustment' => 200, 'sort_order' => 3],
                    ['name' => 'Tempered Glass Clear', 'description' => '8mm tempered safety glass', 'image' => 'front/images/configurator/roof-glass-clear.svg', 'price_adjustment' => 1200, 'sort_order' => 4],
                    ['name' => 'Tempered Glass Tinted', 'description' => '8mm tinted tempered glass', 'image' => 'front/images/configurator/roof-glass-tinted.svg', 'price_adjustment' => 1500, 'sort_order' => 5],
                ],
            ],
            [
                'name' => 'Left Side',
                'slug' => 'left_side',
                'description' => 'Configure the left side',
                'icon' => 'heroicon-o-arrow-left',
                'step_number' => 5,
                'min_selections' => 1,
                'max_selections' => 1,
                'sort_order' => 4,
                'options' => [
                    ['name' => 'Open', 'description' => 'No side panels', 'image' => 'front/images/configurator/side-open.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'Glass Panel', 'description' => 'Single glass panel', 'image' => 'front/images/configurator/side-glass.svg', 'price_adjustment' => 800, 'sort_order' => 2],
                    ['name' => 'Half Glass Panel', 'description' => 'Half-height glass panel', 'image' => 'front/images/configurator/side-half-glass.svg', 'price_adjustment' => 500, 'sort_order' => 3],
                    ['name' => 'Aluminium Wall', 'description' => 'Solid aluminium side wall', 'image' => 'front/images/configurator/side-aluminium.svg', 'price_adjustment' => 600, 'sort_order' => 4],
                    ['name' => 'Sliding Glass', 'description' => 'Sliding glass door system', 'image' => 'front/images/configurator/side-sliding.svg', 'price_adjustment' => 2200, 'sort_order' => 5],
                ],
            ],
            [
                'name' => 'Right Side',
                'slug' => 'right_side',
                'description' => 'Configure the right side',
                'icon' => 'heroicon-o-arrow-right',
                'step_number' => 6,
                'min_selections' => 1,
                'max_selections' => 1,
                'sort_order' => 5,
                'options' => [
                    ['name' => 'Open', 'description' => 'No side panels', 'image' => 'front/images/configurator/side-open.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'Glass Panel', 'description' => 'Single glass panel', 'image' => 'front/images/configurator/side-glass.svg', 'price_adjustment' => 800, 'sort_order' => 2],
                    ['name' => 'Half Glass Panel', 'description' => 'Half-height glass panel', 'image' => 'front/images/configurator/side-half-glass.svg', 'price_adjustment' => 500, 'sort_order' => 3],
                    ['name' => 'Aluminium Wall', 'description' => 'Solid aluminium side wall', 'image' => 'front/images/configurator/side-aluminium.svg', 'price_adjustment' => 600, 'sort_order' => 4],
                    ['name' => 'Sliding Glass', 'description' => 'Sliding glass door system', 'image' => 'front/images/configurator/side-sliding.svg', 'price_adjustment' => 2200, 'sort_order' => 5],
                ],
            ],
            [
                'name' => 'Front',
                'slug' => 'front',
                'description' => 'Configure the front',
                'icon' => 'heroicon-o-arrow-up',
                'step_number' => 7,
                'min_selections' => 1,
                'max_selections' => 1,
                'sort_order' => 6,
                'options' => [
                    ['name' => 'Open', 'description' => 'No front panels', 'image' => 'front/images/configurator/front-open.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'Glass Panel', 'description' => 'Full glass front panel', 'image' => 'front/images/configurator/front-glass.svg', 'price_adjustment' => 1500, 'sort_order' => 2],
                    ['name' => 'Half Glass Panel', 'description' => 'Half-height glass front', 'image' => 'front/images/configurator/front-half-glass.svg', 'price_adjustment' => 900, 'sort_order' => 3],
                    ['name' => 'Sliding Glass', 'description' => 'Sliding glass doors', 'image' => 'front/images/configurator/front-sliding.svg', 'price_adjustment' => 3500, 'sort_order' => 4],
                    ['name' => 'Folding Glass', 'description' => 'Bi-fold glass wall', 'image' => 'front/images/configurator/front-folding.svg', 'price_adjustment' => 4500, 'sort_order' => 5],
                ],
            ],
            [
                'name' => 'Sun Protection',
                'slug' => 'sun_protection',
                'description' => 'Add sun protection',
                'icon' => 'heroicon-o-sun',
                'step_number' => 8,
                'min_selections' => 0,
                'max_selections' => 1,
                'sort_order' => 7,
                'options' => [
                    ['name' => 'None', 'description' => 'No sun protection', 'image' => 'front/images/configurator/sun-none.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'Integrated Blind', 'description' => 'Built-in roller blind', 'image' => 'front/images/configurator/sun-blind.svg', 'price_adjustment' => 1200, 'sort_order' => 2],
                    ['name' => 'Outdoor Awning', 'description' => 'Retractable awning', 'image' => 'front/images/configurator/sun-awning.svg', 'price_adjustment' => 1800, 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'Lighting',
                'slug' => 'lighting',
                'description' => 'Add integrated lighting',
                'icon' => 'heroicon-o-light-bulb',
                'step_number' => 9,
                'min_selections' => 0,
                'max_selections' => 1,
                'sort_order' => 8,
                'options' => [
                    ['name' => 'None', 'description' => 'No lighting', 'image' => 'front/images/configurator/light-none.svg', 'price_adjustment' => 0, 'is_default' => true, 'sort_order' => 1],
                    ['name' => 'LED Spot Lights', 'description' => '4x LED spot lights', 'image' => 'front/images/configurator/light-spots.svg', 'price_adjustment' => 450, 'sort_order' => 2],
                    ['name' => 'LED Strip Light', 'description' => 'Ambient LED strip', 'image' => 'front/images/configurator/light-strip.svg', 'price_adjustment' => 650, 'sort_order' => 3],
                    ['name' => 'Premium LED System', 'description' => 'Spots + strip + dimmer', 'image' => 'front/images/configurator/light-premium.svg', 'price_adjustment' => 1100, 'sort_order' => 4],
                ],
            ],
        ];

        foreach ($groups as $groupData) {
            $options = $groupData['options'];
            unset($groupData['options']);

            $group = ConfiguratorGroup::create($groupData);

            foreach ($options as $optionData) {
                $group->options()->create($optionData);
            }
        }
    }

    private function seedPricing(): void
    {
        $pricingTiers = [
            ['min_width' => 2, 'max_width' => 4, 'min_depth' => 2, 'max_depth' => 3, 'base_price' => 2800, 'price_per_m2' => 0],
            ['min_width' => 2, 'max_width' => 4, 'min_depth' => 3, 'max_depth' => 4, 'base_price' => 3200, 'price_per_m2' => 0],
            ['min_width' => 2, 'max_width' => 4, 'min_depth' => 4, 'max_depth' => 6, 'base_price' => 3600, 'price_per_m2' => 180],
            ['min_width' => 4, 'max_width' => 6, 'min_depth' => 2, 'max_depth' => 3, 'base_price' => 3400, 'price_per_m2' => 0],
            ['min_width' => 4, 'max_width' => 6, 'min_depth' => 3, 'max_depth' => 4, 'base_price' => 3900, 'price_per_m2' => 0],
            ['min_width' => 4, 'max_width' => 6, 'min_depth' => 4, 'max_depth' => 6, 'base_price' => 4500, 'price_per_m2' => 200],
            ['min_width' => 6, 'max_width' => 8, 'min_depth' => 2, 'max_depth' => 3, 'base_price' => 4200, 'price_per_m2' => 0],
            ['min_width' => 6, 'max_width' => 8, 'min_depth' => 3, 'max_depth' => 4, 'base_price' => 4800, 'price_per_m2' => 0],
            ['min_width' => 6, 'max_width' => 8, 'min_depth' => 4, 'max_depth' => 6, 'base_price' => 5500, 'price_per_m2' => 220],
            ['min_width' => 8, 'max_width' => 12, 'min_depth' => 2, 'max_depth' => 3, 'base_price' => 5200, 'price_per_m2' => 0],
            ['min_width' => 8, 'max_width' => 12, 'min_depth' => 3, 'max_depth' => 4, 'base_price' => 6000, 'price_per_m2' => 0],
            ['min_width' => 8, 'max_width' => 12, 'min_depth' => 4, 'max_depth' => 6, 'base_price' => 7000, 'price_per_m2' => 250],
        ];

        foreach ($pricingTiers as $tier) {
            ConfiguratorPricing::create($tier);
        }
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'min_width', 'value' => '2'],
            ['key' => 'max_width', 'value' => '12'],
            ['key' => 'min_depth', 'value' => '2'],
            ['key' => 'max_depth', 'value' => '6'],
            ['key' => 'default_width', 'value' => '4'],
            ['key' => 'default_depth', 'value' => '3'],
            ['key' => 'width_step', 'value' => '0.5'],
            ['key' => 'depth_step', 'value' => '0.5'],
            ['key' => 'company_name', 'value' => 'AZ Aluminium'],
            ['key' => 'vat_rate', 'value' => '21'],
            ['key' => 'currency', 'value' => 'EUR'],
            ['key' => 'currency_symbol', 'value' => '€'],
        ];

        foreach ($settings as $setting) {
            ConfiguratorSetting::create($setting);
        }
    }
}
