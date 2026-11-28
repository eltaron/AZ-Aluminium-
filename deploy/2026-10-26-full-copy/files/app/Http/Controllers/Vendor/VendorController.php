<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\SupplierPurchaseOrder;
use App\Models\SupplierQuote;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/** JSON endpoints behind the buttons of the vendor (supplier) portal. */
class VendorController extends Controller
{
    private function getSupplier(): Supplier
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (! $supplier) {
            abort(403, __('frontend.vendor.access_required'));
        }

        return $supplier;
    }

    /** The login account of the supplier (matched on e-mail). */
    private function vendorUser(Supplier $supplier): ?User
    {
        return auth()->user() ?? User::where('email', $supplier->email)->first();
    }

    private function ok(string $message, array $extra = []): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message] + $extra);
    }

    // ─── Quotes ──────────────────────────────────────────────────

    private function ownQuote(SupplierQuote $supplierQuote): Supplier
    {
        $supplier = $this->getSupplier();
        abort_if($supplierQuote->supplier_id !== $supplier->id, 403);

        return $supplier;
    }

    private function pricingData(Request $request): array
    {
        return $request->validate([
            'amount' => 'nullable|numeric|min:0',
            'subtotal' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'tax' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:5000',
            'valid_until' => 'nullable|date',
            'form_data' => 'nullable|array',
        ]);
    }

    private function savePricing(SupplierQuote $supplierQuote, array $data, string $status): void
    {
        $subtotal = (float) ($data['subtotal'] ?? $data['amount'] ?? 0);
        $discount = (float) ($data['discount'] ?? 0);
        $tax = (float) ($data['tax'] ?? 0);
        $afterDiscount = $subtotal - $subtotal * $discount / 100;
        $total = $data['amount'] ?? round($afterDiscount + $afterDiscount * $tax / 100, 2);

        $supplierQuote->update([
            'amount' => $total,
            'notes' => $data['notes'] ?? $supplierQuote->notes,
            'valid_until' => $data['valid_until'] ?? $supplierQuote->valid_until,
            'details' => array_filter([
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'form_data' => $data['form_data'] ?? ($supplierQuote->details['form_data'] ?? null),
            ], fn ($v) => $v !== null),
            'status' => $status,
        ]);
    }

    /** Vendor sends the price: the team then accepts or rejects it in the admin. */
    public function priceQuote(Request $request, SupplierQuote $supplierQuote): JsonResponse
    {
        $supplier = $this->ownQuote($supplierQuote);
        $data = $this->pricingData($request);
        if (((float) ($data['amount'] ?? $data['subtotal'] ?? 0)) <= 0) {
            return response()->json(['success' => false, 'message' => __('frontend.vendor.quotes.missing_amount_text')], 422);
        }
        $this->savePricing($supplierQuote, $data, 'sent');

        try {
            app(\App\Services\NotificationService::class)->notifyAdmins(
                admin_t('Supplier price received') . ': ' . $supplier->company_name,
                ($supplierQuote->quote?->quote_number ?? '') . ' — € ' . number_format((float) $supplierQuote->amount, 2, ',', '.'),
                null,
            );
        } catch (\Throwable $e) {
            \Log::warning('Supplier price notification failed: ' . $e->getMessage());
        }

        return $this->ok(__('frontend.vendor.quotes.quote_sent_text'));
    }

    public function saveDraft(Request $request, SupplierQuote $supplierQuote): JsonResponse
    {
        $this->ownQuote($supplierQuote);
        $this->savePricing($supplierQuote, $this->pricingData($request), 'draft');

        return $this->ok(__('frontend.vendor.quotes.draft_saved_text'));
    }

    /** A declined request can be priced again. */
    public function reopenQuote(SupplierQuote $supplierQuote): JsonResponse
    {
        $this->ownQuote($supplierQuote);
        $supplierQuote->update(['status' => 'draft']);

        return $this->ok(__('frontend.vendor.quotes.reopened_text'));
    }

    // ─── Orders ──────────────────────────────────────────────────

    public function updateOrderStatus(Request $request, SupplierPurchaseOrder $purchaseOrder): JsonResponse
    {
        $supplier = $this->getSupplier();
        abort_if($purchaseOrder->supplier_id !== $supplier->id, 403);

        $request->validate(['status' => 'required|in:ordered,received,completed,cancelled']);
        $purchaseOrder->update(['status' => $request->status]);

        return $this->ok(__('frontend.vendor.orders.status_updated'));
    }

    // ─── Tickets ─────────────────────────────────────────────────

    /** Tickets the vendor may see: assigned to their account or opened for their company. */
    private function ownTicket(Ticket $ticket): User
    {
        $supplier = $this->getSupplier();
        $user = $this->vendorUser($supplier);
        $customerId = Customer::where('email', $supplier->email)->value('id');
        abort_unless($user && ($ticket->assigned_to === $user->id || ($customerId && $ticket->customer_id === $customerId)), 403);

        return $user;
    }

    public function replyTicket(Request $request, Ticket $ticket): JsonResponse
    {
        $user = $this->ownTicket($ticket);
        $request->validate(['message' => 'required|string|max:5000']);

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        return $this->ok(__('frontend.vendor.tickets.reply_sent'), [
            'data' => [
                'from' => 'vendor',
                'name' => $user->name ?? 'Support',
                'text' => $message->message,
                'time' => $message->created_at->format('d M Y, H:i'),
            ],
        ]);
    }

    public function closeTicket(Ticket $ticket): JsonResponse
    {
        $this->ownTicket($ticket);
        $ticket->update(['status' => 'closed', 'closed_at' => now()]);

        return $this->ok(__('frontend.vendor.tickets.closed'));
    }

    public function createTicket(Request $request): JsonResponse
    {
        $supplier = $this->getSupplier();
        $user = $this->vendorUser($supplier);

        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high,urgent',
            'customer_name' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'order_ref' => 'nullable|string|max:100',
        ]);

        // the ticket belongs to the vendor's own company record (never a customer made from a typed name)
        $customer = Customer::findOrCreateWithDedup([
            'email' => $supplier->email,
            'contact_name' => $supplier->contact_name ?: $supplier->company_name,
            'company_name' => $supplier->company_name,
            'phone' => $supplier->phone,
        ]);
        $order = filled($data['order_ref'] ?? null) ? \App\Models\Order::where('order_number', $data['order_ref'])->first() : null;

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'order_id' => $order?->id,
            'subject' => $data['subject'],
            'description' => $data['message'] . (filled($data['customer_name'] ?? null) ? "\n\n" . __('frontend.vendor.tickets.end_customer') . ': ' . $data['customer_name'] : ''),
            'priority' => $data['priority'],
            'status' => 'open',
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user?->id,
            'message' => $data['message'],
        ]);

        return $this->ok(__('frontend.vendor.tickets.created'), ['ref' => $ticket->ticket_number]);
    }

    // ─── Notifications ───────────────────────────────────────────

    public function markNotificationsRead(Request $request): JsonResponse
    {
        $user = $this->vendorUser($this->getSupplier());
        if ($user) {
            $query = $user->unreadNotifications();
            if ($request->filled('id')) {
                $query->where('id', $request->input('id'));
            }
            $query->update(['read_at' => now()]);
        }

        return $this->ok(__('frontend.vendor.notifications.marked_read'));
    }

    // ─── Profile ─────────────────────────────────────────────────

    /** Saves the business or the address block (each form sends only its own fields). */
    public function updateProfile(Request $request): JsonResponse
    {
        $supplier = $this->getSupplier();

        $data = $request->validate([
            'company_name' => 'sometimes|required|string|max:255',
            'contact_name' => 'sometimes|nullable|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'sometimes|nullable|string|max:50',
            'website' => 'sometimes|nullable|string|max:255',
            'address' => 'sometimes|nullable|string|max:500',
            'city' => 'sometimes|nullable|string|max:255',
            'country' => 'sometimes|nullable|string|max:255',
            'postal_code' => 'sometimes|nullable|string|max:20',
            'vat_number' => 'sometimes|nullable|string|max:50',
        ]);

        $supplier->update($data);

        return $this->ok(__('frontend.vendor.profile.saved_title'));
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $user = $this->vendorUser($this->getSupplier());
        abort_unless($user, 403);

        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        if (! Hash::check($data['current_password'], $user->password)) {
            return response()->json(['success' => false, 'message' => __('frontend.vendor.profile.wrong_password')], 422);
        }
        $user->update(['password' => Hash::make($data['password'])]);

        return $this->ok(__('frontend.vendor.profile.password_updated_text'));
    }

    public function updatePreferences(Request $request): JsonResponse
    {
        $user = $this->vendorUser($this->getSupplier());
        abort_unless($user, 403);
        $keys = ['email', 'sms', 'quotes', 'orders', 'weekly'];
        $data = $request->validate(collect($keys)->mapWithKeys(fn ($k) => [$k => 'boolean'])->all());

        $prefs = is_array($user->notification_preferences) ? $user->notification_preferences : (json_decode((string) $user->notification_preferences, true) ?: []);
        $user->update(['notification_preferences' => array_merge($prefs, ['vendor' => array_merge($prefs['vendor'] ?? [], $data)])]);

        return $this->ok(__('frontend.vendor.profile.preferences_saved'));
    }

    /** Everything we store about the supplier, as a JSON download. */
    public function exportData()
    {
        $supplier = $this->getSupplier();
        $data = [
            'exported_at' => now()->toIso8601String(),
            'supplier' => $supplier->only(['company_name', 'contact_name', 'email', 'phone', 'mobile', 'website', 'address', 'postal_code', 'city', 'country', 'vat_number']),
            'quotes' => SupplierQuote::with('quote:id,quote_number')->where('supplier_id', $supplier->id)->get()
                ->map(fn ($q) => ['quote' => $q->quote?->quote_number, 'amount' => $q->amount, 'status' => $q->status, 'notes' => $q->notes, 'date' => $q->created_at?->toDateString()]),
            'purchase_orders' => SupplierPurchaseOrder::where('supplier_id', $supplier->id)->get(['id', 'status', 'created_at']),
        ];

        return response()->streamDownload(
            fn () => print(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)),
            'my-data-' . now()->format('Y-m-d') . '.json',
            ['Content-Type' => 'application/json'],
        );
    }

    /** Account removal is done by the team (open orders and invoices must be settled first). */
    public function requestDeletion(): JsonResponse
    {
        $supplier = $this->getSupplier();
        app(\App\Services\NotificationService::class)->notifyAdmins(
            admin_t('Account deletion requested'),
            $supplier->company_name . ' (' . $supplier->email . ')',
            \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\SupplierResource::class, $supplier),
        );

        return $this->ok(__('frontend.vendor.profile.deletion_requested'));
    }
}
