<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Reads the part and material names of a 3D scene (.glb) on the public disk, so the admin
 * picks them from a list instead of typing them.
 */
class GlbModel
{
    /** @return array{parts: list<string>, empty: list<string>, materials: list<string>} */
    public static function inspect(?string $path): array
    {
        $empty = ['parts' => [], 'empty' => [], 'materials' => []];
        if (blank($path) || ! Storage::disk('public')->exists($path)) {
            return $empty;
        }

        $json = self::json(Storage::disk('public')->path($path));
        if (! $json) {
            return $empty;
        }

        // the parts are the top-level nodes of the scene (PART_roof_glass, PART_side_wall, ...)
        $nodes = $json['nodes'] ?? [];
        $scene = $json['scenes'][$json['scene'] ?? 0] ?? null;
        $roots = $scene['nodes'] ?? array_keys($nodes);

        // a part with no mesh inside (an empty object in Blender) can never be seen
        $hasMesh = function (int $i, int $depth = 0) use (&$hasMesh, $nodes): bool {
            return isset($nodes[$i]['mesh'])
                || ($depth < 32 && collect($nodes[$i]['children'] ?? [])->contains(fn ($c) => $hasMesh($c, $depth + 1)));
        };

        return [
            'parts' => collect($roots)->map(fn ($i) => $nodes[$i]['name'] ?? null)->filter()->unique()->values()->all(),
            'empty' => collect($roots)->reject(fn ($i) => $hasMesh($i))->map(fn ($i) => $nodes[$i]['name'] ?? null)->filter()->values()->all(),
            'materials' => collect($json['materials'] ?? [])->pluck('name')->filter()->unique()->values()->all(),
        ];
    }

    /** The JSON chunk of a binary glTF file (header: magic, version, length; then chunk length + type). */
    private static function json(string $file): ?array
    {
        $handle = @fopen($file, 'rb');
        if (! $handle) {
            return null;
        }
        $header = fread($handle, 20);
        $json = null;
        if (strlen($header) === 20 && substr($header, 0, 4) === 'glTF' && substr($header, 16, 4) === 'JSON') {
            $length = unpack('V', substr($header, 12, 4))[1];
            $json = json_decode((string) fread($handle, $length), true);
        }
        fclose($handle);

        return is_array($json) ? $json : null;
    }
}
