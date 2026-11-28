<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sales-quotation fields (Odoo-style): quote date, addresses, price list (system), payment
 * terms, tax totals; order lines get sections/notes, unit, tax, discount and cost price.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->date('quote_date')->nullable()->after('quote_number');
            $table->text('invoice_address')->nullable()->after('shipping_address');
            $table->text('delivery_address')->nullable()->after('invoice_address');
            $table->foreignId('price_list_product_id')->nullable()->after('delivery_address')
                ->constrained('products')->nullOnDelete();
            $table->string('payment_terms', 50)->nullable()->after('price_list_product_id');
            $table->decimal('tax_amount', 12, 2)->default(0)->after('discount_amount');
        });

        Schema::table('quote_items', function (Blueprint $table) {
            $table->string('display_type', 10)->default('product')->after('quote_id');
            $table->foreignId('configurator_group_id')->nullable()->after('product_id')
                ->constrained('configurator_groups')->nullOnDelete();
            $table->decimal('quantity', 12, 2)->default(1)->change();
            $table->string('unit', 20)->default('piece')->after('quantity');
            $table->decimal('discount_percent', 5, 2)->default(0)->after('unit_price');
            $table->decimal('tax_rate', 5, 2)->default(21)->after('discount_percent');
            $table->decimal('purchase_price', 12, 2)->default(0)->after('tax_rate');
        });
    }

    public function down(): void
    {
        Schema::table('quote_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('configurator_group_id');
            $table->dropColumn(['display_type', 'unit', 'discount_percent', 'tax_rate', 'purchase_price']);
            $table->integer('quantity')->default(1)->change();
        });
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('price_list_product_id');
            $table->dropColumn(['quote_date', 'invoice_address', 'delivery_address', 'payment_terms', 'tax_amount']);
        });
    }
};
