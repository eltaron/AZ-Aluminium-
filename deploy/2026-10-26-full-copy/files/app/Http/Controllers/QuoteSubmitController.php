<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Services\QuoteService;
use Illuminate\Http\Request;

class QuoteSubmitController extends Controller
{
    public function __construct(private QuoteService $quoteService) {}

    public function submit(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|max:255',
            'contact_name' => 'required|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|max:50',
            'product_id' => 'nullable|exists:products,id',
            'description' => 'required|string',
            'quantity' => 'nullable|numeric|min:1',
            'dimensions' => 'nullable|string',
        ]);

        $customer = Customer::firstOrCreate(
            ['email' => $data['email']],
            [
                'company_name' => $data['company_name'],
                'contact_name' => $data['contact_name'],
                'phone' => $data['phone'] ?? '',
                'status' => 'lead',
                'lifecycle_stage' => 'lead',
            ]
        );

        $quote = Quote::create([
            'customer_id' => $customer->id,
            'status' => 'pending',
            'notes' => $data['description'] . "\nDimensions: " . ($data['dimensions'] ?? 'N/A'),
            'valid_until' => now()->addDays(30),
        ]);

        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => $data['product_id'] ? \App\Models\Product::find($data['product_id'])->name : 'Custom Request',
            'description' => $data['description'],
            'quantity' => $data['quantity'] ?? 1,
            'unit_price' => 0,
            'total' => 0,
        ]);

        \App\Models\CustomerEvent::record('quote_requested', $customer, ['ref' => $quote->quote_number, 'total' => '—'], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        session()->flash('success', 'Quote request submitted successfully. We will contact you soon.');

        return redirect()->route('quote');
    }
}
