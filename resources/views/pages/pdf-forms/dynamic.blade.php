<!doctype html>
<html lang="{{ $lang ?? 'nl' }}" dir="{{ ($lang ?? 'nl') === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $pdfType['name'] ?? __('frontend.pdf_forms.page_title') }}</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer" />
        <style>
            :root {
                --primary: #12314f;
                --primary-2: #1a3b5d;
                --primary-soft: #eaf1f8;
                --accent: #d18e4a;
                --accent-2: #b97a35;
                --accent-soft: #fdf3e7;
                --ink: #1f2a37;
                --muted: #67778a;
                --line: #e3e8ee;
                --line-strong: #cfd8e1;
                --bg: #eef1f5;
                --field-bg: #fbfcfe;
                --white: #ffffff;
                --radius: 12px;
                --shadow-sm: 0 1px 2px rgba(18, 49, 79, 0.06), 0 1px 3px rgba(18, 49, 79, 0.05);
                --shadow-lg: 0 12px 30px rgba(18, 49, 79, 0.12), 0 3px 8px rgba(18, 49, 79, 0.06);
                --font-body: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
            }

            * { box-sizing: border-box; }

            body {
                font-family: var(--font-body);
                color: var(--ink);
                margin: 0;
                padding: 28px 16px;
                background: linear-gradient(160deg, #e8edf3 0%, #f5f6f9 60%, #eef1f5 100%);
                min-height: 100vh;
            }

            .container {
                background: var(--white);
                max-width: 1000px;
                margin: 0 auto;
                border-radius: 16px;
                box-shadow: var(--shadow-lg);
                overflow: hidden;
            }

            /* ─── Brand top bar ─── */
            .doc-topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
                padding: 18px 34px;
                background: linear-gradient(120deg, var(--primary) 0%, var(--primary-2) 60%, #24507e 100%);
                color: #fff;
            }
            .doc-topbar .brand { display: flex; align-items: center; gap: 14px; }
            .doc-topbar .brand img { height: 44px; width: auto; display: block; }
            .doc-topbar .brand .brand-name { font-weight: 800; letter-spacing: 2px; font-size: 17px; text-transform: uppercase; }
            .doc-topbar .brand .brand-sub { font-size: 11px; opacity: .75; letter-spacing: .5px; }
            .doc-topbar .doc-badge {
                display: inline-flex; align-items: center; gap: 8px;
                background: rgba(255,255,255,.12);
                border: 1px solid rgba(255,255,255,.25);
                padding: 7px 14px; border-radius: 50px;
                font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;
            }
            .doc-topbar .doc-badge::before {
                content: ""; width: 8px; height: 8px; border-radius: 50%;
                background: var(--accent); box-shadow: 0 0 0 3px rgba(209,142,74,.35);
            }

            /* ─── Title block ─── */
            .doc-title {
                padding: 28px 34px 6px;
                text-align: center;
            }
            .doc-title h1 {
                margin: 0 0 6px; font-size: 27px; font-weight: 800;
                color: var(--primary); letter-spacing: .3px;
            }
            .doc-title h2 { margin: 0; font-size: 15px; font-weight: 500; color: var(--muted); line-height: 1.6; }
            .doc-title .title-rule {
                width: 70px; height: 4px; border-radius: 4px; margin: 16px auto 0;
                background: linear-gradient(90deg, var(--accent), var(--accent-2));
            }

            .toolbar {
                display: flex;
                gap: 14px;
                margin: 20px 34px 8px;
                padding: 14px 16px;
                background: var(--primary-soft);
                border: 1px solid #d5e2ef;
                border-radius: var(--radius);
                align-items: center;
                flex-wrap: wrap;
            }
            .toolbar > div { display: flex; align-items: center; gap: 8px; }
            .toolbar label { font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: var(--primary); margin: 0; }
            .toolbar select {
                padding: 9px 12px; border: 1px solid var(--line-strong); border-radius: 8px;
                font-size: 13px; background: var(--white); color: var(--ink);
                min-width: 170px; box-shadow: var(--shadow-sm);
            }
            .toolbar select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(209,142,74,.2); }

            .back-link {
                display: inline-flex; align-items: center; gap: 6px;
                margin: 18px 34px 0;
                color: var(--primary); font-size: 13px; font-weight: 600; text-decoration: none;
            }
            .back-link:hover { color: var(--accent); }

            .alert { padding: 12px 16px; border-radius: 10px; margin: 16px 34px 0; font-size: 14px; }
            .alert-success { background-color: #e7f6ec; color: #155724; border: 1px solid #bfe6cb; }
            .alert-error { background-color: #fdeeef; color: #7f1d1d; border: 1px solid #f5c6cb; }

            .view-banner {
                background: #e8f4fd; border: 1px solid #b3d9f2;
                padding: 12px 16px; border-radius: 10px; margin: 16px 34px 0;
                font-size: 14px; color: #0c5a94;
            }
            .view-banner a { margin-left: 12px; color: #0c5a94; text-decoration: underline; }

            /* ─── Dynamic fields ─── */
            .d-fields { padding: 10px 34px 20px; }

            .d-field {
                margin-bottom: 14px;
                padding: 16px 18px;
                background: var(--white);
                border: 1px solid var(--line);
                border-radius: var(--radius);
                box-shadow: var(--shadow-sm);
                transition: border-color .2s, box-shadow .2s;
            }
            .d-field:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(209,142,74,.12), var(--shadow-sm); }
            .d-field.d-hidden { display: none !important; }

            .d-section {
                margin-bottom: 18px;
                padding: 0;
                background: transparent;
                border: none;
                box-shadow: none;
            }
            .d-section-title {
                display: flex; align-items: center; gap: 12px;
                margin: 6px 0 16px;
                padding: 12px 16px;
                background: linear-gradient(90deg, var(--primary-soft), rgba(234,241,248,.35));
                border-left: 5px solid var(--accent);
                border-radius: 8px;
                color: var(--primary);
                font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px;
            }
            .d-section-body { padding-left: 2px; }
            .d-heading {
                color: var(--primary); margin: 6px 0 12px; padding-left: 12px;
                border-left: 4px solid var(--accent);
                font-size: 15px; font-weight: 700;
            }

            .d-label {
                display: flex;
                align-items: center;
                gap: 6px;
                font-weight: 700;
                margin-bottom: 8px;
                font-size: 12.5px;
                text-transform: uppercase;
                letter-spacing: .4px;
                color: var(--primary);
            }
            .d-label .req { color: var(--accent); }

            input[type="text"],
            input[type="number"],
            input[type="date"],
            select,
            textarea {
                padding: 10px 12px;
                border: 1px solid var(--line-strong);
                border-radius: 8px;
                font-size: 14.5px;
                width: 100%;
                max-width: 420px;
                background: var(--field-bg);
                color: var(--ink);
                transition: border-color .2s, box-shadow .2s, background .2s;
            }
            input:focus, select:focus, textarea:focus {
                outline: none;
                border-color: var(--accent);
                background: var(--white);
                box-shadow: 0 0 0 3px rgba(209,142,74,.18);
            }
            input[readonly], textarea[readonly] { background: #f3f5f7; color: #4a5768; }

            .d-input-wrap { display: flex; gap: 10px; align-items: center; }
            .d-input-wrap input { flex: 1; }
            .d-unit {
                font-size: 13px; color: var(--primary); font-weight: 700;
                background: var(--primary-soft); border: 1px solid #d5e2ef;
                padding: 8px 12px; border-radius: 8px; white-space: nowrap;
            }

            .d-options { display: flex; flex-wrap: wrap; gap: 8px 14px; }
            .d-option {
                display: inline-flex; align-items: center; gap: 8px;
                padding: 9px 14px;
                border: 1px solid var(--line-strong);
                border-radius: 9px;
                background: var(--white);
                font-size: 14px; font-weight: 500; color: var(--ink);
                cursor: pointer;
                transition: border-color .2s, background .2s, box-shadow .2s;
            }
            .d-option:hover { border-color: var(--accent); }
            .d-option:has(input:checked) {
                border-color: var(--accent);
                background: var(--accent-soft);
                box-shadow: 0 0 0 3px rgba(209,142,74,.12);
                color: var(--primary);
            }
            .d-option input { margin: 0; accent-color: var(--accent); width: 16px; height: 16px; }

            .d-sub-options {
                padding-left: 24px;
                margin-top: 14px;
                border-left: 2px solid var(--line-strong);
            }

            .d-helper { display: block; color: var(--muted); font-size: 12px; margin-top: 8px; }
            .d-sub { color: var(--muted); font-size: 11px; margin-left: 3px; }
            .d-arrow { color: var(--accent); font-weight: 800; }

            .swatch {
                display: inline-block;
                width: 18px; height: 18px; border-radius: 50%;
                border: 1px solid #bbb; vertical-align: middle;
            }
            .swatch-anthracite { background-color: #37393c; }
            .swatch-creme { background-color: #f1ede1; }
            .swatch-black { background-color: #000; }
            .swatch-blue { background-color: #0099ff; border: none; }
            .swatch-orange { background-color: #ff9900; border: none; }
            .swatch-gray { background-color: #c9c9c9; }

            .d-photos { display: flex; flex-wrap: wrap; gap: 10px; margin: 8px 0 4px; }
            .d-photo-item { position: relative; }
            .d-photo-item img {
                width: 88px; height: 88px; object-fit: cover;
                border-radius: 10px; border: 1px solid var(--line);
                box-shadow: var(--shadow-sm);
            }
            .d-photo-remove {
                position: absolute; top: -8px; right: -8px;
                background: var(--accent); color: #fff; border: 2px solid #fff;
                border-radius: 50%; width: 22px; height: 22px;
                cursor: pointer; line-height: 18px; font-size: 14px;
                box-shadow: 0 2px 6px rgba(0,0,0,.2);
            }
            .d-photo-remove:hover { background: var(--accent-2); }
            .d-no-photos { color: var(--muted); font-size: 13px; }
            .d-photo-hint { display: block; font-size: 12px; color: var(--muted); margin-top: 4px; }
            .d-photo-hint input[type="file"] { margin-top: 6px; font-size: 13px; }

            .d-actions {
                display: flex;
                gap: 12px;
                align-items: center;
                justify-content: center;
                margin: 10px 34px 0;
                padding: 20px;
                background: var(--primary-soft);
                border-radius: var(--radius);
                flex-wrap: wrap;
            }

            .submit-btn, .save-btn {
                border: none;
                padding: 12px 30px;
                font-size: 14px;
                font-weight: 800;
                letter-spacing: .6px;
                text-transform: uppercase;
                cursor: pointer;
                border-radius: 50px;
                transition: transform .15s, box-shadow .2s, background .2s;
            }
            .submit-btn {
                background: linear-gradient(120deg, var(--primary), var(--primary-2));
                color: #fff;
                box-shadow: 0 6px 16px rgba(18,49,79,.3);
            }
            .submit-btn:hover { background: linear-gradient(120deg, var(--primary-2), #24507e); transform: translateY(-1px); }
            .save-btn {
                background: linear-gradient(120deg, var(--accent), var(--accent-2));
                color: #fff;
                box-shadow: 0 6px 16px rgba(209,142,74,.3);
            }
            .save-btn:hover { filter: brightness(1.05); transform: translateY(-1px); }

            #save-status { font-size: 12px; color: var(--muted); min-height: 16px; font-weight: 600; }

            footer {
                margin-top: 26px;
                background: linear-gradient(120deg, #0e2942, var(--primary-2));
                color: rgba(255,255,255,.85);
                padding: 24px 34px 18px;
                border-top: 4px solid var(--accent);
            }
            footer p { margin: 6px 0; font-size: 12px; letter-spacing: .3px; }
            footer .doc-footer-brand { font-weight: 800; letter-spacing: 2px; color: #fff; font-size: 14px; margin-bottom: 10px; }
            footer .doc-footer-brand span { color: var(--accent); }
            footer .address { color: var(--accent); font-weight: 600; }

            [dir="rtl"] body { text-align: right; }
            [dir="rtl"] .doc-topbar .brand { flex-direction: row-reverse; }
            [dir="rtl"] .d-section-title { border-left: none; border-right: 5px solid var(--accent); background: linear-gradient(270deg, var(--primary-soft), rgba(234,241,248,.35)); }
            [dir="rtl"] .d-heading { padding-left: 0; padding-right: 12px; border-left: none; border-right: 4px solid var(--accent); }
            [dir="rtl"] .d-sub-options { padding-left: 0; padding-right: 24px; border-left: none; border-right: 2px solid var(--line-strong); }
            [dir="rtl"] .view-banner a { margin-left: 0; margin-right: 12px; }

            @media (max-width: 640px) {
                body { padding: 12px 8px; }
                .doc-topbar { padding: 14px 18px; }
                .doc-title { padding: 20px 18px 4px; }
                .doc-title h1 { font-size: 21px; }
                .toolbar, .d-actions { margin-left: 14px; margin-right: 14px; }
                .back-link { margin-left: 14px; }
                .alert, .view-banner { margin-left: 14px; margin-right: 14px; }
                .d-fields { padding: 8px 14px 14px; }
                .d-field { padding: 12px 14px; }
                footer { padding: 18px 18px 14px; }
            }

            @media print {
                body { background: none; padding: 0; }
                .container { box-shadow: none; border-radius: 0; max-width: 100%; }
                .back-link, .toolbar, .view-banner, .alert, .d-actions, .d-photo-hint { display: none !important; }
                .d-field { break-inside: avoid; box-shadow: none; border-color: #ddd; }
                .d-field:focus-within { box-shadow: none; }
                input[type="text"], input[type="number"], input[type="date"], select, textarea {
                    border: none; border-bottom: 1px solid #999; background: none; box-shadow: none;
                }
                footer { background: none; color: #333; border-top-color: #999; }
                footer .doc-footer-brand { color: #333; }
                footer .doc-footer-brand span { color: var(--accent); }
            }

            /* choice pictures / icons (set per choice in the admin form builder) */
            .d-opt-img { width: 44px; height: 44px; object-fit: cover; border-radius: 7px; border: 1px solid var(--line); background: #fff; flex-shrink: 0; }
            .d-opt-icon { font-size: 20px; color: var(--primary); width: 26px; text-align: center; flex-shrink: 0; }
            .d-select-wrap { display: flex; align-items: center; gap: 10px; }
            .d-select-wrap select { flex: 1; }
            .d-select-media { display: none; align-items: center; justify-content: center; width: 46px; height: 46px; flex-shrink: 0; }
            .d-select-media.has-media { display: inline-flex; }
            .d-select-media img { width: 46px; height: 46px; object-fit: cover; border-radius: 8px; border: 1px solid var(--line); }
            .d-select-media i, .d-select-media span { font-size: 24px; color: var(--primary); }

            /* customer picker with search */
            .cust-picker { position: relative; min-width: 260px; flex: 1; max-width: 420px; }
            .cust-picker input[type="text"] { width: 100%; padding-inline-end: 30px; }
            .cust-picker .cust-clear { position: absolute; top: 50%; transform: translateY(-50%); inset-inline-end: 8px; border: 0; background: none; color: var(--muted); cursor: pointer; font-size: 18px; line-height: 1; }
            .cust-list { position: absolute; z-index: 30; top: calc(100% + 4px); left: 0; right: 0; max-height: 280px; overflow-y: auto; margin: 0; padding: 4px; list-style: none; background: #fff; border: 1px solid var(--line-strong); border-radius: 9px; box-shadow: 0 10px 25px rgba(18,49,79,.15); }
            .cust-list li { padding: 8px 10px; border-radius: 6px; cursor: pointer; font-size: 14px; color: var(--ink); }
            .cust-list li small { display: block; color: var(--muted); font-size: 12px; }
            .cust-list li.active, .cust-list li:hover { background: var(--accent-soft); }
            .cust-list li.selected { font-weight: 700; color: var(--primary); }
            .cust-list li.cust-empty { cursor: default; color: var(--muted); background: none; }
        </style>
    </head>
    <body>
        <div class="container">
            @php
                $readOnly = $readOnly ?? false;
                $existingSubmission = $existingSubmission ?? null;
                $data = $existingSubmission?->form_data ?? [];
                $submission = $existingSubmission;
            @endphp

            <div class="doc-topbar">
                <div class="brand">
                    <img src="{{ asset('front/images/logo-white.png') }}" alt="AZ Aluminium" onerror="this.style.display='none'">
                    <div>
                        <div class="brand-name">AZ Aluminium</div>
                        <div class="brand-sub">{{ __('frontend.pdf_forms.common.brand_tagline') }}</div>
                    </div>
                </div>
                <span class="doc-badge">{{ __('frontend.pdf_forms.common.official_form') }}</span>
            </div>

            <div class="doc-title">
                <h1>{{ $pdfType['name'] ?? $type }}</h1>
                <h2>{{ $pdfType['description'] ?? '' }}</h2>
                @if($existingSubmission && !$readOnly)
                    <div style="font-size:12px; color:var(--muted); margin-top:8px;">
                        {{ __('frontend.pdf_forms.common.draft_saved_at') }}: {{ $existingSubmission->updated_at->format('d-m-Y H:i') }}
                    </div>
                @endif
                <div class="title-rule"></div>
            </div>

            <a href="/" class="back-link">&larr; {{ __('frontend.pdf_forms.common.back') }}</a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @php $quoteProduct = isset($product) && $product ? $product->name : ($existingSubmission->form_data['product'] ?? null); @endphp
            @if($quoteProduct)
                <div class="alert alert-success">{{ __('frontend.pdf_forms.common.quote_for_product') }} <strong>{{ $quoteProduct }}</strong></div>
            @endif

            <div class="toolbar">
                <div style="display:flex; align-items:center; gap:6px;">
                    <label>{{ __('frontend.pdf_forms.common.language') }}</label>
                    <select id="lang-select" onchange="window.location.href='{{ url()->current() }}?lang='+this.value+'&customer_id='+document.getElementById('customer-select').value">
                        <option value="en" {{ ($lang ?? 'nl') === 'en' ? 'selected' : '' }}>English</option>
                        <option value="ar" {{ ($lang ?? '') === 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="nl" {{ ($lang ?? '') === 'nl' ? 'selected' : '' }}>Nederlands</option>
                        <option value="de" {{ ($lang ?? '') === 'de' ? 'selected' : '' }}>Deutsch</option>
                        <option value="fr" {{ ($lang ?? '') === 'fr' ? 'selected' : '' }}>Français</option>
                        <option value="tr" {{ ($lang ?? '') === 'tr' ? 'selected' : '' }}>Türkçe</option>
                    </select>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <label>{{ __('frontend.pdf_forms.common.customer') }}</label>
                    @php
                        $customerLabel = fn ($c) => trim(($c->company_name ?: $c->contact_name) . ($c->company_name && $c->contact_name ? ' - ' . $c->contact_name : ''));
                    @endphp
                    <div class="cust-picker" id="cust-picker">
                        <input type="hidden" id="customer-select" value="{{ $selectedCustomer->id ?? '' }}">
                        <input type="text" id="customer-search" autocomplete="off"
                               placeholder="{{ __('frontend.pdf_forms.common.search_customer') }}"
                               value="{{ $selectedCustomer ? $customerLabel($selectedCustomer) : '' }}"
                               @if($readOnly) disabled @endif>
                        @if(!$readOnly)<button type="button" class="cust-clear" id="customer-clear" title="{{ __('frontend.pdf_forms.common.select_customer') }}" @if(!$selectedCustomer) hidden @endif>&times;</button>@endif
                        <ul class="cust-list" id="customer-list" hidden>
                            @foreach($customers as $customer)
                                <li data-id="{{ $customer->id }}" data-label="{{ $customerLabel($customer) }}"
                                    data-search="{{ mb_strtolower($customerLabel($customer) . ' ' . $customer->email . ' ' . $customer->phone . ' ' . $customer->city) }}"
                                    class="{{ ($selectedCustomer->id ?? null) === $customer->id ? 'selected' : '' }}">
                                    {{ $customerLabel($customer) }}
                                    @if($customer->email || $customer->phone)<small>{{ collect([$customer->email, $customer->phone])->filter()->implode(' · ') }}</small>@endif
                                </li>
                            @endforeach
                            <li class="cust-empty" hidden>{{ __('frontend.pdf_forms.common.no_results') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            @if($readOnly)
                <div class="view-banner">
                    <strong>{{ __('frontend.pdf_forms.common.view_mode') }}</strong> &#8212; {{ __('frontend.pdf_forms.common.view_mode_desc') }}
                    <a href="{{ url()->previous() }}">{{ __('frontend.pdf_forms.common.back_to_admin') }}</a>
                </div>
            @endif

            <form id="dynamic-form"
                  method="POST"
                  action="{{ route('pdf-form.submit', $type) }}"
                  data-autosave-url="{{ route('pdf-form.draft', $type) }}"
                  data-readonly="{{ $readOnly ? '1' : '0' }}">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id ?? '' }}">
                <input type="hidden" name="lang" value="{{ $lang ?? 'nl' }}">
                <input type="hidden" name="draft_id" value="{{ $existingSubmission->id ?? '' }}">
                @if($quoteProduct)
                    <input type="hidden" name="form_data[product]" value="{{ $quoteProduct }}">
                @endif

                <div class="d-fields">
                @foreach($fields as $field)
                    @include('pdf-forms.partials.field', ['field' => $field])
                @endforeach
                </div>

                @if(!$readOnly)
                    <div class="d-actions">
                        <span id="save-status"></span>
                        <button type="button" class="save-btn" id="save-draft-btn">{{ __('frontend.pdf_forms.common.save_draft') }}</button>
                        <button type="submit" class="submit-btn">{{ __('frontend.pdf_forms.common.submit') }}</button>
                    </div>
                @endif
            </form>

            <footer>
                <div class="doc-footer-brand">AZ <span>ALUMINIUM</span></div>
                <p>WEB: AZALUMINIUM.COM &nbsp;||&nbsp; MAIL: INFO@AZALUMINIUM.COM &nbsp;||&nbsp; WHATSAPP: +31642035804</p>
                <p>BTW: NL005077604B83 &nbsp;||&nbsp; KVK: 94342814 &nbsp;||&nbsp; IBAN: NL52 INGB 58 3142 0107</p>
                <p class="address">{{ __('frontend.static.pages_pdf_forms_dynamic.lupinestraat_3_9_6841gb_arnhem_nederla') }}</p>
            </footer>
        </div>

        <script>
        (function () {
            'use strict';
            var form = document.getElementById('dynamic-form');
            if (!form) return;

            var isReadOnly = form.getAttribute('data-readonly') === '1';
            var saveUrl = form.getAttribute('data-autosave-url');
            var csrf = form.querySelector('input[name="_token"]');
            var saveStatus = document.getElementById('save-status');
            var savedKey = 'pdf_form_draft_' + '{{ $type }}';

            function getValue(input) {
                var t = input.type;
                if (t === 'radio' || t === 'checkbox') return input.checked ? input.value : null;
                if (t === 'select-one' || t === 'select-multiple') return input.value;
                return input.value;
            }

            function isRevealed(group) {
                var key = group.getAttribute('data-depends-key');
                var expected = group.getAttribute('data-depends-value');
                var selector = 'input[name="form_data[' + key + ']"], input[name="form_data[' + key + '][]"], select[name="form_data[' + key + ']"]';
                var targets = form.querySelectorAll(selector);
                if (!targets.length) return expected === '*';

                var anyMatch = false;
                var hasValue = false;

                targets.forEach(function (t) {
                    var val = getValue(t);
                    if (t.type === 'radio' || t.type === 'checkbox') {
                        if (val !== null) anyMatch = true;
                    } else if (val !== null && String(val).trim() !== '') {
                        hasValue = true;
                    }
                });

                // a field hidden by its own condition does not reveal others
                var owner = targets[0].closest('.d-field');
                if (owner && owner.classList.contains('d-hidden')) return false;
                if (expected === '*') return hasValue || anyMatch;
                var match = false;
                targets.forEach(function (t) {
                    if (t.type === 'radio' || t.type === 'checkbox') {
                        if (t.checked && t.value === expected) match = true;
                    } else if (t.value === expected) {
                        match = true;
                    }
                });
                return match;
            }

            function updateVisibility() {
                var groups = form.querySelectorAll('.d-field[data-depends-key]');
                // repeat so chains of conditions (A reveals B reveals C) settle
                for (var pass = 0; pass < 3; pass++) {
                    groups.forEach(function (g) {
                        g.classList.toggle('d-hidden', !isRevealed(g));
                    });
                }
                // a hidden field must not block sending the form
                form.querySelectorAll('[required], [data-required]').forEach(function (el) {
                    var hidden = !!el.closest('.d-field.d-hidden');
                    if (hidden && el.hasAttribute('required')) { el.removeAttribute('required'); el.setAttribute('data-required', '1'); }
                    if (!hidden && el.hasAttribute('data-required')) { el.setAttribute('required', ''); el.removeAttribute('data-required'); }
                });
            }

            function updateSelectMedia(select) {
                var box = select.parentNode.querySelector('.d-select-media');
                if (!box) return;
                var opt = select.options[select.selectedIndex];
                var image = opt && opt.getAttribute('data-image');
                var icon = opt && opt.getAttribute('data-icon');
                box.innerHTML = '';
                if (image) {
                    var img = document.createElement('img'); img.src = image; img.alt = ''; box.appendChild(img);
                } else if (icon) {
                    var isFa = icon.indexOf('fa-') !== -1;
                    var el = document.createElement(isFa ? 'i' : 'span');
                    if (isFa) el.className = icon; else el.textContent = icon;
                    box.appendChild(el);
                }
                box.classList.toggle('has-media', !!(image || icon));
            }
            form.querySelectorAll('select[data-media-select]').forEach(function (sel) {
                updateSelectMedia(sel);
                sel.addEventListener('change', function () { updateSelectMedia(sel); });
            });

            var autosaveTimer = null;
            var busy = false;

            function scheduleSave() {
                if (isReadOnly) return;
                if (saveStatus) saveStatus.textContent = '{{ __('frontend.pdf_forms.common.saving') }}';
                clearTimeout(autosaveTimer);
                autosaveTimer = setTimeout(saveNow, 800);
            }

            function saveNow() {
                if (busy) return;
                busy = true;

                var fd = new FormData();
                form.querySelectorAll('input, select, textarea').forEach(function (el) {
                    if (el.type === 'file') return;
                    if (!el.name) return;
                    if (el.type === 'checkbox' || el.type === 'radio') {
                        if (el.checked) fd.append(el.name, el.value);
                    } else {
                        fd.append(el.name, el.value);
                    }
                });

                form.querySelectorAll('input[type="file"]').forEach(function (el) {
                    Array.prototype.forEach.call(el.files, function (file) {
                        fd.append(el.name, file);
                    });
                });

                fetch(saveUrl, {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-CSRF-TOKEN': csrf.value },
                    credentials: 'same-origin'
                })
                .then(function (res) { return res.json(); })
                .then(function (json) {
                    busy = false;
                    if (json.ok) {
                        var draftEl = form.querySelector('input[name="draft_id"]');
                        if (draftEl && json.id) draftEl.value = json.id;
                        if (saveStatus) saveStatus.textContent = (json.message || '{{ __('frontend.pdf_forms.common.saved') }}');
                        try { localStorage.setItem(savedKey, String(Date.now())); } catch (e) {}
                        setTimeout(function () { if (saveStatus) saveStatus.textContent = ''; }, 3000);
                    } else if (saveStatus) {
                        saveStatus.textContent = (json.message || '{{ __('frontend.pdf_forms.common.save_error') }}');
                    }
                })
                .catch(function () {
                    busy = false;
                    if (saveStatus) saveStatus.textContent = '{{ __('frontend.pdf_forms.common.save_error') }}';
                });
            }

            form.addEventListener('input', scheduleSave);
            form.addEventListener('change', function () {
                updateVisibility();
                scheduleSave();
            });

            var saveBtn = document.getElementById('save-draft-btn');
            if (saveBtn) {
                saveBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    saveNow();
                });
            }

            form.querySelectorAll('.d-photo-remove').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var url = this.getAttribute('data-url');
                    var item = this.closest('.d-photo-item');
                    if (!item || !url) return;
                    fetch(url, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrf.value },
                        credentials: 'same-origin'
                    })
                    .then(function (res) { return res.json(); })
                    .then(function (json) {
                        if (json.ok) item.remove();
                    });
                });
            });

            updateVisibility();

            // customer picker: type to search by name, e-mail, phone or city
            (function () {
                var search = document.getElementById('customer-search');
                var list = document.getElementById('customer-list');
                var hidden = document.getElementById('customer-select');
                var clear = document.getElementById('customer-clear');
                var formCustomer = form.querySelector('input[name="customer_id"]');
                if (!search || !list || search.disabled) return;
                var items = Array.prototype.slice.call(list.querySelectorAll('li[data-id]'));
                var empty = list.querySelector('.cust-empty');
                var active = -1;

                function visible() { return items.filter(function (li) { return !li.hidden; }); }
                function setActive(i) {
                    var v = visible();
                    items.forEach(function (li) { li.classList.remove('active'); });
                    active = Math.max(0, Math.min(i, v.length - 1));
                    if (v[active]) { v[active].classList.add('active'); v[active].scrollIntoView({ block: 'nearest' }); }
                }
                function filter() {
                    var terms = search.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
                    var shown = 0;
                    items.forEach(function (li) {
                        var text = li.getAttribute('data-search');
                        var ok = terms.every(function (t) { return text.indexOf(t) !== -1; });
                        li.hidden = !ok;
                        if (ok) shown++;
                    });
                    if (empty) empty.hidden = shown > 0;
                    setActive(0);
                }
                function open() { list.hidden = false; filter(); }
                function close() { list.hidden = true; }
                function choose(li) {
                    var id = li ? li.getAttribute('data-id') : '';
                    hidden.value = id;
                    if (formCustomer) formCustomer.value = id;
                    search.value = li ? li.getAttribute('data-label') : '';
                    items.forEach(function (x) { x.classList.toggle('selected', x === li); });
                    if (clear) clear.hidden = !li;
                    close();
                    try {
                        var url = new URL(window.location.href);
                        if (id) url.searchParams.set('customer_id', id); else url.searchParams.delete('customer_id');
                        window.history.replaceState(null, '', url.toString());
                    } catch (e) {}
                    scheduleSave();
                }

                search.addEventListener('focus', function () { search.select(); open(); });
                search.addEventListener('input', function (e) { e.stopPropagation(); open(); });
                search.addEventListener('change', function (e) { e.stopPropagation(); });
                search.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowDown') { e.preventDefault(); if (list.hidden) open(); else setActive(active + 1); }
                    else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
                    else if (e.key === 'Enter') { e.preventDefault(); var v = visible(); if (!list.hidden && v[active]) choose(v[active]); }
                    else if (e.key === 'Escape') { close(); }
                });
                list.addEventListener('mousedown', function (e) {
                    var li = e.target.closest('li[data-id]');
                    if (li) { e.preventDefault(); choose(li); }
                });
                search.addEventListener('blur', function () {
                    setTimeout(function () {
                        close();
                        // typed text without choosing: show the chosen customer again
                        var current = items.filter(function (li) { return li.getAttribute('data-id') === hidden.value; })[0];
                        search.value = current ? current.getAttribute('data-label') : '';
                    }, 150);
                });
                if (clear) clear.addEventListener('click', function () { choose(null); search.focus(); });
            })();
        })();
        </script>
    </body>
</html>
