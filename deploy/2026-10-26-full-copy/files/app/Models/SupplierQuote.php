<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierQuote extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'details' => 'array',
        'valid_until' => 'date',
        'amount' => 'decimal:2',
    ];

    public function quote() { return $this->belongsTo(Quote::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
}
