<?php

namespace App\Models\Concerns;

use App\Support\ConfiguratorData;

trait HasConfiguratorSelections
{
    /**
     * The configurator selections for this record, normalised for display.
     *
     * @return array<int, array{group_name: string, option_name: string, sub_option_name: ?string, specs: array}>
     */
    public function normalizedSelections(): array
    {
        $raw = $this->options['selections'] ?? [];

        if (empty($raw)) {
            $raw = $this->fallbackConfiguratorSelections();
        }

        return ConfiguratorData::normalizeSelections($raw);
    }

    public function hasConfiguratorSelections(): bool
    {
        return $this->normalizedSelections() !== [];
    }

    /**
     * Configurator selections to fall back to when this record carries none.
     */
    protected function fallbackConfiguratorSelections(): array
    {
        return [];
    }
}
