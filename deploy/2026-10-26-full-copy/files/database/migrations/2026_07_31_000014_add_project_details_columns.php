<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->json('technical_specs')->nullable()->after('notes');
            $table->json('features')->nullable()->after('technical_specs');
            $table->json('challenge')->nullable()->after('features');
            $table->json('solution')->nullable()->after('challenge');
            $table->json('result')->nullable()->after('solution');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['technical_specs', 'features', 'challenge', 'solution', 'result']);
        });
    }
};
