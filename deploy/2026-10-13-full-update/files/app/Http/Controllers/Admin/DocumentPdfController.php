<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Support\DocumentPdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** PDF of a sales order or an invoice, from the Print dialog (?lang=ar&show=customer,details,...&inline=1). */
class DocumentPdfController extends Controller
{
    public function order(Request $request, Order $order): Response
    {
        return $this->pdf($request, $order);
    }

    public function invoice(Request $request, Invoice $invoice): Response
    {
        return $this->pdf($request, $invoice);
    }

    private function pdf(Request $request, Order|Invoice $document): Response
    {
        $show = $request->filled('show') ? array_filter(explode(',', (string) $request->query('show')), fn ($s) => $s !== 'none') : null;
        $pdf = DocumentPdf::make($document, $request->query('lang'), $show);
        $name = DocumentPdf::filename($document);

        return $request->boolean('inline') ? $pdf->stream($name) : $pdf->download($name);
    }
}
