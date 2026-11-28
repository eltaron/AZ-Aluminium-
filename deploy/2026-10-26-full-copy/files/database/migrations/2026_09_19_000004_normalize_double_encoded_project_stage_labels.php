<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Some project stage labels were stored as a JSON-encoded JSON string
     * (double encoded), which broke per-locale rendering. Normalise them to a
     * single JSON object keyed by locale.
     */
    public function up(): void
    {
        DB::table('project_stages')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                $raw = $row->label;

                if ($raw === null || $raw === '') {
                    continue;
                }

                $decoded = json_decode($raw, true);

                if (json_last_error() !== JSON_ERROR_NONE || ! is_string($decoded)) {
                    continue;
                }

                $inner = json_decode($decoded, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($inner)) {
                    DB::table('project_stages')->where('id', $row->id)->update([
                        'label' => json_encode($inner, JSON_UNESCAPED_UNICODE),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // One-way data normalisation.
    }
};
