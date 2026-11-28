<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConfiguratorGroup extends Model
{
    use HasFactory, \App\Traits\HasTranslations, \App\Traits\LogsChanges;

    protected array $translatable = ['name', 'description'];

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'min_selections' => 'integer',
        'max_selections' => 'integer',
        'step_number' => 'integer',
        'sort_order' => 'integer',
        'sale_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'product_attributes' => 'array',
        'purchase_tax_rate' => 'decimal:2',
        'can_be_sold' => 'boolean',
        'can_be_purchased' => 'boolean',
        'is_favorite' => 'boolean',
    ];

    /** Odoo-style product types. */
    public const TYPES = ['goods' => 'Goods', 'service' => 'Service', 'combo' => 'Combo'];

    /** Fields shown in the product history (field => label, translated when displayed). */
    public function loggedFields(): array
    {
        return [
            'name' => 'Product name', 'description' => 'Sales description', 'reference' => 'Internal reference',
            'barcode' => 'Barcode', 'product_type' => 'Product type', 'sale_price' => 'Sales price',
            'purchase_price' => 'Cost', 'tax_rate' => 'Customer taxes', 'purchase_tax_rate' => 'Vendor taxes',
            'sale_unit' => 'Sale unit', 'purchase_unit' => 'Purchase unit', 'product_id' => 'Category / system',
            'can_be_sold' => 'Can be sold', 'can_be_purchased' => 'Can be purchased', 'is_active' => 'Active',
            'image' => 'Product image',
        ];
    }

    protected function booleanLoggedFields(): array
    {
        return ['can_be_sold', 'can_be_purchased', 'is_active'];
    }

    public function formatLoggedValue(string $field, mixed $value): string
    {
        if (in_array($field, ['sale_price', 'purchase_price', 'tax_rate', 'purchase_tax_rate'], true) && is_numeric($value)) {
            return number_format((float) $value, 2, '.', ',');
        }
        if ($field === 'product_id') {
            return $value ? (string) (Product::find($value)?->name ?: '#' . $value) : '';
        }

        return $this->formatLoggedValueBase($field, $value);
    }

    /** Units a quote product can be sold or bought in. */
    public const UNITS = ['m2', 'lm', 'kg', 'piece', 'set', 'hour'];

    /** The system (website product) this quote product belongs to; null = general. */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Quote products shown for a system: the general ones plus the system's own. */
    public function scopeForProduct($query, ?int $productId)
    {
        return $query->where(fn ($q) => $q->whereNull('product_id')->when($productId, fn ($q) => $q->orWhere('product_id', $productId)));
    }

    /** Attribute definitions as key => name in the given (or current) language. */
    public function attributeNames(?string $locale = null): array
    {
        return collect($this->product_attributes ?? [])
            ->filter(fn ($a) => filled($a['key'] ?? null))
            ->mapWithKeys(fn ($a) => [$a['key'] => static::pickLocale($a['name'] ?? [], $locale)])
            ->all();
    }

    public static function pickLocale(mixed $value, ?string $locale = null): string
    {
        // tolerate values encoded twice ({"nl": "{\"en\": ...}"}) or nested per language
        if (is_string($value) && str_starts_with(ltrim($value), '{')) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : $value;
        }
        if (! is_array($value)) {
            return is_scalar($value) ? (string) $value : '';
        }
        foreach (array_unique([$locale ?? app()->getLocale(), 'en', 'nl', 'de', 'fr', 'ar', 'tr']) as $candidate) {
            if (filled($value[$candidate] ?? null)) {
                return static::pickLocale($value[$candidate], $locale);
            }
        }

        $first = collect($value)->first(fn ($v) => filled($v));

        return $first === null ? '' : static::pickLocale($first, $locale);
    }

    public function options(): HasMany
    {
        return $this->hasMany(ConfiguratorOption::class, 'group_id')
            ->whereNull('parent_id')
            ->orderBy('sort_order');
    }

    public function activeOptions(): HasMany
    {
        return $this->options()->where('is_active', true);
    }

    public function allOptions(): HasMany
    {
        return $this->hasMany(ConfiguratorOption::class, 'group_id')->orderBy('sort_order');
    }

    /** Public URL of the product image (uploaded to storage, or a file shipped in public/). */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return \Illuminate\Support\Facades\File::exists(public_path($this->image))
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }

    /** Public URL of the 3D scene (.glb), when the preview of this quote product is 3D. */
    public function getModelUrlAttribute(): ?string
    {
        return $this->preview_type === '3d' && $this->model_3d ? asset('storage/' . $this->model_3d) : null;
    }

    /**
     * The 3D scene its choices switch parts of: its own, or else the first one on the same
     * product's quote page (the scene is uploaded once, e.g. on the base veranda).
     */
    public function sceneGroup(): ?self
    {
        if ($this->preview_type === '3d' && $this->model_3d) {
            return $this;
        }

        return static::where('preview_type', '3d')->whereNotNull('model_3d')
            ->when($this->product_id, fn ($q) => $q->where('product_id', $this->product_id), fn ($q) => $q->whereNull('product_id'))
            ->orderBy('step_number')
            ->first();
    }

    /** Price list of this quote product (rows by size, optionally per variant). */
    public function priceTiers(): HasMany
    {
        return $this->hasMany(ConfiguratorPricing::class, 'group_id')->orderBy('option_id')->orderBy('min_width')->orderBy('min_depth');
    }
}
