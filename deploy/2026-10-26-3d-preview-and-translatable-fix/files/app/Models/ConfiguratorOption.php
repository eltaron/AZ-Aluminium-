<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\File;

class ConfiguratorOption extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'description'];

    protected $guarded = ['id'];

    /** How price_adjustment counts (key => English label for the admin). */
    public const PRICE_UNITS = [
        'fixed' => 'Fixed amount',
        'm2' => 'Per m² (width × depth)',
        'width' => 'Per metre of width',
        'depth' => 'Per metre of depth',
        'percent' => '% of the veranda price',
    ];

    /** Price of this choice for a size; $systemPrice is the veranda (system) price the percentage counts on. */
    public function priceFor(float $width, float $depth, float $systemPrice = 0): float
    {
        $amount = (float) $this->price_adjustment;

        return round(match ($this->price_unit ?: 'fixed') {
            'm2' => $amount * $width * $depth,
            'width' => $amount * $width,
            'depth' => $amount * $depth,
            'percent' => $systemPrice * $amount / 100,
            default => $amount,
        }, 2);
    }

    protected $casts = [
        'price_adjustment' => 'decimal:2',
        'technical_specs' => 'array',
        'attribute_values' => 'array',
        'model_parts' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(ConfiguratorGroup::class, 'group_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function subOptions(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function activeSubOptions(): HasMany
    {
        return $this->subOptions()->where('is_active', true);
    }

    /** The product's attributes with this variant's value, in the given (or current) language. */
    public function attributeList(?string $locale = null): array
    {
        $group = $this->group ?? $this->parent?->group;
        if (! $group) {
            return [];
        }

        return collect($group->attributeNames($locale))
            ->map(fn ($label, $key) => ['label' => $label, 'value' => ConfiguratorGroup::pickLocale($this->attribute_values[$key] ?? '', $locale)])
            ->filter(fn ($row) => filled($row['value']))
            ->values()
            ->all();
    }

    public function getVisibleTechnicalSpecsAttribute(): array
    {
        return collect($this->technical_specs ?? [])
            ->filter(fn ($spec) => !array_key_exists('show_in_pdf', $spec) || filter_var($spec['show_in_pdf'] ?? false, FILTER_VALIDATE_BOOLEAN))
            ->values()
            ->toArray();
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (File::exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }

        if (File::exists(public_path($this->image))) {
            return asset($this->image);
        }

        return asset('storage/' . $this->image);
    }
}
