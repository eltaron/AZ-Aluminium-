<?php

namespace App\Models;

use App\Notifications\CustomerActivityNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

/**
 * One step in a customer's journey. record() stores it (dashboard feed, reports) and notifies
 * the admins in their own language. Texts are translated when shown, from the event key + data.
 */
class CustomerEvent extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = ['data' => 'array', 'created_at' => 'datetime'];

    /** event => [title, text with :placeholders, icon, colour] (English, translated via admin_t()) */
    public const EVENTS = [
        'registered' => ['New customer account', ':name created an account.', 'heroicon-o-user-plus', 'success'],
        'quote_requested' => ['New quote request', ':name requested quote :ref (:total).', 'heroicon-o-document-plus', 'info'],
        'form_submitted' => ['New form submitted', ':name submitted the form :form.', 'heroicon-o-clipboard-document-list', 'info'],
        'quote_viewed' => ['Quote opened', ':name opened quote :ref.', 'heroicon-o-eye', 'gray'],
        'quote_accepted' => ['Quote accepted', ':name accepted quote :ref (:total).', 'heroicon-o-check-badge', 'success'],
        'quote_rejected' => ['Quote declined', ':name declined quote :ref.', 'heroicon-o-x-circle', 'danger'],
        'quote_negotiation' => ['Change requested', ':name asked for changes to quote :ref.', 'heroicon-o-chat-bubble-left-ellipsis', 'warning'],
        'payment_started' => ['Payment started', ':name started paying invoice :ref (:total).', 'heroicon-o-credit-card', 'info'],
        'invoice_paid' => ['Invoice paid', 'Invoice :ref of :name has been paid (:total).', 'heroicon-o-banknotes', 'success'],
        'ticket_created' => ['New support ticket', ':name opened ticket :ref: :subject', 'heroicon-o-lifebuoy', 'warning'],
        'ticket_reply' => ['Customer replied', ':name replied to ticket :ref.', 'heroicon-o-chat-bubble-left-right', 'info'],
        'contact_message' => ['New contact message', ':name sent a message: :subject', 'heroicon-o-envelope', 'info'],
        'newsletter' => ['New newsletter subscriber', ':email subscribed to the newsletter.', 'heroicon-o-newspaper', 'gray'],
        'review' => ['New review', ':name left a :rating★ review.', 'heroicon-o-star', 'warning'],
        'photo_uploaded' => ['Customer uploaded a photo', ':name added a photo to project :ref.', 'heroicon-o-photo', 'gray'],
        'account_deleted' => ['Customer deleted account', ':name deleted their account.', 'heroicon-o-user-minus', 'danger'],
    ];

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** Store a step and notify the admins (unless switched off in Settings → Notifications). */
    public static function record(string $event, ?Customer $customer = null, array $data = [], ?string $url = null, bool $notify = true): ?self
    {
        try {
            $data += ['name' => $customer ? ($customer->contact_name ?: ($customer->company_name ?: $customer->email)) : ($data['email'] ?? '')];
            $row = static::create([
                'customer_id' => $customer?->id,
                'event' => $event,
                'data' => $data,
                'url' => $url ?? ($customer ? static::customerUrl($customer) : null),
                'created_at' => now(),
            ]);
            if ($notify && static::enabled($event)) {
                Notification::send(static::recipients(), new CustomerActivityNotification($row));
            }

            return $row;
        } catch (\Throwable $e) {
            // a notification problem must never break the customer's action
            \Log::warning("Customer event '$event' failed: " . $e->getMessage());

            return null;
        }
    }

    public static function enabled(string $event): bool
    {
        return (bool) Setting::get('notifications', 'event_' . $event, true);
    }

    public static function emailEnabled(): bool
    {
        return (bool) Setting::get('notifications', 'email', false);
    }

    /** Team members who follow customer activity. */
    public static function recipients()
    {
        // Only roles that exist: role() throws on an unknown name (fresh installs, tests)
        $roles = \Spatie\Permission\Models\Role::whereIn('name', ['super-admin', 'admin', 'manager'])
            ->where('guard_name', 'web')->pluck('name')->all();

        if ($roles === []) {
            return User::query()->whereRaw('1 = 0')->get();
        }

        return User::role($roles)->where('is_active', true)->get();
    }

    public static function customerUrl(Customer $customer): ?string
    {
        return \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\CustomerResource::class, $customer);
    }

    // ─── Display (in the current language) ─────────────────────────────

    public function title(): string
    {
        return admin_t(static::EVENTS[$this->event][0] ?? $this->event);
    }

    public function text(): string
    {
        $template = admin_t(static::EVENTS[$this->event][1] ?? '');
        $replace = collect($this->data ?? [])->mapWithKeys(fn ($v, $k) => [':' . $k => is_scalar($v) ? (string) $v : ''])->all();
        // longest placeholders first (":ref" must not eat ":refund")
        uksort($replace, fn ($a, $b) => strlen($b) - strlen($a));

        return trim(strtr($template, $replace));
    }

    public function icon(): string
    {
        return static::EVENTS[$this->event][2] ?? 'heroicon-o-bell';
    }

    public function color(): string
    {
        return static::EVENTS[$this->event][3] ?? 'gray';
    }
}
