@props(['url'])
@php
$brand = \App\Support\EmailBranding::brandColor();
$logo = \App\Support\EmailBranding::logoUrl();
@endphp
<tr>
<td class="header" style="background-color: {{ $brand }}; padding: 30px 20px; text-align: center;">
    <a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
        <img src="{{ $logo }}" alt="AZ Aluminium" height="48" style="display: block; margin: 0 auto 10px; max-height: 60px; max-width: 180px;">
        <span style="color: #ffffff; font-size: 18px; font-weight: bold; letter-spacing: 0.5px; opacity: 0.9;">{{ $slot }}</span>
    </a>
</td>
</tr>
