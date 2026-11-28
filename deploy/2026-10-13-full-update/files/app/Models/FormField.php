<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class FormField extends Model
{
    protected $fillable = [
        'form_definition_id',
        'parent_id',
        'key',
        'field_type',
        'label',
        'labels',
        'placeholder',
        'helper',
        'unit',
        'options',
        'depends_on',
        'required',
        'is_multiple',
        'default_value',
        'attributes',
        'sort_order',
    ];

    protected $casts = [
        'labels' => 'array',
        'options' => 'array',
        'attributes' => 'array',
        'required' => 'boolean',
        'is_multiple' => 'boolean',
    ];

    public function formDefinition(): BelongsTo
    {
        return $this->belongsTo(FormDefinition::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(FormField::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(FormField::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * Condition as {key: parent field key, value: expected value or *}. A condition typed in the admin
     * as one "field key => value" pair is read the same way (it used to be ignored).
     */
    protected function dependsOn(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => static::normalizeCondition(is_string($value) ? json_decode($value, true) : $value),
            set: fn ($value) => ($condition = static::normalizeCondition(is_string($value) ? json_decode($value, true) : $value))
                ? json_encode($condition, JSON_UNESCAPED_UNICODE) : null,
        );
    }

    public static function normalizeCondition(mixed $condition): ?array
    {
        if (! is_array($condition) || $condition === []) {
            return null;
        }
        if (! array_key_exists('key', $condition)) {
            $condition = ['key' => (string) array_key_first($condition), 'value' => (string) reset($condition)];
        }
        $key = trim((string) ($condition['key'] ?? ''));
        if ($key === '') {
            return null;
        }
        $value = trim((string) ($condition['value'] ?? ''));

        return ['key' => $key, 'value' => $value === '' ? '*' : $value];
    }

    public function isConditional(): bool
    {
        return !empty($this->depends_on['key']);
    }

    public function dependsValue(): ?string
    {
        return $this->depends_on['value'] ?? null;
    }

    /** Public URL of an option's picture (uploaded in the admin), if any. */
    public static function optionImageUrl(array $option): ?string
    {
        $image = $option['image'] ?? null;
        if (blank($image) || ! is_string($image)) {
            return null;
        }

        return Str::startsWith($image, ['http://', 'https://', '/']) ? $image : asset('storage/' . ltrim($image, '/'));
    }

    /**
     * Whether a stored value equals a candidate (supports checkbox arrays).
     */
    public static function valueMatches($stored, string $candidate): bool
    {
        if (is_array($stored)) {
            return in_array($candidate, $stored, true);
        }

        return $stored !== null && (string) $stored === $candidate;
    }

    /**
     * Whether a stored value is considered empty.
     */
    public static function valueEmpty($stored): bool
    {
        if (is_array($stored)) {
            return empty($stored);
        }

        return $stored === null || $stored === '';
    }

    /**
     * Resolve a field label: per-locale labels first, then raw label text,
     * then a lang key reference (frontend.* / admin.*) resolved via __().
     */
    public function labelFor(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        $labels = $this->labels;
        if (is_array($labels) && !empty($labels[$locale])) {
            return $labels[$locale];
        }

        $label = $this->label ?? $this->key;
        if (Str::startsWith($label, ['frontend.', 'admin.'])) {
            return __($label);
        }

        return $label;
    }

    /**
     * Resolve an option's display label, supporting per-locale labels
     * and lang key references.
     */
    public function optionLabel(array $option, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        $labels = $option['labels'] ?? null;
        if (is_array($labels) && !empty($labels[$locale])) {
            return $labels[$locale];
        }

        $label = $option['label'] ?? $option['value'];

        if (is_string($label) && Str::startsWith($label, ['frontend.', 'admin.'])) {
            return __($label);
        }

        return $label;
    }
}
