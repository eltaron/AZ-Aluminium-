<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
@php
$brand = \App\Support\EmailBranding::brandColor();
$logo = \App\Support\EmailBranding::embedLogo($message ?? null);
$siteName = \App\Support\EmailBranding::siteName();
$contactEmail = \App\Support\EmailBranding::contactEmail();
$contactPhone = \App\Support\EmailBranding::contactPhone();
$customerName = $customer?->getNameAttribute() ?: __('email.common.valued_customer');
@endphp
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4;padding:30px 0;">
<tr><td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.08);">

    {{-- Header --}}
    <tr>
        <td style="background-color:{{ $brand }};padding:35px 30px;text-align:center;">
            <img src="{{ $logo }}" alt="{{ $siteName }}" height="45" style="margin-bottom:12px;">
            <h1 style="color:#fff;margin:0;font-size:22px;font-weight:700;">{{ __('email.quote_confirmation.heading') }}</h1>
            <p style="color:rgba(255,255,255,.7);margin:6px 0 0;font-size:13px;">{{ __('email.quote_confirmation.sub_title') }}</p>
        </td>
    </tr>

    {{-- Success Icon --}}
    <tr>
        <td style="padding:30px 30px 10px;text-align:center;">
            <div style="width:70px;height:70px;border-radius:50%;background:#dcfce7;margin:0 auto;display:inline-block;line-height:70px;">
                <span style="color:#16a34a;font-size:36px;vertical-align:middle;">&#10003;</span>
            </div>
        </td>
    </tr>

    {{-- Greeting --}}
    <tr>
        <td style="padding:10px 30px 20px;text-align:center;">
            <h2 style="color:{{ $brand }};margin:0 0 8px;font-size:18px;">
                {{ __('email.quote_confirmation.greeting', ['name' => $customerName]) }}
            </h2>
            <p style="color:#64748b;margin:0;font-size:14px;line-height:1.6;">
                {{ __('email.quote_confirmation.body') }}
            </p>
        </td>
    </tr>

    {{-- Quote Summary Card --}}
    <tr>
        <td style="padding:0 30px 24px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
                <tr>
                    <td style="background:#f8fafc;padding:12px 20px;border-bottom:1px solid #e2e8f0;">
                        <span style="color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:.5px;">{{ __('email.quote_confirmation.reference') }}</span><br>
                        <strong style="color:#0f172a;font-size:16px;">{{ $quote->quote_number }}</strong>
                    </td>
                    <td style="background:#f8fafc;padding:12px 20px;border-bottom:1px solid #e2e8f0;border-left:1px solid #e2e8f0;">
                        <span style="color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:.5px;">{{ __('email.quote_confirmation.date') }}</span><br>
                        <strong style="color:#0f172a;font-size:14px;">{{ $quote->created_at->format('d M Y') }}</strong>
                    </td>
                    <td style="background:#f8fafc;padding:12px 20px;border-bottom:1px solid #e2e8f0;border-left:1px solid #e2e8f0;">
                        <span style="color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:.5px;">{{ __('email.quote_confirmation.status') }}</span><br>
                        <strong style="color:#d97706;font-size:14px;">{{ __('email.quote_confirmation.under_review') }}</strong>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- Configuration Details --}}
    @if ($width && $depth)
    <tr>
        <td style="padding:0 30px 24px;">
            <h3 style="color:{{ $brand }};font-size:14px;margin:0 0 12px;font-weight:700;">{{ __('email.quote_confirmation.configuration') }}</h3>
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
                <tr>
                    <td style="background:#f8fafc;padding:10px 16px;font-size:13px;color:#475569;width:33%;">
                        <strong>{{ __('email.quote_confirmation.width') }}:</strong> {{ $width }}m
                    </td>
                    <td style="background:#f8fafc;padding:10px 16px;font-size:13px;color:#475569;width:33%;border-left:1px solid #e2e8f0;">
                        <strong>{{ __('email.quote_confirmation.depth') }}:</strong> {{ $depth }}m
                    </td>
                    <td style="background:#f8fafc;padding:10px 16px;font-size:13px;color:#475569;width:33%;border-left:1px solid #e2e8f0;">
                        <strong>{{ __('email.quote_confirmation.area') }}:</strong> {{ $area }} m&sup2;
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    @endif

    {{-- Selections --}}
    @if (count($selections) > 0)
    <tr>
        <td style="padding:0 30px 24px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
                @foreach ($selections as $key => $selection)
                @php
                    $allSpecs = array_merge($selection['technical_specs'] ?? [], $selection['sub_technical_specs'] ?? []);
                @endphp
                <tr>
                    <td style="padding:10px 16px;font-size:13px;color:#64748b;{{ !$loop->last ? 'border-bottom:1px solid #f1f5f9;' : '' }}">
                        {{ $selection['group_name'] ?? str_replace('_', ' ', ucfirst($key)) }}
                    </td>
                    <td style="padding:10px 16px;font-size:13px;color:#0f172a;font-weight:600;text-align:right;{{ !$loop->last ? 'border-bottom:1px solid #f1f5f9;' : '' }}">
                        {{ $selection['option_name'] ?? '—' }}
                        @if (!empty($selection['sub_option_name']))
                        <div style="color:#a53d00;font-weight:600;font-size:12px;margin-top:2px;">
                            &raquo; {{ $selection['sub_option_name'] }}
                            @if (!empty($selection['sub_option_price_adjustment']))
                            <span style="color:#94a3b8;font-weight:400;">(+&euro;{{ number_format((float) $selection['sub_option_price_adjustment'], 2, ',', '.') }})</span>
                            @endif
                        </div>
                        @endif
                        @if (!empty($allSpecs))
                        <div style="display:flex;flex-wrap:wrap;gap:4px 14px;margin-top:4px;font-weight:400;">
                            @foreach ($allSpecs as $spec)
                            <span style="font-size:11px;color:#64748b;"><b style="color:#334155;">{{ $spec['label'] }}</b>: {{ $spec['value'] }}</span>
                            @endforeach
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="padding:12px 16px;background:#f8fafc;border-top:2px solid #e2e8f0;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="font-size:14px;color:#0f172a;font-weight:700;">{{ __('email.quote_confirmation.estimated_total') }}</td>
                                <td style="font-size:18px;color:{{ $brand }};font-weight:800;text-align:right;">
                                    &euro;{{ number_format($quote->total ?? 0, 2, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    @endif

    {{-- What Happens Next --}}
    <tr>
        <td style="padding:0 30px 30px;">
            <h3 style="color:{{ $brand }};font-size:14px;margin:0 0 16px;font-weight:700;">{{ __('email.quote_confirmation.what_next') }}</h3>
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="40" valign="top">
                        <div style="width:32px;height:32px;border-radius:50%;background:{{ $brand }};color:#fff;text-align:center;line-height:32px;font-size:14px;font-weight:700;">1</div>
                    </td>
                    <td style="padding:0 0 16px 12px;">
                        <strong style="color:#0f172a;font-size:13px;">{{ __('email.quote_confirmation.next1_title') }}</strong><br>
                        <span style="color:#64748b;font-size:12px;">{{ __('email.quote_confirmation.next1_body') }}</span>
                    </td>
                </tr>
                <tr>
                    <td width="40" valign="top">
                        <div style="width:32px;height:32px;border-radius:50%;background:{{ $brand }};color:#fff;text-align:center;line-height:32px;font-size:14px;font-weight:700;">2</div>
                    </td>
                    <td style="padding:0 0 16px 12px;">
                        <strong style="color:#0f172a;font-size:13px;">{{ __('email.quote_confirmation.next2_title') }}</strong><br>
                        <span style="color:#64748b;font-size:12px;">{{ __('email.quote_confirmation.next2_body') }}</span>
                    </td>
                </tr>
                <tr>
                    <td width="40" valign="top">
                        <div style="width:32px;height:32px;border-radius:50%;background:{{ $brand }};color:#fff;text-align:center;line-height:32px;font-size:14px;font-weight:700;">3</div>
                    </td>
                    <td style="padding:0 0 0 12px;">
                        <strong style="color:#0f172a;font-size:13px;">{{ __('email.quote_confirmation.next3_title') }}</strong><br>
                        <span style="color:#64748b;font-size:12px;">{{ __('email.quote_confirmation.next3_body') }}</span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- Contact Info --}}
    <tr>
        <td style="padding:0 30px 30px;text-align:center;">
            <p style="color:#94a3b8;font-size:12px;margin:0;line-height:1.6;">
                {{ __('email.common.contact_block', ['email' => $contactEmail, 'phone' => $contactPhone]) }}
            </p>
        </td>
    </tr>

    {{-- Footer --}}
    <tr>
        <td style="background:#f8fafc;padding:20px 30px;border-top:1px solid #e2e8f0;text-align:center;">
            <p style="color:#94a3b8;font-size:11px;margin:0;">
                &copy; {{ date('Y') }} {{ $siteName }}. {{ __('email.common.rights') }}
            </p>
        </td>
    </tr>

</table>
</td></tr>
</table>
</body>
</html>