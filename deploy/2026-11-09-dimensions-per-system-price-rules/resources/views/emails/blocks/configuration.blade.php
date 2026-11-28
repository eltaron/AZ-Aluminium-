@php
    $brand = \App\Support\EmailBranding::brandColor();
    $end = app()->getLocale() === 'ar' ? 'left' : 'right';
    $data = $quote->configurator_data ?? [];
    $selections = $data['selections'] ?? [];
@endphp
@if(\App\Support\Dimensions::values($data) || count($selections))
<p style="font-size:15px;font-weight:700;color:{{ $brand }};margin:8px 0 10px;">{{ __('email.quote_confirmation.configuration') }}</p>
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border:1px solid #e2e8f0;border-radius:8px;border-collapse:separate;margin:0 0 20px;font-size:13px;">
@php $dims = \App\Support\Dimensions::values($data); @endphp
@if($dims)
<tr><td colspan="2" style="padding:10px 14px;background:#f8fafc;color:#475569;border-bottom:1px solid #e2e8f0;">@foreach($dims as $dimKey => $dimValue)<strong>{{ __('email.quote_confirmation.' . $dimKey) }}:</strong> {{ $dimValue }} m @if(! $loop->last)&nbsp;·&nbsp; @endif @endforeach @if(!empty($data['area']) && count($dims) > 1)&nbsp;·&nbsp; <strong>{{ __('email.quote_confirmation.area') }}:</strong> {{ $data['area'] }} m&sup2;@endif</td></tr>
@endif
@foreach($selections as $key => $selection)
<tr>
<td style="padding:9px 14px;color:#64748b;border-bottom:1px solid #f1f5f9;vertical-align:top;">{{ $selection['group_name'] ?? ucfirst(str_replace('_', ' ', $key)) }}</td>
<td style="padding:9px 14px;color:#0f172a;font-weight:600;text-align:{{ $end }};border-bottom:1px solid #f1f5f9;">{{ $selection['option_name'] ?? '—' }}@if(!empty($selection['sub_option_name']))<br><span style="color:#a53d00;font-size:12px;">&raquo; {{ $selection['sub_option_name'] }}</span>@endif</td>
</tr>
@endforeach
@if($quote->customerSeesPrices())
<tr><td style="padding:12px 14px;background:#f8fafc;font-weight:700;color:#0f172a;">{{ __('email.quote_confirmation.estimated_total') }}</td><td style="padding:12px 14px;background:#f8fafc;text-align:{{ $end }};font-size:17px;font-weight:800;color:{{ $brand }};">{{ \App\Support\EmailTemplates::money($quote->total) }}</td></tr>
@endif
</table>
@endif
