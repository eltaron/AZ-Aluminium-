<?php

use App\Models\CrmStage;
use App\Models\Customer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('crm_stage_id')->nullable()->after('assigned_to');

            $table->foreign('crm_stage_id')
                ->references('id')
                ->on('crm_stages')
                ->nullOnDelete();
        });

        $stages = [];

        foreach (config('customer_lifecycle.stages', []) as $key => $stage) {
            $stages[$key] = CrmStage::create([
                'name' => $stage['label']['en'] ?? ucfirst($key),
                'color' => $stage['color'] ?? '#9ca3af',
                'sort_order' => count($stages),
                'is_active' => true,
            ]);
        }

        foreach (Customer::withTrashed()->get(['id', 'lifecycle_stage']) as $customer) {
            $stageId = $stages[$customer->lifecycle_stage ?? '']?->id ?? null;

            if ($stageId) {
                $customer->forceFill(['crm_stage_id' => $stageId])->saveQuietly();
            }
        }
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['crm_stage_id']);
            $table->dropColumn('crm_stage_id');
        });
    }
};