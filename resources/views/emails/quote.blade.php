<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px;">
@php
$brand = \App\Support\EmailBranding::brandColor();
$name = $quote->customer?->contact_name ?: __('email.common.valued_customer');
@endphp
<div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 10px; overflow: hidden;">
    <div style="background: {{ $brand }}; padding: 24px 30px; text-align: center;">
        <img src="{{ \App\Support\EmailBranding::logoUrl() }}" alt="{{ \App\Support\EmailBranding::siteName() }}" height="44" style="display: inline-block;">
    </div>
    <div style="padding: 30px;">
        <h2 style="color: {{ $brand }};">{{ __('email.quote.subject', ['ref' => $quote->quote_number]) }}</h2>
        <p>{{ __('email.quote.greeting', ['name' => $name]) }}</p>
        <p>{{ __('email.quote.body') }}</p>
        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr style="background: #f8fafc;"><td style="padding: 10px; font-weight: bold;">{{ __('email.quote.quote_number') }}</td><td style="padding: 10px;">{{ $quote->quote_number }}</td></tr>
            <tr><td style="padding: 10px; font-weight: bold;">{{ __('email.quote.date') }}</td><td style="padding: 10px;">{{ $quote->created_at->format('d/m/Y') }}</td></tr>
            <tr style="background: #f8fafc;"><td style="padding: 10px; font-weight: bold;">{{ __('email.quote.valid_until') }}</td><td style="padding: 10px;">{{ $quote->valid_until?->format('d/m/Y') ?? __('email.common.na') }}</td></tr>
            <tr><td style="padding: 10px; font-weight: bold;">{{ __('email.quote.total') }}</td><td style="padding: 10px; font-size: 18px; font-weight: bold; color: {{ $brand }};">&euro; {{ number_format($quote->total ?? 0, 2) }}</td></tr>
        </table>
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('quote.view', ['token' => encrypt($quote->id)]) }}" style="display: inline-block; background: {{ $brand }}; color: #fff; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">{{ __('email.quote.view_respond') }}</a>
        </div>
        <p style="color: #666; font-size: 12px;">{{ __('email.common.contact_line', ['email' => \App\Support\EmailBranding::contactEmail()]) }}</p>
    </div>
</div>
</body>
</html>