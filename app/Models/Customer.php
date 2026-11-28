<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Customer extends Model implements \Illuminate\Contracts\Translation\HasLocalePreference
{
    use HasFactory, SoftDeletes, \App\Traits\HasTranslations, Notifiable;

    /** Emails and notifications go out in the customer's own language. */
    public function preferredLocale(): ?string
    {
        return in_array($this->language, ['en', 'nl', 'ar', 'de', 'fr', 'tr'], true) ? $this->language : null;
    }

    protected array $translatable = ['notes'];

    protected $guarded = ['id'];

    protected $fillable = [
        'company_name', 'contact_name', 'email', 'phone', 'mobile',
        'address', 'city', 'country', 'postal_code', 'vat_number',
        'currency', 'language', 'notes', 'status', 'avatar',
        'lifecycle_stage', 'priority', 'assigned_to', 'crm_stage_id', 'archived_at',
    ];

    /** Tables whose rows count as a transaction that prevents deleting the customer. */
    public const TRANSACTION_TABLES = [
        'quotes', 'orders', 'invoices', 'projects', 'appointments', 'tickets',
        'warranty_claims', 'pdf_submissions', 'measurements', 'maintenance_reports',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'lifecycle_stage' => 'string',
            'priority' => 'string',
            'archived_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Customers with any transaction are kept for the records: archive them instead.
        static::deleting(function (Customer $customer) {
            if ($customer->hasTransactions(fresh: true)) {
                throw new \App\Exceptions\CustomerHasTransactionsException($customer);
            }
        });
    }

    /**
     * $fresh = true always queries (used by the delete guard); otherwise one combined
     * query per request answers the question for every customer (fast list pages).
     */
    public function hasTransactions(bool $fresh = false): bool
    {
        if ($fresh) {
            return self::transactionsQuery($this->getKey())->exists();
        }

        $key = 'customers.with-transactions';
        if (! app()->bound($key)) {
            app()->instance($key, array_flip(self::transactionsQuery()->pluck('customer_id')->all()));
        }

        return isset(app($key)[$this->getKey()]);
    }

    /** customer_id of every transaction row (optionally for one customer). */
    private static function transactionsQuery(?int $customerId = null): \Illuminate\Database\Query\Builder
    {
        $query = null;
        foreach (self::TRANSACTION_TABLES as $table) {
            $part = \Illuminate\Support\Facades\DB::table($table)->select('customer_id')
                ->when($customerId, fn ($q) => $q->where('customer_id', $customerId), fn ($q) => $q->whereNotNull('customer_id'));
            $query = $query ? $query->union($part) : $part;
        }

        return $query;
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function archive(): void
    {
        $this->forceFill(['archived_at' => now()])->save();
    }

    public function unarchive(): void
    {
        $this->forceFill(['archived_at' => null])->save();
    }

    public function scopeNotArchived($query)
    {
        return $query->whereNull('archived_at');
    }

    public function quotes() { return $this->hasMany(Quote::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
    public function projects() { return $this->hasMany(Project::class); }
    public function warrantyClaims() { return $this->hasMany(WarrantyClaim::class); }
    public function contactMessages() { return $this->hasMany(ContactMessage::class); }
    public function conversations() { return $this->hasMany(Conversation::class); }
    public function assignedTo() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function crmStage() { return $this->belongsTo(CrmStage::class, 'crm_stage_id'); }
    public function crmActivities() { return $this->hasMany(CrmActivity::class); }

    public function getNameAttribute(): ?string
    {
        return $this->contact_name ?? $this->company_name ?? 'Customer';
    }

    public static function findOrCreateWithDedup(array $data): self
    {
        $existing = self::withTrashed()->where('email', $data['email'])->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            // A returning customer (new quote/request) is active again.
            if ($existing->isArchived()) {
                $existing->unarchive();
            }

            $mergeable = ['contact_name', 'company_name', 'phone', 'mobile', 'address', 'city', 'country', 'postal_code'];
            $updates = [];
            foreach ($mergeable as $field) {
                if (!empty($data[$field]) && empty($existing->$field)) {
                    $updates[$field] = $data[$field];
                }
            }
            if (!empty($data['language']) && $existing->language !== $data['language']) {
                $updates['language'] = $data['language'];
            }
            if (!empty($updates)) {
                $existing->update($updates);
            }

            return $existing;
        }

        return self::create($data + ['status' => 'lead', 'lifecycle_stage' => 'lead']);
    }
}
