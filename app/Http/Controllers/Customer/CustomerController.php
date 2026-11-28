<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\Quote;
use App\Models\Project;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Invoice;
use App\Services\QuoteService;

class CustomerController extends Controller
{
    private function getCustomer()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) abort(403, __('frontend.customer.access_required'));
        return $customer;
    }

    /** Review of a completed order; shown on the product page once the team approves it. */
    public function leaveReview(Request $request, \App\Models\Order $order)
    {
        $customer = $this->getCustomer();
        abort_if($order->customer_id !== $customer->id, 403);
        if ($order->status !== 'completed') {
            return response()->json(['success' => false, 'message' => __('frontend.customer.orders.review_only_completed')], 422);
        }
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:5|max:2000',
        ]);
        // configured verandas have no product line: use the system of the quote, else the main product
        $productId = $order->items()->whereNotNull('product_id')->value('product_id')
            ?? ($order->quote?->configurator_data['product_id'] ?? null)
            ?? \App\Models\Product::where('is_active', true)->orderBy('sort_order')->value('id');
        if (! $productId) {
            return response()->json(['success' => false, 'message' => __('frontend.common.error')], 422);
        }

        \App\Models\CustomerEvent::record('review', $customer, ['rating' => $data['rating']], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\ProductReviewResource::class));
        \App\Models\ProductReview::create([
            'product_id' => $productId,
            'customer_name' => $customer->contact_name ?: $customer->company_name,
            'email' => $customer->email,
            'rating' => $data['rating'],
            'review' => $data['review'],
            'is_approved' => false,
        ]);

        return response()->json(['success' => true, 'message' => __('frontend.customer.orders.thank_you_desc')]);
    }
    public function updateProfile(Request $request)
    {
        $customer = $this->getCustomer();

        $request->validate([
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
        ]);

        $customer->update($request->only([
            'contact_name', 'email', 'phone', 'company_name', 'language',
            'address', 'city', 'country', 'postal_code',
        ]));

        return response()->json(['success' => true, 'message' => __('frontend.messages.profile_updated')]);
    }

    public function uploadAvatar(Request $request)
    {
        $customer = $this->getCustomer();

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            $path = $request->file('avatar')->store('avatars', 'public');
            $saved = $customer->update(['avatar' => $path]);

            if (!$saved) {
                return response()->json(['success' => false, 'message' => __('frontend.messages.upload_failed')], 422);
            }

            return response()->json([
                'success' => true,
                'message' => __('frontend.messages.avatar_updated'),
                'avatar' => asset('storage/' . $path),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.upload_failed')], 422);
        }
    }

    public function replyTicket(Request $request, Ticket $ticket)
    {
        $customer = $this->getCustomer();
        if ($ticket->customer_id !== $customer->id) abort(403);

        $request->validate([
            'message' => 'required|string|max:5000',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:20480',
        ]);

        $attachments = $this->storeAttachments($request);

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => null,
            'message' => $request->message,
            'attachments' => $attachments,
        ]);
        \App\Models\CustomerEvent::record('ticket_reply', $customer, ['ref' => $ticket->ticket_number], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\TicketResource::class, $ticket));

        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
        }

        return response()->json([
            'success' => true,
            'message' => __('frontend.messages.reply_sent'),
            'data' => [
                'from' => 'customer',
                'name' => $customer->contact_name,
                'text' => $message->message,
                'time' => $message->created_at->format('d M Y, H:i'),
                'attachments' => $attachments,
            ]
        ]);
    }

    private function storeAttachments(Request $request): array
    {
        if (!$request->hasFile('attachments')) {
            return [];
        }

        $stored = [];
        foreach ($request->file('attachments') as $file) {
            $path = $file->store('tickets', 'public');
            $stored[] = [
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'type' => $file->getMimeType(),
                'url' => asset('storage/' . $path),
            ];
        }
        return $stored;
    }

    public function closeTicket(Request $request, Ticket $ticket)
    {
        $customer = $this->getCustomer();
        if ($ticket->customer_id !== $customer->id) abort(403);

        $ticket->update(['status' => 'closed']);

        return response()->json(['success' => true, 'message' => __('frontend.messages.ticket_closed')]);
    }

    public function createTicket(Request $request)
    {
        $customer = $this->getCustomer();

        $request->validate([
            'subject' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high,urgent',
            'message' => 'required|string|max:5000',
            'order_ref' => 'nullable|string|max:100',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:20480',
        ]);

        $attachments = $this->storeAttachments($request);

        $order = null;
        if ($request->filled('order_ref')) {
            $order = Order::where('customer_id', $customer->id)
                ->where('order_number', $request->order_ref)
                ->first();
        }

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject' => $request->subject,
            'description' => $request->message,
            'priority' => $request->priority,
            'status' => 'open',
            'order_id' => $order?->id,
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => null,
            'message' => $request->message,
            'attachments' => $attachments,
        ]);

        \App\Models\CustomerEvent::record('ticket_created', $customer, ['ref' => $ticket->ticket_number, 'subject' => $request->subject], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\TicketResource::class, $ticket));

        return response()->json([
            'success' => true,
            'message' => __('frontend.messages.ticket_created'),
            'ref' => $ticket->ticket_number ?? 'TKT-' . str_pad($ticket->id, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function markNotificationRead(Request $request, $id)
    {
        $customer = $this->getCustomer();
        if (!$customer) return response()->json(['success' => false], 401);
        $notification = $customer->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        $customer = $this->getCustomer();
        if (!$customer) return response()->json(['success' => false], 401);
        $customer->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }

    public function acceptQuote(Request $request, Quote $quote)
    {
        $customer = $this->getCustomer();
        if ($quote->customer_id !== $customer->id) abort(403);

        // Check if quote is expired
        if ($quote->valid_until && $quote->valid_until->isPast() && !in_array($quote->status, ['completed', 'rejected'])) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.this_quote_has_expired')], 422);
        }

        // Check if quote can be accepted (only active status)
        if (!$quote->isActive()) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.this_quote_is_not_available_for_acceptan')], 422);
        }

        // Validate terms acceptance
        if (!$request->boolean('terms_accepted')) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.you_must_accept_the_terms_and_conditions')], 422);
        }

        $order = app(\App\Services\QuoteService::class)->acceptQuote($quote);
        \App\Models\CustomerEvent::record('quote_accepted', $customer, ['ref' => $quote->quote_number, 'total' => \App\Support\EmailTemplates::money($quote->total)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        return response()->json([
            'success' => true,
            'message' => __('frontend.messages.quote_accepted_your_order_has_been_crea'),
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);
    }

    public function rejectQuote(Request $request, Quote $quote)
    {
        $customer = $this->getCustomer();
        if ($quote->customer_id !== $customer->id) abort(403);

        $reason = $request->input('reason', 'Customer declined the quote.');

        app(\App\Services\QuoteService::class)->rejectQuote($quote, $reason);
        \App\Models\CustomerEvent::record('quote_rejected', $customer, ['ref' => $quote->quote_number], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        return response()->json(['success' => true, 'message' => __('frontend.messages.quote_rejected')]);
    }

    public function negotiateQuote(Request $request, Quote $quote)
    {
        $customer = $this->getCustomer();
        if ($quote->customer_id !== $customer->id) abort(403);

        $note = $request->input('notes', 'Customer requested modifications / negotiation.');
        $existingNotes = $quote->notes ?? '';
        $quote->update([
            'status' => 'negotiating',
            'notes' => trim($existingNotes . "\n[Negotiation Request]: " . $note),
        ]);

        \App\Models\CustomerEvent::record('quote_negotiation', $customer, ['ref' => $quote->quote_number], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        return response()->json(['success' => true, 'message' => __('frontend.messages.negotiation_request_sent')]);
    }

    public function downloadInvoicePdf(Invoice $invoice)
    {
        $customer = $this->getCustomer();
        if ($invoice->customer_id !== $customer->id) {
            abort(403, __('frontend.messages.unauthorized_access_to_invoice'));
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function changePassword(Request $request)
    {
        $customer = $this->getCustomer();
        $user = \App\Models\User::where('email', $customer->email)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.no_user_account_found')], 404);
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.current_password_is_incorrect')], 422);
        }

        $user->forceFill([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ])->save();

        return response()->json(['success' => true, 'message' => __('frontend.messages.password_updated_successfully')]);
    }

    public function updateNotifications(Request $request)
    {
        $customer = $this->getCustomer();
        
        $preferences = [
            'email_notif' => $request->boolean('email_notif', true),
            'sms_notif' => $request->boolean('sms_notif', true),
            'quote_expiry' => $request->boolean('quote_expiry', true),
            'promo_notif' => $request->boolean('promo_notif', false),
        ];

        // Store inside customer notes/metadata
        $notes = $customer->notes ?? [];
        if (is_string($notes)) {
            $notes = ['text' => $notes];
        }
        $notes['notification_preferences'] = $preferences;
        $customer->notes = $notes;
        $customer->save();

        return response()->json(['success' => true, 'message' => __('frontend.messages.notification_preferences_saved')]);
    }

    public function deleteAccount(Request $request)
    {
        $customer = $this->getCustomer();
        $user = \App\Models\User::where('email', $customer->email)->first();

        // Mark customer as inactive / archived
        $customer->update(['status' => 'inactive']);
        // Customers with quotes/orders/... are kept for the records and only archived.
        if ($customer->hasTransactions(fresh: true)) {
            $customer->archive();
        } else {
            $customer->delete(); // Soft delete customer
        }

        if ($user) {
            $user->delete(); // Soft delete user
        }
        \App\Models\CustomerEvent::record('account_deleted', $customer);
        session()->forget('customer_id');

        return response()->json(['success' => true, 'message' => __('frontend.messages.account_deletion_processed')]);
    }

    public function uploadProjectPhoto(Request $request, Project $project)
    {
        $customer = $this->getCustomer();
        if ($project->customer_id !== $customer->id) abort(403);

        $request->validate([
            'photo' => 'required|image|max:10240',
        ]);

        try {
            $item = GalleryItem::create([
                'project_id' => $project->id,
                'title' => ['en' => $request->input('title', 'Customer photo')],
                'is_active' => true,
                'is_featured' => false,
                'show_on_homepage' => false,
            ]);

            $item->addMediaFromRequest('photo')
                ->toMediaCollection('gallery_images');
            \App\Models\CustomerEvent::record('photo_uploaded', $customer, ['ref' => $project->name ?? ('#' . $project->id)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\ProjectResource::class, $project));

            return response()->json(['success' => true, 'message' => __('frontend.messages.photo_uploaded')]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => __('frontend.messages.upload_failed')], 422);
        }
    }
}
