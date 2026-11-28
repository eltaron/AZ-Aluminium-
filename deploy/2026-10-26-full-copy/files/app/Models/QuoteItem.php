<?php

namespace App\Models;

use App\Models\Concerns\HasConfiguratorSelections;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteItem extends Model
{
    use HasFactory;
    use HasConfiguratorSelections;

    protected $guarded = ['id'];

    protected $fillable = [
        'quote_id', 'display_type', 'product_id', 'configurator_group_id', 'product_name', 'sku', 'description',
        'quantity', 'unit', 'unit_price', 'discount_percent', 'tax_rate', 'purchase_price',
        'subtotal', 'options', 'sort_order'
    ];

    /** Odoo-style line kinds: a product line, a section heading or a free note. */
    public const TYPE_PRODUCT = 'product';
    public const TYPE_SECTION = 'section';
    public const TYPE_NOTE = 'note';

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    protected function fallbackConfiguratorSelections(): array
    {
        $quote = $this->quote;
        // website requests now have one line per chosen product holding its own choice:
        // the other lines (the veranda itself) do not repeat the whole configuration
        if (! $quote || $quote->items->contains(fn (QuoteItem $item) => ! empty($item->options['selections']))) {
            return [];
        }

        return $quote->configurator_data['selections'] ?? [];
    }

    public function isProductLine(): bool
    {
        return ($this->display_type ?: self::TYPE_PRODUCT) === self::TYPE_PRODUCT;
    }

    /** Line amount excluding VAT, after the line discount. */
    public static function net(float $quantity, float $unitPrice, float $discountPercent): float
    {
        return round($quantity * $unitPrice * (1 - $discountPercent / 100), 2);
    }

    public function netAmount(): float
    {
        return $this->isProductLine() ? self::net((float) $this->quantity, (float) $this->unit_price, (float) $this->discount_percent) : 0.0;
    }

    public function taxAmount(): float
    {
        return round($this->netAmount() * (float) $this->tax_rate / 100, 2);
    }

    public function quote() { return $this->belongsTo(Quote::class); }
    public function quoteProduct() { return $this->belongsTo(ConfiguratorGroup::class, 'configurator_group_id'); }
    public function product() { return $this->belongsTo(Product::class); }
}
