<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->json('submitted_availability')->nullable()->after('rejection_reason');
            $table->text('rejection_alternatives')->nullable()->after('submitted_availability');
            $table->timestamp('activated_at')->nullable()->after('rejected_at');
            $table->timestamp('review_started_at')->nullable()->after('activated_at');
        });
    }

    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn(['submitted_availability', 'rejection_alternatives', 'activated_at', 'review_started_at']);
        });
    }
};
