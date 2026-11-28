<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->string('channel')->nullable()->after('conversation_id');
            $table->json('payload')->nullable()->after('status');
            $table->string('from')->nullable()->after('payload');

            $table->index(['channel', 'direction']);
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['channel', 'direction']);
            $table->dropColumn(['channel', 'payload', 'from']);
        });
    }
};
