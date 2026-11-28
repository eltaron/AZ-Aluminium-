<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Bill;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class InvoiceActionsController extends Controller
{
    public function downloadPdf(Invoice $invoice): Response
    {
        $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function preview(Invoice $invoice): \Illuminate\Contracts\View\View
    {
        return view('pdf.invoice', ['invoice' => $invoice]);
    }
}
