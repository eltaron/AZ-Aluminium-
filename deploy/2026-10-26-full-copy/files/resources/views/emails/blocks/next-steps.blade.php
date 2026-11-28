@php $brand = \App\Support\EmailBranding::brandColor(); $pad = app()->getLocale() === 'ar' ? 'padding:0 12px 14px 0;' : 'padding:0 0 14px 12px;'; @endphp
<p style="font-size:15px;font-weight:700;color:{{ $brand }};margin:8px 0 12px;">{{ __('email.quote_confirmation.what_next') }}</p>
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:0 0 16px;">
@foreach([1, 2, 3] as $step)
<tr>
<td width="36" valign="top"><div style="width:28px;height:28px;border-radius:50%;background:{{ $brand }};color:#fff;text-align:center;line-height:28px;font-size:13px;font-weight:700;">{{ $step }}</div></td>
<td style="{{ $pad }}font-size:13px;"><strong style="color:#0f172a;">{{ __("email.quote_confirmation.next{$step}_title") }}</strong><br><span style="color:#64748b;">{{ __("email.quote_confirmation.next{$step}_body") }}</span></td>
</tr>
@endforeach
</table>
