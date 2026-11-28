@props([
    'url',
    'color' => 'primary',
    'align' => 'center',
])
@php
$brand = \App\Support\EmailBranding::brandColor();
$bg = match ($color) {
    'success' => '#16a34a',
    'error' => '#dc2626',
    default => $brand,
};
$inline = $color === 'primary'
    ? "background-color: {$brand}; border-top: 8px solid {$brand}; border-bottom: 8px solid {$brand}; border-left: 18px solid {$brand}; border-right: 18px solid {$brand};"
    : '';
@endphp
<table class="action" align="{{ $align }}" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="{{ $align }}">
<table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="{{ $align }}">
<table border="0" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td>
<a href="{{ $url }}" class="button button-{{ $color }}" style="{{ $inline }}" target="_blank" rel="noopener">{!! $slot !!}</a>
</td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>
</table>
