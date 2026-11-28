@php $brand = \App\Support\EmailBranding::brandColor(); $end = app()->getLocale() === 'ar' ? 'left' : 'right'; @endphp
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border:1px solid #e2e8f0;border-radius:8px;border-collapse:separate;margin:8px 0 20px;font-size:14px;">
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.quote.quote_number') }}</td><td style="padding:10px 14px;text-align:{{ $end }};font-weight:600;color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ $quote->quote_number }}</td></tr>
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.quote.date') }}</td><td style="padding:10px 14px;text-align:{{ $end }};color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ \App\Support\EmailTemplates::date($quote->quote_date ?? $quote->created_at) }}</td></tr>
@if($quote->valid_until)
<tr><td style="padding:10px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;">{{ __('email.quote.valid_until') }}</td><td style="padding:10px 14px;text-align:{{ $end }};color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ \App\Support\EmailTemplates::date($quote->valid_until) }}</td></tr>
@endif
@if(empty($hideTotal))
<tr><td style="padding:12px 14px;background:#f8fafc;font-weight:700;color:#0f172a;">{{ __('email.quote.total') }}</td><td style="padding:12px 14px;background:#f8fafc;text-align:{{ $end }};font-size:17px;font-weight:800;color:{{ $brand }};">{{ \App\Support\EmailTemplates::money($quote->total) }}</td></tr>
@endif
</table>
