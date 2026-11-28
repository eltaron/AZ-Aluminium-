<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quote products: a flag to hide one from the customer quote request page, and a link to
 * several systems (pivot) instead of one. No systems linked = general (every system).
 * The old configurator_groups.product_id is copied into the pivot and no longer used.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn("configurator_groups", "show_in_customer_quote")) Schema::table('configurator_groups', function (Blueprint $table) {
            $table->boolean('show_in_customer_quote')->default(true)->after('is_active');
        });

        Schema::dropIfExists('configurator_group_product');

        Schema::create('configurator_group_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('configurator_group_id')->constrained('configurator_groups')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unique(['configurator_group_id', 'product_id'], 'cg_product_unique');
        });

        DB::statement('INSERT INTO configurator_group_product (configurator_group_id, product_id)
            SELECT id, product_id FROM configurator_groups WHERE product_id IS NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('configurator_group_product');

        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->dropColumn('show_in_customer_quote');
        });
    }
};
