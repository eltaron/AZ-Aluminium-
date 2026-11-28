<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class WarrantyClaim extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['defect_description', 'resolution_notes'];

    protected $guarded = ['id'];

    protected $fillable = [
        'customer_id', 'order_id', 'product_id', 'claim_number',
        'product_name', 'defect_description', 'defect_date',
        'status', 'resolution_notes', 'resolved_date', 'reviewed_by'
    ];

    protected function casts(): array
    {
        return [
            'defect_date' => 'date',
            'resolved_date' => 'date',
        ];
    }

    public function customer() { return $this->belongsTo(Customer::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function reviewedBy() { return $this->belongsTo(User::class, 'reviewed_by'); }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('defect_photos');
        $this->addMediaCollection('supporting_documents');
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($claim) {
            if (!$claim->claim_number) {
                $claim->claim_number = 'WC-' . strtoupper(uniqid());
            }
        });
    }
}
