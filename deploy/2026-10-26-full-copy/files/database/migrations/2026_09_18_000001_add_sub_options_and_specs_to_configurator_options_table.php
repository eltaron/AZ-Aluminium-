<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configurator_options', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('group_id')->constrained('configurator_options')->cascadeOnDelete();
            $table->json('technical_specs')->nullable()->after('color_code');
        });
    }

    public function down(): void
    {
        Schema::table('configurator_options', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn('technical_specs');
        });
    }
};