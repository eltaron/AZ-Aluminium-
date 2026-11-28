<?php

namespace App\Support;

class ConfiguratorData
{
    /**
     * Normalise a raw `selections` array (slug-keyed or list) into a flat,
     * view-friendly list with merged technical specs.
     */
    public static function normalizeSelections(array $selections): array
    {
        $result = [];

        foreach ($selections as $slug => $selection) {
            if (!is_array($selection)) {
                continue;
            }

            $result[] = [
                'group_name' => $selection['group_name']
                    ?? (is_string($slug) ? str_replace('_', ' ', ucfirst($slug)) : ''),
                'option_name' => $selection['option_name'] ?? '',
                'sub_option_name' => $selection['sub_option_name'] ?? null,
                'description' => $selection['group_description'] ?? null,
                'specs' => self::mergeSpecs(
                    array_merge($selection['attributes'] ?? [], $selection['technical_specs'] ?? []),
                    $selection['sub_technical_specs'] ?? [],
                ),
            ];
        }

        return $result;
    }

    /**
     * Merge several spec groups, dropping blanks and de-duplicating by label.
     */
    public static function mergeSpecs(array ...$groups): array
    {
        $merged = [];

        foreach ($groups as $group) {
            foreach ($group as $spec) {
                if (!is_array($spec) || (empty($spec['label']) && empty($spec['value']))) {
                    continue;
                }

                $merged[$spec['label'] ?? ''] = $spec;
            }
        }

        return array_values($merged);
    }
}
