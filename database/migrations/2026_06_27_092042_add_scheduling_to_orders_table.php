<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->time('installation_time_start')->nullable()->after('installation_date');
            $table->time('installation_time_end')->nullable()->after('installation_time_start');
            $table->date('start_date')->nullable()->after('internal_notes');
            $table->date('end_date')->nullable()->after('start_date');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['installation_time_start', 'installation_time_end', 'start_date', 'end_date']);
        });
    }
};
