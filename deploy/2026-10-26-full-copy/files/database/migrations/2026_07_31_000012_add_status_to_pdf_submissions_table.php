<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdf_submissions', function (Blueprint $table) {
            $table->string('status')->default('draft')->after('language');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('pdf_submissions', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
