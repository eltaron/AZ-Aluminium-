<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = [
        'order_id', 'product_id', 'quote_item_id', 'product_name', 'sku',
        'description', 'quantity', 'unit_price', 'tax_rate', 'tax_amount', 'subtotal', 'options', 'status'
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function quoteItem() { return $this->belongsTo(QuoteItem::class); }
}
