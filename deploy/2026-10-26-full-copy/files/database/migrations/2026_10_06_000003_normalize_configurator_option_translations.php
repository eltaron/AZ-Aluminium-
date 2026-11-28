<?php

use App\Filament\Support\Translatable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Store every variant name / description as a flat {"en": "...", "nl": "..."} map: values copied
 * by the old "Duplicate" action could be encoded twice or nested, which broke the Variants table.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('configurator_options')->orderBy('id')->each(function ($row) {
            $changes = [];
            foreach (['name', 'description'] as $field) {
                $raw = $row->{$field};
                if (! is_string($raw) || $raw === '' || json_decode($raw) === null) {
                    continue; // empty or legacy plain text: already handled when read
                }
                $normalized = json_encode(Translatable::normalizeLocaleMap($raw), JSON_UNESCAPED_UNICODE);
                if ($normalized !== json_encode(json_decode($raw, true), JSON_UNESCAPED_UNICODE)) {
                    $changes[$field] = $normalized === '[]' ? null : $normalized;
                }
            }
            if ($changes) {
                DB::table('configurator_options')->where('id', $row->id)->update($changes);
            }
        });
    }

    public function down(): void
    {
        //
    }
};
