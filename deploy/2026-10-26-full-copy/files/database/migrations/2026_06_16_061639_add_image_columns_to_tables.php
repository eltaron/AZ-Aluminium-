<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('product_images')->nullable()->after('options');
            $table->json('product_thumbnails')->nullable()->after('product_images');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->json('project_photos')->nullable()->after('notes');
            $table->json('project_documents')->nullable()->after('project_photos');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('company_logos')->nullable()->after('rating');
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->string('profile_photos')->nullable()->after('sort_order');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('service_images')->nullable()->after('sort_order');
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->json('gallery_images')->nullable()->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['product_images', 'product_thumbnails']);
        });
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['project_photos', 'project_documents']);
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn('company_logos');
        });
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('profile_photos');
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('service_images');
        });
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->dropColumn('gallery_images');
        });
    }
};
