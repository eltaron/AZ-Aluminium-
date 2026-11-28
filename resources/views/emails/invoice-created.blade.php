@component('mail::message')
# {{ __('email.quote_lifecycle.hello') }} {{ $invoice->customer?->getNameAttribute() }}

{{ __('email.invoice_created.intro') }}

**{{ __('email.invoice_created.invoice') }}:** {{ $invoice->invoice_number }}

**{{ __('email.invoice_created.issue_date') }}:** @if($invoice->issue_date){{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}@endif

**{{ __('email.invoice_created.due_date') }}:** @if($invoice->due_date){{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}@endif

@if($invoice->subtotal !== null)
**{{ __('email.invoice_created.subtotal') }}:** &euro;{{ number_format($invoice->subtotal, 2) }}

**{{ __('email.invoice_created.vat') }} ({{ rtrim(rtrim($invoice->tax_rate, '0'), '.') }}%):** &euro;{{ number_format($invoice->tax_amount ?? 0, 2) }}
@endif

**{{ __('email.invoice_created.total') }}:** &euro;{{ number_format($invoice->total ?? 0, 2) }}

{{ __('email.invoice_created.download_body') }}

@component('mail::button', ['url' => $portalUrl])
{{ __('email.invoice_created.view_invoice') }}
@endcomponent

{{ __('email.common.thank_you') }}

<br>
{{ \App\Support\EmailBranding::siteName() }}
@endcomponent