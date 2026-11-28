<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['review'];

    protected $guarded = ['id'];

    protected $fillable = ['product_id', 'customer_name', 'email', 'rating', 'review', 'is_approved'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_approved' => 'boolean'];
    }

    public function product() { return $this->belongsTo(Product::class); }
}
