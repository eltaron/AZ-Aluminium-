<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Fields the vendor portal forms send but the tables did not have. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (! Schema::hasColumn('suppliers', 'postal_code')) {
                $table->string('postal_code', 20)->nullable()->after('city');
            }
            if (! Schema::hasColumn('suppliers', 'website')) {
                $table->string('website')->nullable()->after('mobile');
            }
        });
        Schema::table('supplier_quotes', function (Blueprint $table) {
            // vendor's pricing breakdown (subtotal, discount %, VAT %) and the filled order form
            $table->json('details')->nullable()->after('notes');
            $table->date('valid_until')->nullable()->after('details');
        });
    }

    public function down(): void
    {
        Schema::table('supplier_quotes', function (Blueprint $table) {
            $table->dropColumn(['details', 'valid_until']);
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn(['postal_code', 'website']);
        });
    }
};
