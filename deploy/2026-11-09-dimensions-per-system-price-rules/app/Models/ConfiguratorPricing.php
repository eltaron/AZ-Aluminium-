<?php

namespace App\Models;

use App\Support\Dimensions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of a price list. A row belongs to
 *  - a system (product_id, or none = general list): price of the system by its size, or
 *  - a quote product (group_id), optionally one of its variants (option_id): price of that choice by size.
 * A row fits a size when every dimension the system uses lies in the row's range (width, depth, height);
 * dimensions the system does not use are ignored.
 * Price = base_price + price_per_m2 × quantity of price_unit (m², m³, metres of width / depth / height, or nothing).
 */
class ConfiguratorPricing extends Model
{
    use HasFactory;

    protected $table = 'configurator_pricing';

    protected $guarded = ['id'];

    public const UNITS = [
        'm2' => 'per m²',
        'm3' => 'per m³',
        'width' => 'per metre of width',
        'depth' => 'per metre of depth',
        'height' => 'per metre of height',
        'piece' => 'fixed (base price only)',
    ];

    protected $casts = [
        'min_width' => 'decimal:2',
        'max_width' => 'decimal:2',
        'min_depth' => 'decimal:2',
        'max_depth' => 'decimal:2',
        'min_height' => 'decimal:2',
        'max_height' => 'decimal:2',
        'base_price' => 'decimal:2',
        'price_per_m2' => 'decimal:2',
    ];

    /** Container key for the rows loaded per quote product during one request. */
    private const CACHE = 'configurator_pricing.group_rows';

    /** The system (website product) this tier belongs to; null = general price list. */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function group(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ConfiguratorGroup::class, 'group_id');
    }

    public function option(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ConfiguratorOption::class, 'option_id');
    }

    public function scopeSystemLists(Builder $query): Builder
    {
        return $query->whereNull('group_id');
    }

    /** Tiers of a system's price list, or the general list when the system has none. */
    public static function listFor(?int $productId)
    {
        if ($productId && self::systemLists()->where('product_id', $productId)->exists()) {
            return self::systemLists()->where('product_id', $productId);
        }

        return self::systemLists()->whereNull('product_id');
    }

    /** null = the dimension is not used (any row fits it). */
    public static function getPriceForDimensions(?float $width, ?float $depth, ?int $productId = null, ?float $height = null): ?self
    {
        $query = self::listFor($productId);
        foreach (['width' => $width, 'depth' => $depth, 'height' => $height] as $key => $value) {
            if ($value !== null) {
                $query->where("min_{$key}", '<=', $value)->where("max_{$key}", '>=', $value);
            }
        }

        return $query->orderBy('min_width')->orderBy('min_depth')->orderBy('min_height')->first();
    }

    public function matches(?float $width, ?float $depth, ?float $height = null): bool
    {
        foreach (['width' => $width, 'depth' => $depth, 'height' => $height] as $key => $value) {
            if ($value === null) {
                continue;
            }
            $min = $this->{"min_{$key}"};
            $max = $this->{"max_{$key}"};
            if (($min !== null && $value < (float) $min) || ($max !== null && $value > (float) $max)) {
                return false;
            }
        }

        return true;
    }

    /** How much of a unit a size holds (m², m³, metres of one dimension, or 0 for a fixed price). */
    public static function quantity(string $unit, ?float $width, ?float $depth, ?float $height = null): float
    {
        return match ($unit ?: 'm2') {
            'width' => (float) $width,
            'depth' => (float) $depth,
            'height' => (float) $height,
            'm3' => Dimensions::volume($width, $depth, $height),
            'piece', 'fixed' => 0.0,
            default => Dimensions::area($width, $depth, $height),
        };
    }

    /** Price of this row for the given size. */
    public function priceFor(?float $width, ?float $depth, ?float $height = null): float
    {
        return round((float) $this->base_price + (float) $this->price_per_m2 * self::quantity((string) $this->price_unit, $width, $depth, $height), 2);
    }

    public static function rowsForGroup(int $groupId): \Illuminate\Support\Collection
    {
        $rows = app()->bound(self::CACHE) ? app(self::CACHE) : [];
        if (! array_key_exists($groupId, $rows)) {
            $rows[$groupId] = self::where('group_id', $groupId)->orderBy('min_width')->orderBy('min_depth')->orderBy('min_height')->get();
            app()->instance(self::CACHE, $rows);
        }

        return $rows[$groupId];
    }

    public static function forgetCache(): void
    {
        app()->forgetInstance(self::CACHE);
    }

    /** Does this quote product have a price list? */
    public static function groupHasList(int $groupId): bool
    {
        return self::rowsForGroup($groupId)->isNotEmpty();
    }

    /**
     * Price of a quote product choice for a size: the variant's own rows first, then the
     * product's general rows (no variant), else the fixed price of the variant.
     *
     * @param float|null $systemPrice system price for this size (for choices priced as a percentage);
     *                                null = taken from the price list of the system the quote product belongs to
     */
    public static function optionPrice(ConfiguratorOption $option, ?float $width, ?float $depth, ?float $systemPrice = null, ?float $height = null): float
    {
        $rows = self::rowsForGroup((int) $option->group_id);
        if ($rows->isNotEmpty()) {
            $own = $rows->where('option_id', $option->id);
            // the product-wide rows apply to its top-level variants, not to sub-options
            $candidates = $own->isNotEmpty() ? $own : ($option->parent_id ? collect() : $rows->whereNull('option_id'));
            $row = $candidates->first(fn (self $r) => $r->matches($width, $depth, $height));
            if ($row) {
                return $row->priceFor($width, $depth, $height);
            }
        }

        if (($option->price_unit ?: 'fixed') === 'percent' && $systemPrice === null) {
            $systemId = $option->group?->products()->value('products.id');
            $systemPrice = self::systemPrice($width, $depth, $systemId, $height);
        }

        return $option->priceFor((float) $width, (float) $depth, (float) $systemPrice, $height);
    }

    /** System price for a size from a system's price list (base price + price per unit), 0 when no row fits. */
    public static function systemPrice(?float $width, ?float $depth, ?int $productId = null, ?float $height = null): float
    {
        return self::getPriceForDimensions($width, $depth, $productId, $height)?->priceFor($width, $depth, $height) ?? 0.0;
    }

    /** Sale price of a quote product line for a size (product-wide rows), or null without a fitting row. */
    public static function groupPrice(ConfiguratorGroup $group, ?float $width, ?float $depth, ?float $height = null): ?float
    {
        $row = self::rowsForGroup($group->id)->whereNull('option_id')->first(fn (self $r) => $r->matches($width, $depth, $height));

        return $row?->priceFor($width, $depth, $height);
    }

    /** "2 – 4 m" for one dimension of the row, "—" when it covers any value. */
    public function rangeLabel(string $key): string
    {
        $min = (float) $this->{"min_{$key}"};
        $max = (float) $this->{"max_{$key}"};
        if ($min <= 0 && $max >= 99) {
            return '—';
        }

        return $min . ' – ' . $max;
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::forgetCache());
        static::deleted(fn () => self::forgetCache());
    }
}
