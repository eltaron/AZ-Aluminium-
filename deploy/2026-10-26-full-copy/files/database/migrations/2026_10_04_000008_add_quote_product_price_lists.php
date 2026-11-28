<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Price lists for quote products (and their variants), next to the system (width × depth) lists.
 * price = base_price + price_per_m2 × quantity, where quantity depends on price_unit:
 * m2 = width × depth, width = running metres of width, depth = running metres of depth, piece = none.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configurator_pricing', function (Blueprint $table) {
            $table->foreignId('group_id')->nullable()->after('product_id')->constrained('configurator_groups')->cascadeOnDelete();
            $table->foreignId('option_id')->nullable()->after('group_id')->constrained('configurator_options')->cascadeOnDelete();
            $table->string('price_unit', 10)->default('m2')->after('price_per_m2');
        });
    }

    public function down(): void
    {
        Schema::table('configurator_pricing', function (Blueprint $table) {
            $table->dropConstrainedForeignId('option_id');
            $table->dropConstrainedForeignId('group_id');
            $table->dropColumn('price_unit');
        });
    }
};
