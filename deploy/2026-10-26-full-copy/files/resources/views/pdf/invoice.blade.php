@php
    $setting = fn (string $group, string $name, $default = '') => \App\Models\Setting::get($group, $name, $default) ?: $default;
    $money = fn ($v) => '€ ' . number_format((float) $v, 2, ',', '.');
    $company = \App\Support\EmailBranding::siteName();
    $iban = $setting('quotes', 'company_iban');
    $vatNumber = $setting('quotes', 'company_vat');
    $kvk = $setting('quotes', 'company_kvk');
    $phone = $setting('general', 'site_phone');
    $email = $setting('general', 'site_email', \App\Support\EmailBranding::contactEmail());
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head><meta charset="utf-8"><title>{{ __('invoice_pdf.invoice_number', ['ref' => $invoice->invoice_number]) }}</title>
<style>
body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
.header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1b405e; padding-bottom: 20px; }
.header h1 { color: #1b405e; font-size: 24px; margin: 0; }
.header .invoice-label { color: #ef4444; font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 3px; }
.details { margin-bottom: 30px; }
.details table { width: 100%; }
.details td { padding: 4px 8px; }
.details td:first-child { font-weight: bold; width: 120px; color: #555; }
table.items { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
table.items th { background: #1b405e; color: #fff; padding: 10px; text-align: left; font-size: 11px; }
table.items td { padding: 8px 10px; border-bottom: 1px solid #eee; }
.config { margin-bottom: 30px; }
.config h2 { color: #1b405e; font-size: 16px; margin: 0 0 10px; border-bottom: 2px solid #1b405e; padding-bottom: 6px; }
table.specs { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
table.specs th { background: #f0f4f8; color: #1b405e; padding: 6px 10px; text-align: left; font-size: 11px; }
table.specs td { padding: 5px 10px; border-bottom: 1px solid #eee; font-size: 11px; }
.config-item { margin-bottom: 10px; font-size: 12px; }
.config-item .sel-name { font-weight: bold; }
.totals { text-align: right; margin-bottom: 30px; }
.totals table { margin-left: auto; }
.totals td { padding: 4px 15px; }
.totals .grand-total { font-size: 16px; font-weight: bold; color: #1b405e; }
.footer { text-align: center; color: #999; font-size: 10px; border-top: 1px solid #eee; padding-top: 15px; }
.payment-info { background: #f8fafc; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
.payment-info h3 { margin: 0 0 10px; color: #1b405e; font-size: 13px; }
</style></head>
<body>
<div class="header">
    <div class="invoice-label">{{ __('invoice_pdf.invoice') }}</div>
    <h1>{{ $company }}</h1>
    <p>{{ __('invoice_pdf.invoice_number', ['ref' => $invoice->invoice_number]) }}</p>
    <p>{{ __('invoice_pdf.issue_date') }}: {{ $invoice->issue_date?->format('d-m-Y') }} | {{ __('invoice_pdf.due_date') }}: {{ $invoice->due_date?->format('d-m-Y') }}</p>
</div>
<div class="details">
    <table>
        <tr><td>{{ __('invoice_pdf.customer') }}:</td><td>{{ $invoice->customer?->company_name ?: ($invoice->customer?->contact_name ?? '—') }}</td></tr>
        <tr><td>{{ __('invoice_pdf.email') }}:</td><td>{{ $invoice->customer?->email ?? '—' }}</td></tr>
        <tr><td>{{ __('invoice_pdf.order') }}:</td><td>{{ $invoice->order?->order_number ?? '—' }}</td></tr>
    </table>
</div>
<table class="items">
    <thead><tr><th>#</th><th>{{ __('invoice_pdf.description') }}</th><th>{{ __('invoice_pdf.quantity') }}</th><th>{{ __('invoice_pdf.unit_price') }}</th><th>{{ __('invoice_pdf.total') }}</th></tr></thead>
    <tbody>
    @foreach($invoice->items as $i => $item)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item->description }}</td>
        <td>{{ rtrim(rtrim(number_format((float) $item->quantity, 2, ',', '.'), '0'), ',') }}</td>
        <td>{{ $money($item->unit_price) }}</td>
        <td>{{ $money($item->total) }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
@php $renderedDetails = 0; @endphp
@foreach($invoice->items as $i => $item)
    @php $itemSelections = $item->normalizedSelections(); @endphp
    @if(!empty($itemSelections))
        @include('pdf.partials.selections', [
            'selections' => $itemSelections,
            'heading' => $invoice->items->count() > 1
                ? (($i + 1) . '. ' . ($item->description ?? ''))
                : __('quote_pdf.configured_veranda'),
        ])
        @php $renderedDetails++; @endphp
    @endif
@endforeach
@if($renderedDetails === 0)
    @include('pdf.partials.configurator-summary', [
        'configuratorData' => $invoice->order?->quote?->configurator_data ?? null,
        'heading' => __('quote_pdf.configured_veranda'),
    ])
@endif
<div class="totals">
    <table>
        <tr><td>{{ __('invoice_pdf.subtotal') }}:</td><td>{{ $money($invoice->subtotal ?? 0) }}</td></tr>
        <tr><td>{{ __('invoice_pdf.tax') }} ({{ rtrim(rtrim((string) $invoice->tax_rate, '0'), '.') }}%):</td><td>{{ $money($invoice->tax_amount ?? 0) }}</td></tr>
        @if($invoice->discount > 0)<tr><td>{{ __('invoice_pdf.discount') }}:</td><td>{{ $money($invoice->discount) }}</td></tr>@endif
        <tr class="grand-total"><td>{{ __('invoice_pdf.total') }}:</td><td>{{ $money($invoice->total ?? 0) }}</td></tr>
        <tr><td>{{ __('invoice_pdf.paid') }}:</td><td>{{ $money($invoice->paid_amount ?? 0) }}</td></tr>
        <tr><td>{{ __('invoice_pdf.balance_due') }}:</td><td>{{ $money(($invoice->total ?? 0) - ($invoice->paid_amount ?? 0)) }}</td></tr>
    </table>
</div>
<div class="payment-info">
    <h3>{{ __('invoice_pdf.payment_information') }}</h3>
    <p>
        {{ $company }}<br>
        @if ($iban)IBAN: {{ $iban }}<br>@endif
        {{ __('invoice_pdf.payment_reference', ['ref' => $invoice->invoice_number]) }}
    </p>
</div>
<div class="footer">
    <p>
        {{ $company }}
        @if ($phone) | {{ $phone }}@endif
        @if ($email) | {{ $email }}@endif
        @if ($vatNumber) | {{ __('invoice_pdf.vat_number') }} {{ $vatNumber }}@endif
        @if ($kvk) | {{ __('invoice_pdf.chamber') }} {{ $kvk }}@endif
    </p>
</div>
</body>
</html>
