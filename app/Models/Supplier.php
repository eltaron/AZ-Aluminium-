<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;
    use \App\Traits\HasTranslations;

    protected $guarded = ['id'];
    protected array $translatable = ['notes', 'payment_terms'];
    protected $casts = ['supplies' => 'array', 'is_active' => 'boolean'];

    public function supplierQuotes() { return $this->hasMany(SupplierQuote::class); }
    public function purchaseOrders() { return $this->hasMany(SupplierPurchaseOrder::class); }
}
