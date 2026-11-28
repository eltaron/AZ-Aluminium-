@php $brand = \App\Support\EmailBranding::brandColor(); $side = app()->getLocale() === 'ar' ? 'right' : 'left'; @endphp
@if(filled($text))
<div style="border-{{ $side }}:4px solid {{ $brand }};background:#f8fafc;border-radius:6px;padding:12px 16px;margin:8px 0 20px;font-size:14px;color:#334155;">
@if(filled($title ?? null))<strong style="color:#0f172a;">{{ $title }}</strong><br>@endif
{!! nl2br(e($text)) !!}
</div>
@endif
