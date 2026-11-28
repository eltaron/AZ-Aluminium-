<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_definition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('form_fields')->nullOnDelete();
            $table->string('key');
            $table->string('field_type'); // section, heading, text, number, date, textarea, radio, checkbox, select, photo
            $table->string('label')->nullable();
            $table->json('labels')->nullable();
            $table->string('placeholder')->nullable();
            $table->string('helper')->nullable();
            $table->string('unit')->nullable();
            $table->json('options')->nullable();
            $table->json('depends_on')->nullable(); // {key, value} — reveal when parent field key equals value ('*' = any value)
            $table->boolean('required')->default(false);
            $table->boolean('is_multiple')->default(false);
            $table->string('default_value')->nullable();
            $table->json('attributes')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['form_definition_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
