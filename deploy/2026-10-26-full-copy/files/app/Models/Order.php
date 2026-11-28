<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Order extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasTranslations;

    protected array $translatable = ['notes', 'internal_notes'];

    protected $guarded = ['id'];

    protected $fillable = [
        'quote_id', 'customer_id', 'order_number', 'status',
        'subtotal', 'discount', 'total', 'paid_amount', 'payment_status',
        'payment_method', 'shipping_address', 'billing_address',
        'notes', 'internal_notes', 'installation_date',
        'installation_time_start', 'installation_time_end',
        'start_date', 'end_date', 'assigned_to',
        'coupon_id', 'coupon_discount',
        'quote_expiry_date', 'price_list', 'payment_terms', 'language',
        'customer_notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_address' => 'array',
            'billing_address' => 'array',
            'customer_notes' => 'array',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'coupon_discount' => 'decimal:2',
            'installation_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'quote_expiry_date' => 'date',
        ];
    }    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = 'ORD-' . date('Ymd') . '-' . str_pad(Order::max('id') + 1 ?? 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function quote() { return $this->belongsTo(Quote::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
    public function project() { return $this->hasOne(Project::class); }
    public function warrantyClaims() { return $this->hasMany(WarrantyClaim::class); }
    public function assignedTo() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function coupon() { return $this->belongsTo(Coupon::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function purchaseOrders() { return $this->hasMany(SupplierPurchaseOrder::class); }
}
