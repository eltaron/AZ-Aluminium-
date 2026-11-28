<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Services\QuoteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QuoteActionsController extends Controller
{
    public function __construct(private QuoteService $quoteService) {}

    public function sendQuote(Quote $quote)
    {
        $this->quoteService->sendQuoteToCustomer($quote);
        notify()->success('Quote sent to customer successfully.');
        return back();
    }

    public function downloadPdf(Request $request, Quote $quote): Response
    {
        // ?lang=ar&show=customer,details,... (from the Print dialog); without them: customer language, default sections
        $show = $request->filled('show') ? array_filter(explode(',', (string) $request->query('show')), fn ($s) => $s !== 'none') : null;
        $pdf = \App\Support\QuotePdf::make($quote, $request->query('lang'), $show);
        $name = \App\Support\QuotePdf::filename($quote);

        // ?inline=1 opens the PDF in the browser (Preview), otherwise it downloads (Print)
        return $request->boolean('inline') ? $pdf->stream($name) : $pdf->download($name);
    }

    public function previewTemplate(Request $request)
    {
        $template = $request->get('template', 'minimal');
        $quote = Quote::latest('id')->first();

        if (!$quote) {
            return response('No quotes available for preview yet.', 404);
        }

        return match ($template) {
            'minimal' => view('emails.quote-minimal', ['quoteNumber' => $quote->quote_number]),
            'professional' => view('pdf.quote', ['quote' => $quote]),
            default => view('emails.quote', ['quote' => $quote]),
        };
    }
}
