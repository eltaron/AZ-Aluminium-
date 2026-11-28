<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Quote extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasTranslations;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_IN_EXECUTION = 'in_execution';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_COMPLETED = 'completed';

    protected array $translatable = ['notes'];

    protected $guarded = ['id'];

    protected $fillable = [
        'customer_id', 'quote_number', 'status', 'notes',
        'configurator_data', 'subtotal', 'discount_percent', 'discount_amount',
        'total', 'valid_until', 'shipping_address', 'currency',
        'sent_at', 'viewed_at', 'accepted_at', 'rejected_at', 'rejection_reason',
        'created_by', 'coupon_id', 'coupon_discount',
        'submitted_availability', 'rejection_alternatives', 'activated_at', 'review_started_at',
        'quote_date', 'invoice_address', 'delivery_address', 'price_list_product_id', 'payment_terms', 'tax_amount',
    ];

    /** Payment terms offered on quotes (key => English label; translated with admin_t / __()). */
    public const PAYMENT_TERMS = [
        'immediate' => 'Immediate payment',
        'days_14' => '14 days',
        'days_30' => '30 days',
        'upfront_50' => '50% upfront, 50% on delivery',
        'upfront_30' => '30% upfront, 70% on delivery',
    ];

    protected function casts(): array
    {
        return [
            'configurator_data' => 'array',
            'shipping_address' => 'array',
            'submitted_availability' => 'array',
            'subtotal' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'coupon_discount' => 'decimal:2',
            'valid_until' => 'date',
            'quote_date' => 'date',
            'tax_amount' => 'decimal:2',
            'sent_at' => 'datetime',
            'viewed_at' => 'datetime',
            'accepted_at' => 'datetime',
            'rejected_at' => 'datetime',
            'activated_at' => 'datetime',
            'review_started_at' => 'datetime',
        ];
    }    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($quote) {
            if (!$quote->quote_number) {
                $quote->quote_number = static::nextNumber();
            }
        });
    }

    /**
     * Next Odoo-style number: prefix + 5 digits (S03136), continuing after the highest existing
     * number with that prefix, or from the "next number" set in Settings if that is higher.
     */
    public static function nextNumber(): string
    {
        $prefix = (string) (Setting::get('quotes', 'number_prefix', 'S') ?: 'S');
        $highest = static::withTrashed()->where('quote_number', 'like', $prefix . '%')->pluck('quote_number')
            ->map(fn ($n) => preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', $n, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;
        $next = max($highest + 1, (int) Setting::get('quotes', 'number_next', 1));

        return $prefix . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    /** Recompute untaxed amount, VAT and total from the product lines (Odoo-style). */
    public function recalculateTotals(): void
    {
        $lines = $this->items()->get()->filter->isProductLine();
        if ($lines->isEmpty()) {
            return; // keep manually entered totals (e.g. legacy quotes without lines)
        }
        $untaxed = round($lines->sum->netAmount(), 2);
        $tax = round($lines->sum->taxAmount(), 2);
        $lines->each(fn (QuoteItem $line) => $line->subtotal != $line->netAmount() ? $line->forceFill(['subtotal' => $line->netAmount()])->saveQuietly() : null);

        $this->forceFill([
            'subtotal' => $untaxed,
            'tax_amount' => $tax,
            'total' => round($untaxed + $tax - (float) $this->coupon_discount, 2),
        ])->saveQuietly();
    }

    /** VAT per rate, e.g. [21 => 523.74], for totals and the PDF. */
    public function taxBreakdown(): array
    {
        return $this->items->filter->isProductLine()
            ->groupBy(fn (QuoteItem $line) => (string) (float) $line->tax_rate)
            ->map(fn ($lines) => round($lines->sum->taxAmount(), 2))
            ->filter(fn ($amount, $rate) => (float) $rate > 0 || $amount > 0)
            ->all();
    }

    public function margin(): float
    {
        return round($this->items->filter->isProductLine()->sum(fn (QuoteItem $line) => $line->netAmount() - (float) $line->purchase_price * (float) $line->quantity), 2);
    }

    public function customer() { return $this->belongsTo(Customer::class); }
    public function priceList() { return $this->belongsTo(Product::class, 'price_list_product_id'); }
    public function items() { return $this->hasMany(QuoteItem::class); }
    public function order() { return $this->hasOne(Order::class); }
    public function project() { return $this->hasOne(Project::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function coupon() { return $this->belongsTo(Coupon::class); }
    public function supplierQuotes() { return $this->hasMany(SupplierQuote::class); }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function customerCanAct(): bool
    {
        return in_array($this->status, [self::STATUS_ACTIVE], true);
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_UNDER_REVIEW => 'Under Review',
            self::STATUS_IN_EXECUTION => 'In Execution',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_COMPLETED => 'Completed',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }

    /** False when the customer asked for this quote on a page that hides prices (set per system). */
    public function customerSeesPrices(): bool
    {
        return ($this->configurator_data['show_prices'] ?? true) !== false;
    }
}
