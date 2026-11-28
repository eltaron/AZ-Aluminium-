<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['description'];

    protected $guarded = ['id'];

    protected $fillable = [
        'code', 'description', 'type', 'value', 'min_order_amount',
        'max_uses', 'used_count', 'starts_at', 'expires_at', 'is_active'
    ];

    protected function casts(): array
    {
        return [
            'type' => 'string',
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'is_active' => 'boolean',
            'starts_at' => 'date',
            'expires_at' => 'date',
        ];
    }

    public function quotes() { return $this->hasMany(Quote::class); }
    public function orders() { return $this->hasMany(Order::class); }
}
