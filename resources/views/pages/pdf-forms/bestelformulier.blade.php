<!doctype html>
<html lang="{{ $lang ?? 'nl' }}" dir="{{ ($lang ?? 'nl') === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ __('frontend.pdf_forms.bestelformulier.page_title') }}</title>
        <style>
            :root {
                --primary: #1a3b5d;
                --accent: #d18e4a;
                --bg-blue: #cfe2f3;
                --bg-gray: #e6e7e8;
            }

            body {
                font-family: Arial, sans-serif;
                color: var(--primary);
                margin: 0;
                padding: 20px;
                background-color: #f5f5f5;
            }

            .container {
                background-color: white;
                width: 950px;
                margin: 0 auto;
                padding: 30px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                border-bottom: 2px solid var(--primary);
                padding-bottom: 10px;
                margin-bottom: 20px;
            }

            header h1 {
                margin: 0;
                font-size: 28px;
                text-transform: uppercase;
            }
            header h2 {
                margin: 0;
                font-size: 22px;
                font-weight: normal;
            }

            .date-input {
                border: 1px solid var(--accent);
                width: 150px;
                height: 20px;
                outline: none;
            }

            .logo-placeholder {
                width: 120px;
                height: 60px;
            }

            .customer-info h3 {
                margin-bottom: 10px;
            }
            .info-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
                margin-bottom: 20px;
            }

            .field {
                font-weight: bold;
                display: flex;
                align-items: center;
            }
            .field input {
                border: none;
                border-bottom: 1px dashed var(--accent);
                flex-grow: 1;
                margin-left: 10px;
                outline: none;
            }

            .main-config-grid {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 20px;
                margin-top: 20px;
            }

            .num {
                color: var(--accent);
                font-weight: bold;
                font-size: 1.2em;
                margin-right: 5px;
            }

            .item {
                margin-bottom: 15px;
                font-weight: bold;
            }

            .dashed-line {
                border: none;
                border-bottom: 1px dashed var(--accent);
                width: 100%;
                outline: none;
            }

            label {
                display: flex;
                align-items: center;
                margin-bottom: 4px;
                font-weight: normal;
                font-size: 13px;
                cursor: pointer;
            }

            input[type="checkbox"],
            input[type="radio"] {
                margin-right: 6px;
            }

            .indent-inline {
                display: flex;
                gap: 10px;
                padding-left: 20px;
                margin-bottom: 8px;
            }

            .box {
                display: inline-block;
                width: 14px;
                height: 14px;
                border: 1px solid #333;
                margin-right: 5px;
            }
            .anthracite {
                background-color: #37393c;
            }
            .creme {
                background-color: #f1ede1;
            }
            .black {
                background-color: #000;
            }
            .blue {
                background-color: #0099ff;
            }
            .orange {
                background-color: #ff9900;
            }

            .visuals-container {
                display: flex;
                justify-content: space-around;
                align-items: flex-end;
                margin: 30px 0;
            }

            .visual-item {
                width: 30%;
            }
            .structure-svg {
                width: 100%;
                height: auto;
            }

            .brick-pattern {
                fill: repeating-linear-gradient(
                    0deg,
                    #e28a56,
                    #e28a56 5px,
                    #f7c6ab 5px,
                    #f7c6ab 6px
                );
                stroke: #fff;
                stroke-width: 0.5;
            }

            .sides-grid {
                display: grid;
                grid-template-columns: 1fr 1.2fr 1fr;
                gap: 15px;
                margin-top: 30px;
            }

            .side-section {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                margin-bottom: 15px;
            }

            .shape-box {
                width: 100px;
                flex-shrink: 0;
            }
            .blue-trap {
                height: 50px;
                background-color: var(--bg-blue);
                clip-path: polygon(0 20%, 100% 0, 100% 100%, 0 100%);
            }
            .gray-rect {
                height: 110px;
                background-color: var(--bg-gray);
            }

            .v-field {
                margin-top: 10px;
                font-size: 12px;
            }

            footer {
                margin-top: 40px;
                text-align: center;
                font-size: 11px;
                border-top: 1px solid #eee;
                padding-top: 15px;
            }
            footer p {
                margin: 4px 0;
                font-weight: bold;
            }
            .address {
                color: var(--accent);
            }

            .extra-box {
                border: 1px solid #ccc;
                margin-top: 10px;
            }

            .submit-btn {
                display: inline-block;
                background-color: var(--primary);
                color: white;
                border: none;
                padding: 12px 30px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                text-transform: uppercase;
                margin-top: 20px;
            }
            .submit-btn:hover {
                background-color: #15334a;
            }

            .back-link {
                display: inline-block;
                margin-bottom: 15px;
                color: var(--primary);
                font-size: 14px;
                text-decoration: none;
            }
            .back-link:hover {
                text-decoration: underline;
            }

            .alert {
                padding: 12px 16px;
                border-radius: 4px;
                margin-bottom: 20px;
                font-size: 14px;
            }
            .alert-success {
                background-color: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            .alert-error {
                background-color: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
            [dir="rtl"] .container { direction: rtl; text-align: right; }
            [dir="rtl"] header { flex-direction: row-reverse; }
            [dir="rtl"] .field { flex-direction: row-reverse; }
            [dir="rtl"] .field input { margin-left: 0; margin-right: 10px; }
            [dir="rtl"] .indent-inline { padding-left: 0; padding-right: 20px; }
            [dir="rtl"] .info-grid { direction: rtl; }
            [dir="rtl"] .main-config-grid { direction: rtl; }
            [dir="rtl"] .sides-grid { direction: rtl; }
            [dir="rtl"] .side-section { flex-direction: row-reverse; }
            [dir="rtl"] .v-field { direction: rtl; }
            [dir="rtl"] label { flex-direction: row-reverse; }
            [dir="rtl"] input[type="checkbox"], [dir="rtl"] input[type="radio"] { margin-right: 0; margin-left: 6px; }
            [dir="rtl"] .num { margin-right: 0; margin-left: 5px; }
            [dir="rtl"] footer { direction: rtl; }
            [dir="rtl"] .visuals-container { direction: rtl; }
            [dir="rtl"] header h1, [dir="rtl"] header h2 { text-align: right; }

            /* ─── Brand overlay (shared) ─── */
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
                --shadow-sm: 0 1px 2px rgba(18,49,79,.06), 0 1px 3px rgba(18,49,79,.05);
                --shadow-lg: 0 12px 30px rgba(18,49,79,.12), 0 3px 8px rgba(18,49,79,.06);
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

            .back-link {
                display: inline-flex; align-items: center; gap: 6px;
                margin: 18px 34px 0;
                color: var(--primary); font-size: 13px; font-weight: 600; text-decoration: none;
            }
            .back-link:hover { color: var(--accent); }

            .alert { padding: 12px 16px; border-radius: 10px; margin: 16px 34px 0; font-size: 14px; }
            .alert-success { background-color: #e7f6ec; color: #155724; border: 1px solid #bfe6cb; }
            .alert-error { background-color: #fdeeef; color: #7f1d1d; border: 1px solid #f5c6cb; }

            header {
                padding: 24px 34px 8px;
                border-bottom: none;
                margin-bottom: 6px;
            }
            header h1 {
                color: var(--primary);
                font-size: 26px;
                font-weight: 800;
                letter-spacing: .3px;
                margin: 0;
            }
            header h2 { color: var(--muted); font-size: 15px; font-weight: 500; margin: 6px 0 0; }

            .toolbar {
                display: flex;
                gap: 14px;
                margin: 16px 34px 8px;
                padding: 14px 16px;
                background: var(--primary-soft);
                border: 1px solid #d5e2ef;
                border-radius: var(--radius);
                align-items: center;
                flex-wrap: wrap;
            }
            .toolbar label { font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: var(--primary); margin: 0; }
            .toolbar select {
                padding: 9px 12px; border: 1px solid var(--line-strong); border-radius: 8px;
                font-size: 13px; background: var(--white); color: var(--ink);
                min-width: 170px; box-shadow: var(--shadow-sm);
            }
            .toolbar select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(209,142,74,.2); }

            .section-title {
                color: var(--primary);
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .5px;
                font-size: 14px;
                border-left: 4px solid var(--accent);
                padding-left: 10px;
                margin: 16px 0 12px;
            }
            .section-title span { color: var(--accent); }

            input[type="text"], input[type="number"], input[type="date"], select, textarea {
                border: 1px solid var(--line-strong);
                border-radius: 8px;
                background: var(--field-bg);
                color: var(--ink);
            }
            input:focus, select:focus, textarea:focus {
                outline: none;
                border-color: var(--accent);
                background: var(--white);
                box-shadow: 0 0 0 3px rgba(209,142,74,.18);
            }

            .submit-btn {
                background: linear-gradient(120deg, var(--primary), var(--primary-2));
                color: #fff;
                border: none;
                padding: 12px 30px;
                font-size: 14px;
                font-weight: 800;
                letter-spacing: .6px;
                text-transform: uppercase;
                cursor: pointer;
                border-radius: 50px;
                box-shadow: 0 6px 16px rgba(18,49,79,.3);
                transition: transform .15s, box-shadow .2s;
            }
            .submit-btn:hover { transform: translateY(-1px); }

            footer {
                margin-top: 30px;
                background: linear-gradient(120deg, #0e2942, var(--primary-2));
                color: rgba(255,255,255,.85);
                padding: 24px 34px 18px;
                border-top: 4px solid var(--accent);
                text-align: center;
                line-height: 1.7;
            }
            footer p { margin: 6px 0; font-size: 12px; letter-spacing: .3px; }
            footer .doc-footer-brand { font-weight: 800; letter-spacing: 2px; color: #fff; font-size: 14px; margin-bottom: 10px; }
            footer .doc-footer-brand span { color: var(--accent); }
            footer .address, footer .orange-text { color: var(--accent); font-weight: 600; }

            [dir="rtl"] .section-title { border-left: none; border-right: 4px solid var(--accent); padding-left: 0; padding-right: 10px; }
            [dir="rtl"] .doc-topbar .brand { flex-direction: row-reverse; }

            @media (max-width: 640px) {
                body { padding: 12px 8px; }
                .doc-topbar { padding: 14px 18px; }
                header { padding: 20px 18px 4px; }
                header h1 { font-size: 21px; }
                .toolbar { margin-left: 14px; margin-right: 14px; }
                .back-link, .alert { margin-left: 14px; margin-right: 14px; }
                footer { padding: 18px 18px 14px; }
            }

            @media print {
                body { background: none; padding: 0; }
                .container { box-shadow: none; border-radius: 0; max-width: 100%; }
                .back-link, .toolbar, .alert { display: none !important; }
                footer { background: none; color: #333; border-top-color: #999; }
                footer .doc-footer-brand { color: #333; }
                footer .doc-footer-brand span { color: var(--accent); }
            }
        </style>
    </head>
    <body>
        <div class="container">
            @php $readOnly = $readOnly ?? false; @endphp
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
            <a href="/" class="back-link">{{ __('frontend.pdf_forms.common.back') }}</a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <div style="display:flex; gap:12px; margin-bottom:20px; align-items:center; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:6px;">
                    <label style="font-weight:bold; font-size:13px; margin:0;">{{ __('frontend.pdf_forms.common.language') }}</label>
                    <select id="lang-select" onchange="window.location.href='{{ url()->current() }}?lang='+this.value+'&customer_id='+document.getElementById('customer-select').value" style="padding:6px 10px; border:1px solid var(--accent); border-radius:4px; font-size:13px;">
                        <option value="en" {{ ($lang ?? 'nl') === 'en' ? 'selected' : '' }}>English</option>
                        <option value="ar" {{ ($lang ?? '') === 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="nl" {{ ($lang ?? '') === 'nl' ? 'selected' : '' }}>Nederlands</option>
                        <option value="de" {{ ($lang ?? '') === 'de' ? 'selected' : '' }}>Deutsch</option>
                        <option value="fr" {{ ($lang ?? '') === 'fr' ? 'selected' : '' }}>Français</option>
                        <option value="tr" {{ ($lang ?? '') === 'tr' ? 'selected' : '' }}>Türkçe</option>
                    </select>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <label style="font-weight:bold; font-size:13px; margin:0;">{{ __('frontend.pdf_forms.common.customer') }}</label>
                    <select id="customer-select" onchange="window.location.href='{{ url()->current() }}?lang='+document.getElementById('lang-select').value+'&customer_id='+this.value" style="padding:6px 10px; border:1px solid var(--accent); border-radius:4px; font-size:13px; min-width:200px;">
                        <option value="">{{ __('frontend.pdf_forms.common.select_customer') }}</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ ($selectedCustomer->id ?? '') === $customer->id ? 'selected' : '' }}>{{ $customer->company_name }}{{ $customer->contact_name ? ' - '.$customer->contact_name : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($readOnly)
                <div style="background:#e8f4fd;border:1px solid #b3d9f2;padding:12px 16px;border-radius:4px;margin-bottom:20px;font-size:14px;color:#0c5a94;">
                    <strong>{{ __('frontend.pdf_forms.common.view_mode') }}</strong> &#8212; {{ __('frontend.pdf_forms.common.view_mode_desc') }}
                    <a href="{{ url()->previous() }}" style="margin-left:12px;color:#0c5a94;text-decoration:underline;">{{ __('frontend.pdf_forms.common.back_to_admin') }}</a>
                </div>
            @endif

            <form method="POST" action="{{ route('pdf-form.submit', 'bestelformulier') }}">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id ?? '' }}">
                <input type="hidden" name="lang" value="{{ $lang ?? 'nl' }}">
            <header>
                <div class="header-left">
                    <h1>{{ __('frontend.pdf_forms.bestelformulier.title') }}</h1>
                    <h2>{{ __('frontend.pdf_forms.bestelformulier.subtitle') }}</h2>
                </div>
                <div class="header-center">
                    <label>{{ __('frontend.pdf_forms.bestelformulier.field_datum') }}</label>
                    <input type="text" class="date-input" name="form_data[datum]" value="{{ $existingSubmission->form_data['datum'] ?? '' }}"  @if($readOnly) readonly @endif />
                </div>
                <div class="header-right">
                    <div class="logo-placeholder">
                        <img
                            src="{{ asset('front/images/logo.png') }}"
                            alt="{{ __('frontend.pdf_forms.common.logo_alt') }}"
                            style="max-width: 100%; max-height: 100%"
                            onerror="this.style.display='none'"
                        />
                    </div>
                </div>
            </header>

            <section class="customer-info">
                <h3>{{ __('frontend.pdf_forms.bestelformulier.section_klantgegevens') }}</h3>
                <div class="info-grid">
                    <div class="field">{{ __('frontend.pdf_forms.bestelformulier.field_naam') }} <input type="text" name="form_data[naam]" value="{{ $existingSubmission->form_data['naam'] ?? '' }}"  @if($readOnly) readonly @endif /></div>
                    <div class="field">
                        {{ __('frontend.pdf_forms.bestelformulier.field_telefoon') }} <input type="text" name="form_data[telefoon]" value="{{ $existingSubmission->form_data['telefoon'] ?? '' }}"  @if($readOnly) readonly @endif />
                    </div>
                    <div class="field">{{ __('frontend.pdf_forms.bestelformulier.field_email') }} <input type="text" name="form_data[email]" value="{{ $existingSubmission->form_data['email'] ?? '' }}"  @if($readOnly) readonly @endif /></div>
                    <div class="field">
                        {{ __('frontend.pdf_forms.bestelformulier.field_adres') }} <input type="text" name="form_data[adres]" value="{{ $existingSubmission->form_data['adres'] ?? '' }}"  @if($readOnly) readonly @endif />
                    </div>
                </div>
            </section>

            <div class="main-config-grid">
                <div class="col">
                    <div class="item">
                        <span class="num">1.</span> {{ __('frontend.pdf_forms.bestelformulier.field_1_breedte') }}
                        <input
                            type="text"
                            class="dashed-line"
                            style="width: 100px"
                            name="form_data[breedte]"
                            value="{{ $existingSubmission->form_data['breedte'] ?? '' }}"
                         @if($readOnly) readonly @endif />
                    </div>
                    <div class="item">
                        <span class="num">2.</span> {{ __('frontend.pdf_forms.bestelformulier.field_2_diepte') }}
                        <input
                            type="text"
                            class="dashed-line"
                            style="width: 100px"
                            name="form_data[diepte]"
                            value="{{ $existingSubmission->form_data['diepte'] ?? '' }}"
                         @if($readOnly) readonly @endif />
                        <div style="padding-left: 20px; margin-top: 5px">
                            <label
                                ><input type="checkbox" name="form_data[inclusief_paal][]" value="Ja" {{ isset($existingSubmission->form_data['inclusief_paal']) && in_array('Ja', (array)$existingSubmission->form_data['inclusief_paal']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_inclusief_paal') }}</label
                            >
                            <label><input type="checkbox" name="form_data[standaard][]" value="Ja" {{ isset($existingSubmission->form_data['standaard']) && in_array('Ja', (array)$existingSubmission->form_data['standaard']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_standaard') }}</label>
                        </div>
                    </div>
                    <div class="item">
                        <span class="num">3.</span> {{ __('frontend.pdf_forms.bestelformulier.field_3_hoogte') }}
                        <div class="v-field">
                            {{ __('frontend.pdf_forms.bestelformulier.subfield_muurplaat') }}
                            <input
                                type="text"
                                class="dashed-line"
                                style="width: 120px"
                                name="form_data[muurplaat]"
                                value="{{ $existingSubmission->form_data['muurplaat'] ?? '' }}"
                             @if($readOnly) readonly @endif />
                        </div>
                        <div class="v-field">
                            {{ __('frontend.pdf_forms.bestelformulier.subfield_doorloophoogte') }}
                            <input
                                type="text"
                                class="dashed-line"
                                style="width: 120px"
                                name="form_data[doorloophoogte]"
                                value="{{ $existingSubmission->form_data['doorloophoogte'] ?? '' }}"
                             @if($readOnly) readonly @endif />
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="item">
                        <span class="num">4.</span> {{ __('frontend.pdf_forms.bestelformulier.field_4_dak') }}
                        <label><input type="checkbox" name="form_data[dak][]" value="Polycarbonaat" {{ isset($existingSubmission->form_data['dak']) && in_array('Polycarbonaat', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_polycarbonaat') }}</label>
                        <div class="indent-inline">
                            <label><input type="checkbox" name="form_data[dak][]" value="Helder" {{ isset($existingSubmission->form_data['dak']) && in_array('Helder', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            <label><input type="checkbox" name="form_data[dak][]" value="Opaal" {{ isset($existingSubmission->form_data['dak']) && in_array('Opaal', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_opaal') }}</label>
                        </div>
                        <label><input type="checkbox" name="form_data[dak][]" value="Glas" {{ isset($existingSubmission->form_data['dak']) && in_array('Glas', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glas') }}</label>
                        <div class="indent-inline">
                            <label><input type="checkbox" name="form_data[dak][]" value="Helder" {{ isset($existingSubmission->form_data['dak']) && in_array('Helder', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            <label><input type="checkbox" name="form_data[dak][]" value="Opaal" {{ isset($existingSubmission->form_data['dak']) && in_array('Opaal', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_opaal') }}</label>
                            <label><input type="checkbox" name="form_data[dak][]" value="Getint" {{ isset($existingSubmission->form_data['dak']) && in_array('Getint', (array)$existingSubmission->form_data['dak']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_getint') }}</label>
                        </div>
                    </div>
                    <div class="item">
                        <span class="num">5.</span> {{ __('frontend.pdf_forms.bestelformulier.field_5_goot') }}
                        <input type="checkbox" name="form_data[goot]" value="Modern Strak" {{ ($existingSubmission->form_data['goot'] ?? '') === 'Modern Strak' ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                    </div>
                </div>

                <div class="col">
                    <div class="item">
                        <span class="num">6.</span> {{ __('frontend.pdf_forms.bestelformulier.field_6_profiel_kleur') }}
                        <label
                            ><input type="radio" name="form_data[profiel_kleur]" value="Antraciet" {{ ($existingSubmission->form_data['profiel_kleur'] ?? '') === 'Antraciet' ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="box anthracite"></span> {{ __('frontend.pdf_forms.bestelformulier.opt_antraciet') }}
                            <small>{{ __('frontend.pdf_forms.bestelformulier.ral_7016') }}</small></label
                        >
                        <label
                            ><input type="radio" name="form_data[profiel_kleur]" value="Creme" {{ ($existingSubmission->form_data['profiel_kleur'] ?? '') === 'Creme' ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="box creme"></span> {{ __('frontend.pdf_forms.bestelformulier.opt_creme') }}
                            <small>{{ __('frontend.pdf_forms.bestelformulier.ral_9001') }}</small></label
                        >
                        <label
                            ><input type="radio" name="form_data[profiel_kleur]" value="Zwart" {{ ($existingSubmission->form_data['profiel_kleur'] ?? '') === 'Zwart' ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="box black"></span> {{ __('frontend.pdf_forms.bestelformulier.opt_zwart') }}
                            <small>{{ __('frontend.pdf_forms.bestelformulier.ral_9005') }}</small></label
                        >
                    </div>
                    <div class="item">
                        <span class="num">7.</span> {{ __('frontend.pdf_forms.bestelformulier.field_7_leds_kleur') }}
                        <div style="margin: 5px 0">1 2 3 4</div>
                        <div
                            style="display: flex; gap: 3px; margin-bottom: 5px"
                        >
                            <span
                                style="
                                    width: 15px;
                                    height: 15px;
                                    border: 1px solid var(--accent);
                                "
                            ></span>
                            <span
                                style="
                                    width: 15px;
                                    height: 15px;
                                    border: 1px solid var(--accent);
                                "
                            ></span>
                            <span
                                style="
                                    width: 15px;
                                    height: 15px;
                                    border: 1px solid var(--accent);
                                "
                            ></span>
                            <span
                                style="
                                    width: 15px;
                                    height: 15px;
                                    border: 1px solid var(--accent);
                                "
                            ></span>
                            <small style="margin-left: 5px">{{ __('frontend.pdf_forms.bestelformulier.led_per_ligger') }}</small>
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[leds][]" value="Koud" {{ isset($existingSubmission->form_data['leds']) && in_array('Koud', (array)$existingSubmission->form_data['leds']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="box blue" style="border: none"></span>
                            {{ __('frontend.pdf_forms.bestelformulier.opt_koud') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[leds][]" value="Warm" {{ isset($existingSubmission->form_data['leds']) && in_array('Warm', (array)$existingSubmission->form_data['leds']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span
                                class="box orange"
                                style="border: none"
                            ></span>
                            {{ __('frontend.pdf_forms.bestelformulier.opt_warm') }}</label
                        >
                    </div>
                </div>
            </div>

            <div class="visuals-container">
                <div class="visual-item">
                    <svg viewBox="0 0 200 120" class="structure-svg">
                        <rect
                            x="160"
                            y="20"
                            width="15"
                            height="90"
                            class="brick-pattern"
                        />
                        <line
                            x1="40"
                            y1="50"
                            x2="40"
                            y2="110"
                            stroke="#333"
                            stroke-width="4"
                        />
                        <line
                            x1="35"
                            y1="50"
                            x2="165"
                            y2="20"
                            stroke="#333"
                            stroke-width="6"
                        />
                        <line
                            x1="30"
                            y1="110"
                            x2="180"
                            y2="110"
                            stroke="#333"
                            stroke-width="2"
                        />
                    </svg>
                </div>
                <div class="visual-item">
                    <svg viewBox="0 0 200 120" class="structure-svg">
                        <path
                            d="M30 40 L40 30 L160 30 L170 40 Z"
                            fill="none"
                            stroke="#333"
                            stroke-width="3"
                        />
                        <line
                            x1="35"
                            y1="40"
                            x2="165"
                            y2="40"
                            stroke="#333"
                            stroke-width="5"
                        />
                        <line
                            x1="40"
                            y1="40"
                            x2="40"
                            y2="110"
                            stroke="#333"
                            stroke-width="4"
                        />
                        <line
                            x1="160"
                            y1="40"
                            x2="160"
                            y2="110"
                            stroke="#333"
                            stroke-width="4"
                        />
                        <line
                            x1="20"
                            y1="110"
                            x2="180"
                            y2="110"
                            stroke="#333"
                            stroke-width="2"
                        />
                    </svg>
                </div>
                <div class="visual-item">
                    <svg viewBox="0 0 200 120" class="structure-svg">
                        <rect
                            x="25"
                            y="20"
                            width="15"
                            height="90"
                            class="brick-pattern"
                        />
                        <line
                            x1="160"
                            y1="50"
                            x2="160"
                            y2="110"
                            stroke="#333"
                            stroke-width="4"
                        />
                        <line
                            x1="25"
                            y1="20"
                            x2="165"
                            y2="50"
                            stroke="#333"
                            stroke-width="6"
                        />
                        <line
                            x1="20"
                            y1="110"
                            x2="170"
                            y2="110"
                            stroke="#333"
                            stroke-width="2"
                        />
                    </svg>
                </div>
            </div>

            <div class="sides-grid">
                <div class="col">
                    <div class="item"><span class="num">7.</span> {{ __('frontend.pdf_forms.bestelformulier.field_7_links') }}</div>
                    <div class="side-section">
                        <div class="shape-box blue-trap"></div>
                        <div>
                            <label
                                ><input type="checkbox" name="form_data[links][]" value="Polycarbonaat" {{ isset($existingSubmission->form_data['links']) && in_array('Polycarbonaat', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_polycarbonaat') }}</label
                            >
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[links][]" value="Opaal" {{ isset($existingSubmission->form_data['links']) && in_array('Opaal', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_opaal') }}</label>
                                <label><input type="checkbox" name="form_data[links][]" value="Helder" {{ isset($existingSubmission->form_data['links']) && in_array('Helder', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                            <label
                                ><input type="checkbox" name="form_data[links][]" value="Sandwich panelen" {{ isset($existingSubmission->form_data['links']) && in_array('Sandwich panelen', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_sandwich_panelen') }}</label
                            >
                            <label><input type="checkbox" name="form_data[links][]" value="Glas" {{ isset($existingSubmission->form_data['links']) && in_array('Glas', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glas') }}</label>
                        </div>
                    </div>
                    <div class="side-section">
                        <div class="shape-box gray-rect"></div>
                        <div>
                            <label
                                ><input type="checkbox" name="form_data[links][]" value="Sandwich panelen" {{ isset($existingSubmission->form_data['links']) && in_array('Sandwich panelen', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_sandwich_panelen') }}</label
                            >
                            <label
                                ><input type="checkbox" name="form_data[links][]" value="Glazen schuifwanden" {{ isset($existingSubmission->form_data['links']) && in_array('Glazen schuifwanden', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glazen_schuifwanden') }}</label
                            >
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[links][]" value="Getint" {{ isset($existingSubmission->form_data['links']) && in_array('Getint', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_getint') }}</label>
                                <label><input type="checkbox" name="form_data[links][]" value="Helder" {{ isset($existingSubmission->form_data['links']) && in_array('Helder', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                            <label><input type="checkbox" name="form_data[links][]" value="schuifpui" {{ isset($existingSubmission->form_data['links']) && in_array('schuifpui', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_schuifpui') }}</label>
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[links][]" value="Getint" {{ isset($existingSubmission->form_data['links']) && in_array('Getint', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_getint') }}</label>
                                <label><input type="checkbox" name="form_data[links][]" value="Helder" {{ isset($existingSubmission->form_data['links']) && in_array('Helder', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                            <label
                                ><input type="checkbox" name="form_data[links][]" value="Polycarbonaat" {{ isset($existingSubmission->form_data['links']) && in_array('Polycarbonaat', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_polycarbonaat') }}</label
                            >
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[links][]" value="Opaal" {{ isset($existingSubmission->form_data['links']) && in_array('Opaal', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_opaal') }}</label>
                                <label><input type="checkbox" name="form_data[links][]" value="Helder" {{ isset($existingSubmission->form_data['links']) && in_array('Helder', (array)$existingSubmission->form_data['links']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="item">
                        <span class="num">8.</span> {{ __('frontend.pdf_forms.bestelformulier.field_8_voorkant') }}
                    </div>
                    <label><input type="checkbox" name="form_data[voorkant][]" value="Glazen Schuifwanden" {{ isset($existingSubmission->form_data['voorkant']) && in_array('Glazen Schuifwanden', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glazen_schuifwanden') }}</label>
                    <div style="padding-left: 20px">
                        <label><input type="checkbox" name="form_data[voorkant][]" value="Helder" {{ isset($existingSubmission->form_data['voorkant']) && in_array('Helder', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                        <label><input type="checkbox" name="form_data[voorkant][]" value="Getint" {{ isset($existingSubmission->form_data['voorkant']) && in_array('Getint', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_getint') }}</label>
                        <div class="v-field">
                            {{ __('frontend.pdf_forms.bestelformulier.subfield_hoog') }} <input type="text" class="dashed-line" name="form_data[voorkant_helder]" value="{{ $existingSubmission->form_data['voorkant_helder'] ?? '' }}"  @if($readOnly) readonly @endif />
                        </div>
                    </div>
                    <div
                        style="
                            margin: 20px 0;
                            border-bottom: 1px dashed var(--accent);
                        "
                    ></div>
                    <label><input type="checkbox" name="form_data[voorkant][]" value="schuifpui" {{ isset($existingSubmission->form_data['voorkant']) && in_array('schuifpui', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_schuifpui') }}:</label>
                    <div style="padding-left: 20px">
                        <label><input type="checkbox" name="form_data[voorkant][]" value="Glas 4.4.2" {{ isset($existingSubmission->form_data['voorkant']) && in_array('Glas 4.4.2', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glas_442') }}</label>
                        <label
                            ><input type="checkbox" name="form_data[voorkant][]" value="Doubleglas 4.15.5" {{ isset($existingSubmission->form_data['voorkant']) && in_array('Doubleglas 4.15.5', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_doubleglas') }}</label
                        >
                        <label><input type="checkbox" name="form_data[voorkant][]" value="Zonder glas" {{ isset($existingSubmission->form_data['voorkant']) && in_array('Zonder glas', (array)$existingSubmission->form_data['voorkant']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_zonder_glas') }}</label>
                        <div class="v-field">
                            {{ __('frontend.pdf_forms.bestelformulier.subfield_hoog') }} <input type="text" class="dashed-line" name="form_data[voorkant_getint]" value="{{ $existingSubmission->form_data['voorkant_getint'] ?? '' }}"  @if($readOnly) readonly @endif />
                        </div>
                    </div>
                    <div
                        style="
                            margin: 20px 0;
                            border-bottom: 1px dashed var(--accent);
                        "
                    ></div>
                </div>

                <div class="col">
                    <div class="item"><span class="num">9.</span> {{ __('frontend.pdf_forms.bestelformulier.field_9_rechts') }}</div>
                    <div class="side-section">
                        <div
                            class="shape-box blue-trap"
                            style="
                                clip-path: polygon(
                                    0 0,
                                    100% 20%,
                                    100% 100%,
                                    0 100%
                                );
                            "
                        ></div>
                        <div>
                            <label
                                ><input type="checkbox" name="form_data[rechts][]" value="Polycarbonaat" {{ isset($existingSubmission->form_data['rechts']) && in_array('Polycarbonaat', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_polycarbonaat') }}</label
                            >
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[rechts][]" value="Opaal" {{ isset($existingSubmission->form_data['rechts']) && in_array('Opaal', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_opaal') }}</label>
                                <label><input type="checkbox" name="form_data[rechts][]" value="Helder" {{ isset($existingSubmission->form_data['rechts']) && in_array('Helder', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                            <label
                                ><input type="checkbox" name="form_data[rechts][]" value="Sandwich panelen" {{ isset($existingSubmission->form_data['rechts']) && in_array('Sandwich panelen', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_sandwich_panelen') }}</label
                            >
                            <label><input type="checkbox" name="form_data[rechts][]" value="Glas" {{ isset($existingSubmission->form_data['rechts']) && in_array('Glas', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glas') }}</label>
                        </div>
                    </div>
                    <div class="side-section">
                        <div class="shape-box gray-rect"></div>
                        <div>
                            <label
                                ><input type="checkbox" name="form_data[rechts][]" value="Sandwich panelen" {{ isset($existingSubmission->form_data['rechts']) && in_array('Sandwich panelen', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_sandwich_panelen') }}</label
                            >
                            <label
                                ><input type="checkbox" name="form_data[rechts][]" value="Glazen schuifwanden" {{ isset($existingSubmission->form_data['rechts']) && in_array('Glazen schuifwanden', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_glazen_schuifwanden') }}</label
                            >
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[rechts][]" value="Getint" {{ isset($existingSubmission->form_data['rechts']) && in_array('Getint', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_getint') }}</label>
                                <label><input type="checkbox" name="form_data[rechts][]" value="Helder" {{ isset($existingSubmission->form_data['rechts']) && in_array('Helder', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                            <label><input type="checkbox" name="form_data[rechts][]" value="schuifpui" {{ isset($existingSubmission->form_data['rechts']) && in_array('schuifpui', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_schuifpui') }}</label>
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[rechts][]" value="Getint" {{ isset($existingSubmission->form_data['rechts']) && in_array('Getint', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_getint') }}</label>
                                <label><input type="checkbox" name="form_data[rechts][]" value="Helder" {{ isset($existingSubmission->form_data['rechts']) && in_array('Helder', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                            <label
                                ><input type="checkbox" name="form_data[rechts][]" value="Polycarbonaat" {{ isset($existingSubmission->form_data['rechts']) && in_array('Polycarbonaat', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_polycarbonaat') }}</label
                            >
                            <div class="indent-inline">
                                <label><input type="checkbox" name="form_data[rechts][]" value="Opaal" {{ isset($existingSubmission->form_data['rechts']) && in_array('Opaal', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_opaal') }}</label>
                                <label><input type="checkbox" name="form_data[rechts][]" value="Helder" {{ isset($existingSubmission->form_data['rechts']) && in_array('Helder', (array)$existingSubmission->form_data['rechts']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.bestelformulier.opt_helder') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="extras">
                <span class="num">10.</span> {{ __('frontend.pdf_forms.bestelformulier.section_extras') }}
                <textarea class="extra-box" name="form_data[extras]" style="width:100%; border:1px solid #ccc; height:80px; margin-top:10px; padding:10px;" @if($readOnly) readonly @endif>{{ $existingSubmission->form_data['extras'] ?? '' }}</textarea>
            </section>

            @if(!$readOnly)
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="submit-btn">{{ __('frontend.pdf_forms.common.submit') }}</button>
            </div>
            @endif

            </form>

            <footer>
                <div class="doc-footer-brand">AZ <span>ALUMINIUM</span></div>
                <p>
                    WEB: AZALUMINIUM.COM &nbsp;||&nbsp; MAIL: INFO@AZALUMINIUM.COM &nbsp;||&nbsp;
                    {{ __('frontend.static.pages_pdf_forms_bestelformulier.whatsapp_31642035804') }}
                </p>
                <p>
                    BTW: NL005077604B83 &nbsp;||&nbsp; KVK: 94342814 &nbsp;||&nbsp; IBAN: NL52 INGB 58
                    3142 0107
                </p>
                <p class="address">
                    {{ __('frontend.static.pages_pdf_forms_bestelformulier.lupinestraat_3_9_6841gb_arnhem_nederla') }}
                </p>
            </footer>
        </div>
    </body>
</html>
