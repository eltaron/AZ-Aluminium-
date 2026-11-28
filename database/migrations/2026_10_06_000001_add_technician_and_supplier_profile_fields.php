<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Profile fields for technicians (users with the technician role) and what a supplier delivers. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'skills')) {
                $table->json('skills')->nullable()->after('vehicle_plate');
            }
            if (! Schema::hasColumn('users', 'hourly_rate')) {
                $table->decimal('hourly_rate', 10, 2)->nullable()->after('vehicle_plate');
            }
            if (! Schema::hasColumn('users', 'staff_notes')) {
                $table->text('staff_notes')->nullable()->after('vehicle_plate');
            }
        });

        Schema::table('suppliers', function (Blueprint $table) {
            if (! Schema::hasColumn('suppliers', 'supplies')) {
                $table->json('supplies')->nullable()->after('currency');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['skills', 'hourly_rate', 'staff_notes']);
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('supplies');
        });
    }
};
