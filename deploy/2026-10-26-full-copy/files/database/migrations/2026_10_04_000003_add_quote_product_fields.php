<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Configurator groups become "quote products": prices, units, VAT, image, the system
 * (website product) they belong to and translatable attributes; options are their
 * variants and hold a value per attribute. Price tiers get a system as well.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->string('image')->nullable()->after('icon');
            $table->decimal('sale_price', 12, 2)->default(0)->after('image');
            $table->decimal('purchase_price', 12, 2)->default(0)->after('sale_price');
            $table->string('sale_unit', 20)->default('m2')->after('purchase_price');
            $table->string('purchase_unit', 20)->default('m2')->after('sale_unit');
            $table->decimal('tax_rate', 5, 2)->default(21)->after('purchase_unit');
            $table->foreignId('product_id')->nullable()->after('tax_rate')
                ->constrained('products')->nullOnDelete();
            $table->json('product_attributes')->nullable()->after('product_id');
        });

        Schema::table('configurator_options', function (Blueprint $table) {
            $table->json('attribute_values')->nullable()->after('technical_specs');
        });

        Schema::table('configurator_pricing', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('id')
                ->constrained('products')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('configurator_pricing', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
        });
        Schema::table('configurator_options', function (Blueprint $table) {
            $table->dropColumn('attribute_values');
        });
        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
            $table->dropColumn(['image', 'sale_price', 'purchase_price', 'sale_unit', 'purchase_unit', 'tax_rate', 'product_attributes']);
        });
    }
};
