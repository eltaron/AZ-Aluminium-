<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierPurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
