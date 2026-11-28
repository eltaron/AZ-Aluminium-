<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Every step a customer takes (account, quote request, acceptance, payment, ticket, ...)
        Schema::create('customer_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 40)->index();
            $table->json('data')->nullable();   // values for the translated text (name, ref, total, ...)
            $table->string('url')->nullable();  // admin page of the record
            $table->timestamp('created_at')->nullable()->index();
        });

        // admins get notifications in the language they use in the panel
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'locale')) {
                $table->string('locale', 5)->nullable()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_events');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('locale');
        });
    }
};
