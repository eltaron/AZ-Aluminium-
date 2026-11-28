<?php

namespace App\Support;

class RecordLabel
{
    public static function make(mixed $record, ?string $attribute = null, array $fallbacks = []): string
    {
        $value = $attribute ? data_get($record, $attribute) : null;

        if (blank($value) && is_object($record)) {
            foreach ($fallbacks as $candidate) {
                $value = data_get($record, $candidate);

                if (filled($value)) {
                    break;
                }
            }
        }

        if (blank($value) && is_object($record) && isset($record->id)) {
            $value = '#' . $record->id;
        }

        return filled($value) ? (string) $value : '#' . (is_object($record) ? ($record->id ?? '?') : '?');
    }
}