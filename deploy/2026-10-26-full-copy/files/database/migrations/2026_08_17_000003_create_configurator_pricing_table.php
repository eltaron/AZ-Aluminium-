<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configurator_pricing', function (Blueprint $table) {
            $table->id();
            $table->decimal('min_width', 5, 2);
            $table->decimal('max_width', 5, 2);
            $table->decimal('min_depth', 5, 2);
            $table->decimal('max_depth', 5, 2);
            $table->decimal('base_price', 12, 2)->default(0);
            $table->decimal('price_per_m2', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configurator_pricing');
    }
};
