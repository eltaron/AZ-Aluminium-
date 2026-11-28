<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasTranslations;

    protected array $translatable = ['notes'];

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        // the moment an invoice becomes fully paid shows up in the team's notifications
        static::updated(function (Invoice $invoice) {
            if ($invoice->wasChanged('status') && $invoice->status === 'paid') {
                CustomerEvent::record('invoice_paid', $invoice->customer, [
                    'ref' => $invoice->invoice_number,
                    'total' => \App\Support\EmailTemplates::money($invoice->total),
                ], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\InvoiceResource::class, $invoice));
            }
        });
    }

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_SENT = 'sent';

    public const STATUS_PARTIAL = 'partial';

    public const STATUS_PAID = 'paid';

    public const STATUS_OVERDUE = 'overdue';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PENDING,
        self::STATUS_SENT,
        self::STATUS_PARTIAL,
        self::STATUS_PAID,
        self::STATUS_OVERDUE,
        self::STATUS_CANCELLED,
    ];

    public const STATUS_COLORS = [
        self::STATUS_DRAFT => 'gray',
        self::STATUS_PENDING => 'warning',
        self::STATUS_SENT => 'info',
        self::STATUS_PARTIAL => 'info',
        self::STATUS_PAID => 'success',
        self::STATUS_OVERDUE => 'danger',
        self::STATUS_CANCELLED => 'gray',
    ];

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_PENDING => 'Pending',
        self::STATUS_SENT => 'Sent',
        self::STATUS_PARTIAL => 'Partial',
        self::STATUS_PAID => 'Paid',
        self::STATUS_OVERDUE => 'Overdue',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    public static function statusOptions(): array
    {
        return array_map(
            fn (string $status) => self::STATUS_LABELS[$status],
            array_combine(self::STATUSES, self::STATUSES),
        );
    }

    public static function statusColor(?string $status): string
    {
        return self::STATUS_COLORS[$status ?? ''] ?? 'gray';
    }

    public static function statusLabel(?string $status): string
    {
        return self::STATUS_LABELS[$status ?? ''] ?? ucfirst((string) $status);
    }

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'issue_date' => 'date',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'customer_can_view_details' => 'boolean',
        ];
    }

    public function order() { return $this->belongsTo(Order::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->total - (float) $this->paid_amount);
    }

    public function isFullyPaid(): bool
    {
        return $this->remainingAmount() <= 0;
    }

    public function isPayable(): bool
    {
        return ! in_array($this->status, [self::STATUS_CANCELLED, self::STATUS_PAID, self::STATUS_DRAFT], true);
    }
}
