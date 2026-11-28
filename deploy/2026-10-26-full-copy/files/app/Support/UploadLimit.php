<?php

namespace App\Support;

/** Largest upload (in KB) the server really accepts, so the upload field refuses bigger files with a message. */
class UploadLimit
{
    public static function kilobytes(int $wanted): int
    {
        $limits = [$wanted, (int) floor(static::bytes((string) ini_get('upload_max_filesize')) / 1024), (int) floor(static::bytes((string) ini_get('post_max_size')) / 1024)];

        return max(1, min(array_filter($limits, fn ($kb) => $kb > 0)));
    }

    private static function bytes(string $value): int
    {
        $value = trim($value);
        if ($value === '' || $value === '-1' || $value === '0') {
            return 0; // no limit
        }
        $number = (float) $value;

        return (int) match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
