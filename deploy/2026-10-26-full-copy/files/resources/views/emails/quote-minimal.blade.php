<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
@php
$brand = \App\Support\EmailBranding::brandColor();
@endphp
<div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden;">
    <div style="background: {{ $brand }}; padding: 20px; text-align: center;">
        <img src="{{ \App\Support\EmailBranding::logoUrl() }}" alt="{{ \App\Support\EmailBranding::siteName() }}" height="40" style="display: inline-block;">
    </div>
    <div style="padding: 25px;">
        <p>{{ __('email.quote_minimal.greeting') }}</p>
        <p>{{ __('email.quote_minimal.body', ['ref' => $quoteNumber]) }}</p>
        <p style="color: #666; font-size: 12px; margin-top: 20px;">{{ __('email.quote_minimal.contact') }}</p>
    </div>
</div>
</body>
</html>