<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('lifecycle_stage', 50)->default('lead')->after('status');
        });

        DB::table('customers')->update([
            'lifecycle_stage' => DB::raw("CASE status WHEN 'active' THEN 'won' WHEN 'inactive' THEN 'lost' ELSE 'lead' END"),
        ]);
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('lifecycle_stage');
        });
    }
};
