<?php

namespace App\Services;

use App\Models\Measurement;
use App\Models\Quote;
use App\Models\QuoteItem;

class MeasurementService
{
    public function createMeasurement(array $data): Measurement
    {
        return Measurement::create($data);
    }

    public function createRevisedQuote(Measurement $measurement, array $quoteData): Quote
    {
        $quote = Quote::create([
            'customer_id' => $measurement->customer_id,
            'quote_number' => $this->generateQuoteNumber(),
            'status' => 'draft',
            'subtotal' => $quoteData['subtotal'] ?? 0,
            'total' => $quoteData['total'] ?? 0,
            'notes' => 'Revised quote based on measurement #' . $measurement->id,
            'valid_until' => now()->addDays(30),
        ]);

        $measurement->update(['quote_id' => $quote->id]);

        if (isset($quoteData['items'])) {
            foreach ($quoteData['items'] as $item) {
                QuoteItem::create(array_merge($item, ['quote_id' => $quote->id]));
            }
        }

        return $quote;
    }

    private function generateQuoteNumber(): string
    {
        return 'Q-' . date('Ymd') . '-' . str_pad(Quote::max('id') + 1 ?? 1, 4, '0', STR_PAD_LEFT);
    }
}
