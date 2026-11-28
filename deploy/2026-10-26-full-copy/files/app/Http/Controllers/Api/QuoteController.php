<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Services\QuoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Customer answers on the public quote link (/quote/{token}). The page posts normal forms
 * (redirect back with a message); API clients that ask for JSON get JSON.
 */
class QuoteController extends Controller
{
    public function __construct(private QuoteService $quoteService) {}

    private function quote(string $token): Quote
    {
        try {
            $id = decrypt($token);
        } catch (\Throwable $e) {
            abort(404);
        }

        return Quote::with(['items', 'customer'])->findOrFail($id);
    }

    private function respond(Request $request, string $message, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->with($status < 400 ? 'status' : 'error', $message);
    }

    private function canAnswer(Quote $quote): bool
    {
        return in_array($quote->status, ['sent', 'viewed', 'draft', 'pending', 'active', 'negotiating'], true);
    }

    public function show(string $token): JsonResponse
    {
        $quote = $this->quote($token);
        $quote->update(['viewed_at' => now(), 'status' => $quote->status === 'sent' ? 'viewed' : $quote->status]);

        return response()->json(['quote' => $quote]);
    }

    public function accept(Request $request, string $token): JsonResponse|RedirectResponse
    {
        $quote = $this->quote($token);
        if (! $this->canAnswer($quote)) {
            return $this->respond($request, __('frontend.public_quote.already_answered'), 422);
        }
        $this->quoteService->acceptQuote($quote);
        \App\Models\CustomerEvent::record('quote_accepted', $quote->customer, ['ref' => $quote->quote_number, 'total' => \App\Support\EmailTemplates::money($quote->total)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        return $this->respond($request, __('frontend.public_quote.accepted'));
    }

    public function reject(Request $request, string $token): JsonResponse|RedirectResponse
    {
        $quote = $this->quote($token);
        $data = $request->validate(['reason' => 'nullable|string|max:2000']);
        if (! $this->canAnswer($quote)) {
            return $this->respond($request, __('frontend.public_quote.already_answered'), 422);
        }
        $this->quoteService->rejectQuote($quote, $data['reason'] ?? null);
        \App\Models\CustomerEvent::record('quote_rejected', $quote->customer, ['ref' => $quote->quote_number], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        return $this->respond($request, __('frontend.public_quote.rejected'));
    }

    public function negotiate(Request $request, string $token): JsonResponse|RedirectResponse
    {
        $quote = $this->quote($token);
        $data = $request->validate(['message' => 'required|string|max:2000']);
        if (! $this->canAnswer($quote)) {
            return $this->respond($request, __('frontend.public_quote.already_answered'), 422);
        }
        // only the customer's message — never the whole request (CSRF token etc.)
        $this->quoteService->negotiateQuote($quote, ['message' => $data['message']]);
        \App\Models\CustomerEvent::record('quote_negotiation', $quote->customer, ['ref' => $quote->quote_number], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        return $this->respond($request, __('frontend.public_quote.negotiation_sent'));
    }
}
