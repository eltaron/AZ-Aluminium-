@php $brand = \App\Support\EmailBranding::brandColor(); $end = app()->getLocale() === 'ar' ? 'left' : 'right'; @endphp
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border:1px solid #e2e8f0;border-radius:8px;border-collapse:separate;margin:8px 0 20px;font-size:14px;">
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.invoice_created.invoice') }}</td><td style="padding:10px 14px;text-align:{{ $end }};font-weight:600;color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ $invoice->invoice_number }}</td></tr>
@if($invoice->issue_date)
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.invoice_created.issue_date') }}</td><td style="padding:10px 14px;text-align:{{ $end }};color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ \App\Support\EmailTemplates::date($invoice->issue_date) }}</td></tr>
@endif
@if($invoice->due_date)
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.invoice_created.due_date') }}</td><td style="padding:10px 14px;text-align:{{ $end }};color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ \App\Support\EmailTemplates::date($invoice->due_date) }}</td></tr>
@endif
@if($invoice->subtotal !== null)
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.invoice_created.subtotal') }}</td><td style="padding:10px 14px;text-align:{{ $end }};color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ \App\Support\EmailTemplates::money($invoice->subtotal) }}</td></tr>
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.invoice_created.vat') }} ({{ rtrim(rtrim((string) $invoice->tax_rate, '0'), '.') }}%)</td><td style="padding:10px 14px;text-align:{{ $end }};color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ \App\Support\EmailTemplates::money($invoice->tax_amount ?? 0) }}</td></tr>
@endif
<tr><td style="padding:12px 14px;background:#f8fafc;font-weight:700;color:#0f172a;">{{ __('email.invoice_created.total') }}</td><td style="padding:12px 14px;background:#f8fafc;text-align:{{ $end }};font-size:17px;font-weight:800;color:{{ $brand }};">{{ \App\Support\EmailTemplates::money($invoice->total ?? 0) }}</td></tr>
</table>
