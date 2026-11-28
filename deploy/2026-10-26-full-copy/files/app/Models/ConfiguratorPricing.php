<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of a price list. A row belongs to
 *  - a system (product_id, or none = general list): price of the veranda frame by width × depth, or
 *  - a quote product (group_id), optionally one of its variants (option_id): price of that choice by size.
 * Price = base_price + price_per_m2 × quantity of price_unit (m², metres of width, metres of depth, or nothing).
 */
class ConfiguratorPricing extends Model
{
    use HasFactory;

    protected $table = 'configurator_pricing';

    protected $guarded = ['id'];

    public const UNITS = ['m2' => 'per m²', 'width' => 'per metre of width', 'depth' => 'per metre of depth', 'piece' => 'fixed (base price only)'];

    protected $casts = [
        'min_width' => 'decimal:2',
        'max_width' => 'decimal:2',
        'min_depth' => 'decimal:2',
        'max_depth' => 'decimal:2',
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

    public static function getPriceForDimensions(float $width, float $depth, ?int $productId = null): ?self
    {
        return self::listFor($productId)
            ->where('min_width', '<=', $width)
            ->where('max_width', '>=', $width)
            ->where('min_depth', '<=', $depth)
            ->where('max_depth', '>=', $depth)
            ->first();
    }

    public function matches(float $width, float $depth): bool
    {
        return $width >= (float) $this->min_width && $width <= (float) $this->max_width
            && $depth >= (float) $this->min_depth && $depth <= (float) $this->max_depth;
    }

    /** Price of this row for the given size. */
    public function priceFor(float $width, float $depth): float
    {
        $quantity = match ($this->price_unit ?: 'm2') {
            'width' => $width,
            'depth' => $depth,
            'piece' => 0,
            default => $width * $depth,
        };

        return round((float) $this->base_price + (float) $this->price_per_m2 * $quantity, 2);
    }

    public static function rowsForGroup(int $groupId): \Illuminate\Support\Collection
    {
        $rows = app()->bound(self::CACHE) ? app(self::CACHE) : [];
        if (! array_key_exists($groupId, $rows)) {
            $rows[$groupId] = self::where('group_id', $groupId)->orderBy('min_width')->orderBy('min_depth')->get();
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
     */
    /**
     * @param float|null $systemPrice veranda price for this size (for choices priced as a percentage);
     *                                null = taken from the price list of the system the quote product belongs to
     */
    public static function optionPrice(ConfiguratorOption $option, float $width, float $depth, ?float $systemPrice = null): float
    {
        $rows = self::rowsForGroup((int) $option->group_id);
        if ($rows->isNotEmpty()) {
            $own = $rows->where('option_id', $option->id);
            // the product-wide rows apply to its top-level variants, not to sub-options
            $candidates = $own->isNotEmpty() ? $own : ($option->parent_id ? collect() : $rows->whereNull('option_id'));
            $row = $candidates->first(fn (self $r) => $r->matches($width, $depth));
            if ($row) {
                return $row->priceFor($width, $depth);
            }
        }

        if (($option->price_unit ?: 'fixed') === 'percent' && $systemPrice === null) {
            $systemPrice = self::systemPrice($width, $depth, $option->group?->product_id);
        }

        return $option->priceFor($width, $depth, (float) $systemPrice);
    }

    /** Veranda price for a size from a system's price list (base price + price per unit), 0 when no row fits. */
    public static function systemPrice(float $width, float $depth, ?int $productId = null): float
    {
        return self::getPriceForDimensions($width, $depth, $productId)?->priceFor($width, $depth) ?? 0.0;
    }

    /** Sale price of a quote product line for a size (product-wide rows), or its fixed sale price. */
    public static function groupPrice(ConfiguratorGroup $group, float $width, float $depth): ?float
    {
        $row = self::rowsForGroup($group->id)->whereNull('option_id')->first(fn (self $r) => $r->matches($width, $depth));

        return $row?->priceFor($width, $depth);
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::forgetCache());
        static::deleted(fn () => self::forgetCache());
    }
}
