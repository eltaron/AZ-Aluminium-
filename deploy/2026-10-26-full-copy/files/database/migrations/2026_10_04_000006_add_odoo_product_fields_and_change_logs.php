<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Odoo-style product card for quote products (reference, barcode, type, sold/purchased flags,
 * favourite, vendor tax, internal notes) and a generic change log ("chatter").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->string('reference', 100)->nullable()->after('slug')->index();
            $table->string('barcode', 100)->nullable()->after('reference');
            $table->string('product_type', 20)->default('goods')->after('barcode');
            $table->boolean('can_be_sold')->default(true)->after('product_type');
            $table->boolean('can_be_purchased')->default(true)->after('can_be_sold');
            $table->boolean('is_favorite')->default(false)->after('can_be_purchased');
            $table->decimal('purchase_tax_rate', 5, 2)->default(21)->after('tax_rate');
            $table->text('internal_notes')->nullable()->after('product_attributes');
        });

        Schema::create('change_logs', function (Blueprint $table) {
            $table->id();
            $table->morphs('loggable');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20)->default('change'); // created | change | note
            $table->string('field')->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->text('body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_logs');
        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->dropColumn(['reference', 'barcode', 'product_type', 'can_be_sold', 'can_be_purchased', 'is_favorite', 'purchase_tax_rate', 'internal_notes']);
        });
    }
};
