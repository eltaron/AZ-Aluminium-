<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_type_finishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('system_type_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('color_code')->nullable();
            $table->decimal('price_adjustment', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_type_finishes');
    }
};
