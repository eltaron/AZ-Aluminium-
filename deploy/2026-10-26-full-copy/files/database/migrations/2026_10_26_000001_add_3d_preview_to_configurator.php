<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configurator_groups', function (Blueprint $table) {
            // quote page preview: a 2D image or a 3D scene (.glb) with one node per part
            $table->string('preview_type', 10)->default('2d')->after('image');
            $table->string('model_3d')->nullable()->after('preview_type');
        });

        Schema::table('configurator_options', function (Blueprint $table) {
            // parts of the 3D scene shown while this choice is selected, and the material its colour paints
            $table->json('model_parts')->nullable()->after('color_code');
            $table->string('model_material')->nullable()->after('model_parts');
        });
    }

    public function down(): void
    {
        Schema::table('configurator_groups', function (Blueprint $table) {
            $table->dropColumn(['preview_type', 'model_3d']);
        });

        Schema::table('configurator_options', function (Blueprint $table) {
            $table->dropColumn(['model_parts', 'model_material']);
        });
    }
};
