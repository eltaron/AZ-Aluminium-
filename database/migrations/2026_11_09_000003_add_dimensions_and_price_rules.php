<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - products.dimensions: which of width / depth / height a system's quote page asks for, and their range
 *   (null = the quote page settings).
 * - configurator_pricing.min_height / max_height: price rows can follow the height too
 *   (existing rows: 0 – 999 = any height, so their prices stay the same).
 * - configurator_groups.price_rules: raise a quote product's price by a percentage when a choice
 *   of an earlier step is selected.
 * - quote page settings for the height and the dimensions of the general quote page.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('dimensions')->nullable()->after('show_quote_prices');
        });

        Schema::table('configurator_pricing', function (Blueprint $table) {
            $table->decimal('min_height', 6, 2)->default(0)->after('max_depth');
            $table->decimal('max_height', 6, 2)->default(999)->after('min_height');
        });

        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->json('price_rules')->nullable()->after('product_attributes');
        });

        $settings = [
            'enabled_dimensions' => 'width,depth',
            'min_height' => '1',
            'max_height' => '4',
            'height_step' => '0.1',
            'default_height' => '2.5',
        ];
        foreach ($settings as $key => $value) {
            if (! DB::table('configurator_settings')->where('key', $key)->exists()) {
                DB::table('configurator_settings')->insert(['key' => $key, 'value' => $value, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('dimensions'));
        Schema::table('configurator_pricing', fn (Blueprint $table) => $table->dropColumn(['min_height', 'max_height']));
        Schema::table('configurator_groups', fn (Blueprint $table) => $table->dropColumn('price_rules'));
        DB::table('configurator_settings')->whereIn('key', ['enabled_dimensions', 'min_height', 'max_height', 'height_step', 'default_height'])->delete();
    }
};
