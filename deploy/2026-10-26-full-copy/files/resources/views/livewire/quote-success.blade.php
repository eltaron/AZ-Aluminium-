<div class="quote-success-wrapper" style="max-width:640px;margin:60px auto 80px;padding:0 20px;">

    {{-- Success Check --}}
    <div style="text-align:center;margin-bottom:32px;">
        <div style="width:88px;height:88px;border-radius:50%;background:#dcfce7;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <h1 style="color:#0f172a;font-size:28px;font-weight:800;margin:0 0 8px;font-family:Poppins,sans-serif;">
            {{ __('frontend.quote_success.title') }}
        </h1>
        <p style="color:#64748b;font-size:15px;margin:0;line-height:1.6;">
            {{ __('frontend.quote_success.message') }}
        </p>
    </div>

    {{-- Quote Summary Card --}}
    @if ($quote)
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:24px;margin-bottom:28px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <div>
                <span style="color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:.5px;">{{ __('frontend.quote_success.quote_reference') }}</span><br>
                <strong style="color:#0f172a;font-size:18px;">{{ $quote->quote_number }}</strong>
            </div>
            <div style="text-align:right;">
                <span style="display:inline-block;background:#fef3c7;color:#92400e;font-size:12px;font-weight:600;padding:4px 10px;border-radius:20px;">
                    {{ __('frontend.quote_success.under_review') }}
                </span>
            </div>
        </div>

        @php
            $cd = $quote->configurator_data;
        @endphp

        @if (!empty($cd['width']) && !empty($cd['depth']))
        <div style="display:flex;gap:12px;margin-bottom:16px;">
            <div style="flex:1;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:12px;text-align:center;">
                <div style="color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.5px;">{{ __('frontend.quote_success.width') }}</div>
                <div style="color:#0f172a;font-size:16px;font-weight:700;">{{ $cd['width'] }}m</div>
            </div>
            <div style="flex:1;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:12px;text-align:center;">
                <div style="color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.5px;">{{ __('frontend.quote_success.depth') }}</div>
                <div style="color:#0f172a;font-size:16px;font-weight:700;">{{ $cd['depth'] }}m</div>
            </div>
            <div style="flex:1;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:12px;text-align:center;">
                <div style="color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.5px;">{{ __('frontend.quote_success.area') }}</div>
                <div style="color:#0f172a;font-size:16px;font-weight:700;">{{ $cd['area'] }} m²</div>
            </div>
        </div>
        @endif

        @if (!empty($cd['selections']))
        <div style="border-top:1px solid #e2e8f0;padding-top:14px;margin-top:4px;">
            @foreach ($cd['selections'] as $sel)
            @php
                $allSpecs = array_merge($sel['technical_specs'] ?? [], $sel['sub_technical_specs'] ?? []);
            @endphp
            <div style="padding:6px 0;font-size:13px;{{ !$loop->last ? 'border-bottom:1px solid #f1f5f9;' : '' }}">
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#64748b;">{{ $sel['group_name'] }}</span>
                    <span style="color:#0f172a;font-weight:600;">{{ $sel['option_name'] }}</span>
                </div>
                @if (!empty($sel['sub_option_name']))
                <div style="text-align:right;color:#a53d00;font-weight:600;font-size:12px;margin-top:2px;">
                    » {{ $sel['sub_option_name'] }}
                    @if (($sel['sub_option_price_adjustment'] ?? 0) > 0)
                    <span style="color:#94a3b8;font-weight:400;">(+€{{ number_format((float) $sel['sub_option_price_adjustment'], 2, ',', '.') }})</span>
                    @endif
                </div>
                @endif
                @if (!empty($allSpecs))
                <div style="display:flex;flex-wrap:wrap;gap:4px 14px;margin-top:4px;">
                    @foreach ($allSpecs as $spec)
                    <span style="font-size:11px;color:#64748b;"><b style="color:#334155;">{{ $spec['label'] }}</b>: {{ $spec['value'] }}</span>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <div style="border-top:2px solid #e2e8f0;margin-top:14px;padding-top:14px;display:flex;justify-content:space-between;align-items:center;">
            <span style="color:#0f172a;font-size:14px;font-weight:700;">{{ __('frontend.quote_success.estimated_total') }}</span>
            <span style="color:#1b405e;font-size:22px;font-weight:800;">&euro;{{ number_format($quote->total ?? 0, 2, ',', '.') }}</span>
        </div>
    </div>
    @endif

    {{-- What Happens Next --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:24px 24px 20px;margin-bottom:28px;">
        <h2 style="color:#0f172a;font-size:16px;font-weight:700;margin:0 0 18px;font-family:Poppins,sans-serif;">
            {{ __('frontend.quote_success.what_next') }}
        </h2>

        <div style="display:flex;gap:16px;margin-bottom:18px;">
            <div style="flex-shrink:0;width:36px;height:36px;border-radius:50%;background:#1b405e;color:#fff;text-align:center;line-height:36px;font-size:14px;font-weight:700;">1</div>
            <div>
                <strong style="color:#0f172a;font-size:14px;">{{ __('frontend.quote_success.step1_title') }}</strong>
                <p style="color:#64748b;font-size:13px;margin:4px 0 0;line-height:1.5;">
                    {{ __('frontend.quote_success.step1_desc') }}
                </p>
            </div>
        </div>

        <div style="display:flex;gap:16px;margin-bottom:18px;">
            <div style="flex-shrink:0;width:36px;height:36px;border-radius:50%;background:#1b405e;color:#fff;text-align:center;line-height:36px;font-size:14px;font-weight:700;">2</div>
            <div>
                <strong style="color:#0f172a;font-size:14px;">{{ __('frontend.quote_success.step2_title') }}</strong>
                <p style="color:#64748b;font-size:13px;margin:4px 0 0;line-height:1.5;">
                    {{ __('frontend.quote_success.step2_desc', ['days' => __('frontend.quote_success.step2_days')]) }}
                </p>
            </div>
        </div>

        <div style="display:flex;gap:16px;">
            <div style="flex-shrink:0;width:36px;height:36px;border-radius:50%;background:#1b405e;color:#fff;text-align:center;line-height:36px;font-size:14px;font-weight:700;">3</div>
            <div>
                <strong style="color:#0f172a;font-size:14px;">{{ __('frontend.quote_success.step3_title') }}</strong>
                <p style="color:#64748b;font-size:13px;margin:4px 0 0;line-height:1.5;">
                    {{ __('frontend.quote_success.step3_desc') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Email Notice --}}
    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:16px 20px;margin-bottom:32px;display:flex;gap:12px;align-items:flex-start;">
        <i class="fa-solid fa-envelope" style="color:#0284c7;font-size:18px;margin-top:2px;"></i>
        <div>
            <strong style="color:#0f172a;font-size:13px;">{{ __('frontend.quote_success.email_sent') }}</strong>
            <p style="color:#64748b;font-size:12px;margin:4px 0 0;">
                {{ __('frontend.quote_success.email_sent_desc', ['email' => $quote->customer->email ?? '']) }}
            </p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('customer.dashboard') }}"
           style="display:inline-flex;align-items:center;gap:8px;background:#1b405e;color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px;transition:background .2s;"
           onmouseover="this.style.background='#163a52'"
           onmouseout="this.style.background='#1b405e'">
            <i class="fa-solid fa-gauge-high"></i>
            {{ __('frontend.quote_success.go_dashboard') }}
        </a>
        <a href="{{ route('home') }}"
           style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#0f172a;border:1px solid #e2e8f0;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px;transition:border-color .2s;"
           onmouseover="this.style.borderColor='#cbd5e1'"
           onmouseout="this.style.borderColor='#e2e8f0'">
            <i class="fa-solid fa-house"></i>
            {{ __('frontend.quote_success.go_home') }}
        </a>
    </div>

    {{-- Contact Help --}}
    <p style="text-align:center;color:#94a3b8;font-size:12px;margin:28px 0 0;">
        {{ __('frontend.quote_success.contact_help') }}
        <a href="mailto:info@azaluminium.com" style="color:#1b405e;text-decoration:none;font-weight:600;">info@azaluminium.com</a>
        {{ __('frontend.quote_success.or_call') }} <a href="tel:+31205550100" style="color:#1b405e;text-decoration:none;font-weight:600;">+31 20 555 0100</a>
    </p>
</div>
