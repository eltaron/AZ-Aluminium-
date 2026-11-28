<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Every gallery item that already existed was publicly visible before the
     * per-image "show on homepage" flag was introduced, so keep them visible.
     * New uploads (admin or customer) start hidden until they are explicitly
     * enabled.
     */
    public function up(): void
    {
        DB::table('gallery_items')->update(['show_on_homepage' => true]);
    }

    public function down(): void
    {
        // One-way data backfill.
    }
};
