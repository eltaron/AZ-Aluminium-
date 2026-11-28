<?php

namespace App\Traits;

use App\Models\ChangeLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Records creation and changes of the fields listed in loggedFields() (field => label),
 * shown as the record's history like Odoo's chatter ("1.00 → 150.00 (Sales Price)").
 */
trait LogsChanges
{
    public static function bootLogsChanges(): void
    {
        static::created(function ($model) {
            ChangeLog::create(['loggable_type' => $model->getMorphClass(), 'loggable_id' => $model->getKey(), 'user_id' => auth()->id(), 'type' => 'created']);
        });

        static::updated(function ($model) {
            foreach ($model->loggedFields() as $field => $label) {
                if (! $model->wasChanged($field)) {
                    continue;
                }
                $old = $model->formatLoggedValue($field, $model->getRawOriginal($field));
                $new = $model->formatLoggedValue($field, $model->getAttributes()[$field] ?? null);
                if ($old === $new) {
                    continue;
                }
                ChangeLog::create([
                    'loggable_type' => $model->getMorphClass(), 'loggable_id' => $model->getKey(), 'user_id' => auth()->id(),
                    'type' => 'change', 'field' => $label, 'old_value' => $old, 'new_value' => $new,
                ]);
            }
        });
    }

    public function changeLogs(): MorphMany
    {
        return $this->morphMany(ChangeLog::class, 'loggable')->latest('id');
    }

    /** Readable value: translations in the current language, booleans as ✓/✗. */
    public function formatLoggedValue(string $field, mixed $value): string
    {
        return $this->formatLoggedValueBase($field, $value);
    }

    protected function formatLoggedValueBase(string $field, mixed $value): string
    {
        if (is_string($value) && str_starts_with(trim($value), '{')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $value = \App\Models\ConfiguratorGroup::pickLocale($decoded);
            }
        }
        if (is_bool($value) || in_array($field, $this->booleanLoggedFields(), true)) {
            return $value ? '✓' : '✗';
        }

        return \Illuminate\Support\Str::limit((string) ($value ?? ''), 200);
    }

    protected function booleanLoggedFields(): array
    {
        return [];
    }
}
