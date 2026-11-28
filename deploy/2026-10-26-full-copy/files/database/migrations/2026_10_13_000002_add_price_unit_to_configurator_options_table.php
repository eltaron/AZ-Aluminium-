<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configurator_options', function (Blueprint $table) {
            // how price_adjustment counts: fixed amount, per m², per metre of width / depth, or % of the veranda price
            $table->string('price_unit', 20)->default('fixed')->after('price_adjustment');
        });
    }

    public function down(): void
    {
        Schema::table('configurator_options', function (Blueprint $table) {
            $table->dropColumn('price_unit');
        });
    }
};
