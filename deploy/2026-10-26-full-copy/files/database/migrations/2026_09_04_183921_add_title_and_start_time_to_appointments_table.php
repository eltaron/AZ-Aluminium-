<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'title')) {
                $table->string('title')->nullable()->after('assigned_to');
            }
            if (!Schema::hasColumn('appointments', 'start_time')) {
                $table->timestamp('start_time')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['title', 'start_time']);
        });
    }
};
