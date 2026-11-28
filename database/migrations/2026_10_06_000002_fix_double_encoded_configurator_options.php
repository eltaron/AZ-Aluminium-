<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Options copied by the old "Duplicate" action were saved with their JSON encoded twice:
 * technical_specs / attribute_values became a JSON string and name / description became
 * {"nl": "{\"en\": ...}"}. Unwrap them back to the original values.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('configurator_options')->orderBy('id')->each(function ($row) {
            $changes = [];

            foreach (['technical_specs', 'attribute_values'] as $field) {
                $value = $row->{$field} ?? null;
                if (! is_string($value) || $value === '') {
                    continue;
                }
                $decoded = json_decode($value, true);
                $nested = false;
                while (is_string($decoded)) {
                    $decoded = json_decode($decoded, true);
                    $nested = true;
                }
                if ($nested) {
                    $changes[$field] = is_array($decoded) ? json_encode($decoded, JSON_UNESCAPED_UNICODE) : null;
                }
            }

            foreach (['name', 'description'] as $field) {
                $value = $row->{$field} ?? null;
                if (! is_string($value) || $value === '') {
                    continue;
                }
                $decoded = json_decode($value, true);
                $nested = false;
                // {"nl": "{\"en\":\"Lamp\",...}"} -> {"en":"Lamp",...}
                while (is_array($decoded) && count($decoded) === 1 && is_string(reset($decoded))) {
                    $inner = json_decode(reset($decoded), true);
                    if (! is_array($inner) || $inner === [] || array_is_list($inner)) {
                        break;
                    }
                    $decoded = $inner;
                    $nested = true;
                }
                if ($nested) {
                    $changes[$field] = json_encode($decoded, JSON_UNESCAPED_UNICODE);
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
