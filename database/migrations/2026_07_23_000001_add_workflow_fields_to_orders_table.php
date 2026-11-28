<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->date('quote_expiry_date')->nullable()->after('installation_date');
            $table->string('price_list')->nullable()->after('quote_expiry_date');
            $table->string('payment_terms')->nullable()->after('price_list');
            $table->string('language', 5)->default('en')->after('payment_terms');
            $table->text('customer_notes')->nullable()->after('language');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['quote_expiry_date', 'price_list', 'payment_terms', 'language', 'customer_notes']);
        });
    }
};
