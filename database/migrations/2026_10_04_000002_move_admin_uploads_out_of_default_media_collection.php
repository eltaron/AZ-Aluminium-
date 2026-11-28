<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Admin upload fields had no collection set, so their files landed in the "default"
 * media collection that the website never reads. Move them where they belong.
 * (File paths do not depend on the collection, so only the label changes.)
 */
return new class extends Migration
{
    public function up(): void
    {
        $default = fn (string $model) => DB::table('media')->where('model_type', $model)->where('collection_name', 'default');

        // Products: PDFs were brochures, everything else product images.
        $default('App\\Models\\Product')->where('mime_type', 'application/pdf')->update(['collection_name' => 'product_brochures']);
        $default('App\\Models\\Product')->update(['collection_name' => 'product_images']);

        // Gallery items only had the gallery image upload.
        $default('App\\Models\\GalleryItem')->update(['collection_name' => 'gallery_images']);

        // Projects only had the "Documents" upload field before the Photos tab existed.
        $default('App\\Models\\Project')->update(['collection_name' => 'project_documents']);
    }

    public function down(): void
    {
        // Not reversible: the original (wrong) collection carried no information.
    }
};
