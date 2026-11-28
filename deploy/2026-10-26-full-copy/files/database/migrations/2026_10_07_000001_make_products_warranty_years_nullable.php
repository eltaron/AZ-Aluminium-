<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Warranty is optional: a product without warranty years shows no warranty to customers. */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('warranty_years')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('warranty_years')->nullable(false)->default(10)->change();
        });
    }
};
