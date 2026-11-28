<!doctype html>
<html lang="{{ $lang ?? 'nl' }}" dir="{{ ($lang ?? 'nl') === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ __('frontend.pdf_forms.plisseegordijn.page_title') }}</title>
        <style>
            :root {
                --primary-blue: #1a3b5d;
                --accent-orange: #d18e4a;
            }

            body {
                font-family: Arial, sans-serif;
                color: #333;
                margin: 0;
                padding: 20px;
                background-color: #f4f4f4;
            }

            .container {
                background-color: white;
                width: 1000px;
                margin: 0 auto;
                padding: 40px;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            }

            header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
                border-bottom: 2px solid var(--primary-blue);
                padding-bottom: 10px;
            }

            header h1 {
                color: var(--primary-blue);
                font-size: 38px;
                margin: 0;
            }

            .logo-placeholder {
                width: 150px;
                text-align: right;
            }
            .logo-placeholder img {
                max-width: 100%;
                height: 60px;
            }
            .columns-grid {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 30px;
            }

            .section-title {
                font-weight: bold;
                font-size: 15px;
                margin-bottom: 12px;
                color: #000;
            }

            .section-title span {
                color: var(--accent-orange);
                margin-right: 5px;
            }

            .input-group {
                margin-bottom: 20px;
            }

            .dim-label {
                font-size: 12px;
                margin-bottom: 4px;
                display: block;
            }

            .dim-input {
                border: 1px solid var(--accent-orange);
                width: 90%;
                height: 25px;
                margin-bottom: 10px;
                outline: none;
                padding: 0 5px;
            }

            label {
                display: flex;
                align-items: center;
                margin-bottom: 8px;
                font-size: 14px;
                cursor: pointer;
            }

            input[type="checkbox"] {
                appearance: none;
                width: 20px;
                height: 20px;
                border: 1px solid var(--accent-orange);
                margin-right: 10px;
                display: inline-block;
                position: relative;
                flex-shrink: 0;
            }

            input[type="checkbox"]:checked::after {
                content: "\2714";
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                color: var(--accent-orange);
                font-size: 14px;
            }

            .color-box {
                width: 18px;
                height: 18px;
                display: inline-block;
                margin-right: 8px;
                border: 1px solid #333;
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
            .gray-drempel {
                background-color: #a7a9ac;
            }
            .black-drempel {
                background-color: #231f20;
            }

            .writeable-box {
                width: 95%;
                border: 1px solid var(--primary-blue);
                height: 80px;
                margin-top: 5px;
                padding: 10px;
                font-family: inherit;
                font-size: 14px;
                resize: none;
                outline: none;
            }

            .arrow {
                font-size: 18px;
                margin: 0 8px;
                font-weight: bold;
            }

            .extra-full-width {
                margin-top: 30px;
                text-align: center;
            }

            .extra-textarea {
                width: 100%;
                height: 100px;
                border: 1px solid var(--primary-blue);
                margin-top: 10px;
                padding: 10px;
                resize: none;
            }

            footer {
                margin-top: 40px;
                text-align: center;
                font-size: 12px;
                color: var(--primary-blue);
                font-weight: bold;
                line-height: 1.6;
            }

            .orange-text {
                color: var(--accent-orange);
            }

            .ral-code {
                font-size: 11px;
                color: #666;
                margin-left: auto;
                min-width: 60px;
            }

            .submit-btn {
                display: inline-block;
                background-color: var(--primary-blue);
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
                color: var(--primary-blue);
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
            [dir="rtl"] label { flex-direction: row-reverse; }
            [dir="rtl"] input[type="checkbox"], [dir="rtl"] input[type="radio"] { margin-right: 0; margin-left: 6px; }
            [dir="rtl"] .num { margin-right: 0; margin-left: 5px; }
            [dir="rtl"] footer { direction: rtl; }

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

            @if($readOnly)
                <div style="background:#e8f4fd;border:1px solid #b3d9f2;padding:12px 16px;border-radius:4px;margin-bottom:20px;font-size:14px;color:#0c5a94;">
                    <strong>{{ __('frontend.pdf_forms.common.view_mode') }}</strong> &#8212; {{ __('frontend.pdf_forms.common.view_mode_desc') }}
                    <a href="{{ url()->previous() }}" style="margin-left:12px;color:#0c5a94;text-decoration:underline;">{{ __('frontend.pdf_forms.common.back_to_admin') }}</a>
                </div>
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

            <form method="POST" action="{{ route('pdf-form.submit', 'plisseegordijn') }}">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id ?? '' }}">
                <input type="hidden" name="lang" value="{{ $lang ?? 'nl' }}">
            <header>
                <h1>{{ __('frontend.pdf_forms.plisseegordijn.title') }}</h1>
                <div class="logo-placeholder">
                    <img
                        src="{{ asset('front/images/logo.png') }}"
                        alt="{{ __('frontend.pdf_forms.common.logo_alt') }}"
                        onerror="this.style.display = 'none'"
                    />
                </div>
            </header>

            <div class="columns-grid">

                <!-- Column 1 -->
                <div class="column">
                    <div class="input-group">
                        <div class="section-title">
                            <span>1.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_afmetingen') }}
                        </div>
                        <span class="dim-label">{{ __('frontend.pdf_forms.plisseegordijn.field_breedte') }}</span>
                        <input type="text" class="dim-input" name="form_data[kolom_1_breedte]" value="{{ $existingSubmission->form_data['kolom_1_breedte'] ?? '' }}"  @if($readOnly) readonly @endif />
                        <span class="dim-label">{{ __('frontend.pdf_forms.plisseegordijn.field_lengte') }}</span>
                        <input type="text" class="dim-input" name="form_data[kolom_1_lengte]" value="{{ $existingSubmission->form_data['kolom_1_lengte'] ?? '' }}"  @if($readOnly) readonly @endif />
                    </div>

                    <div class="input-group">
                        <div class="section-title">
                            <span>2.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_openingsrichting') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_opening][]" value="Horizontaal" {{ isset($existingSubmission->form_data['kolom_1_opening']) && in_array('Horizontaal', (array)$existingSubmission->form_data['kolom_1_opening']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="arrow">&rarr;</span> {{ __('frontend.pdf_forms.plisseegordijn.opt_horizontaal') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_opening][]" value="Verticaal" {{ isset($existingSubmission->form_data['kolom_1_opening']) && in_array('Verticaal', (array)$existingSubmission->form_data['kolom_1_opening']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="arrow">&darr;</span> {{ __('frontend.pdf_forms.plisseegordijn.opt_verticaal') }}</label
                        >
                    </div>

                    <div class="input-group">
                        <div class="section-title">
                            <span>3.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_kleur_profiel') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_profiel_kleur][]" value="Antraciet" {{ isset($existingSubmission->form_data['kolom_1_profiel_kleur']) && in_array('Antraciet', (array)$existingSubmission->form_data['kolom_1_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box anthracite"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.antraciet') }}
                            <span class="ral-code">RAL 7016</span></label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_profiel_kleur][]" value="Creme" {{ isset($existingSubmission->form_data['kolom_1_profiel_kleur']) && in_array('Creme', (array)$existingSubmission->form_data['kolom_1_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box creme"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.creme') }}
                            <span class="ral-code">RAL 9001</span></label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_profiel_kleur][]" value="Zwart" {{ isset($existingSubmission->form_data['kolom_1_profiel_kleur']) && in_array('Zwart', (array)$existingSubmission->form_data['kolom_1_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box black"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.zwart') }}
                            <span class="ral-code">RAL 9005</span></label
                        >
                    </div>

                    <div class="input-group">
                        <div class="section-title">
                            <span>4.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_profiel_breedte') }}
                        </div>
                        <label><input type="checkbox" name="form_data[kolom_1_profiel_breedte][]" value="Normaal" {{ isset($existingSubmission->form_data['kolom_1_profiel_breedte']) && in_array('Normaal', (array)$existingSubmission->form_data['kolom_1_profiel_breedte']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.plisseegordijn.opt_normaal') }}</label>
                        <label><input type="checkbox" name="form_data[kolom_1_profiel_breedte][]" value="Smal" {{ isset($existingSubmission->form_data['kolom_1_profiel_breedte']) && in_array('Smal', (array)$existingSubmission->form_data['kolom_1_profiel_breedte']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.plisseegordijn.opt_smal') }}</label>
                    </div>

                    <div class="input-group">
                        <div class="section-title">
                            <span>5.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_kleur_gordijn') }}
                        </div>
                        <textarea
                            class="writeable-box"
                            placeholder="{{ __('frontend.pdf_forms.plisseegordijn.placeholder_schrijf') }}"
                            name="form_data[kolom_1_gordijn_kleur]"
                         @if($readOnly) readonly @endif>{{ $existingSubmission->form_data['kolom_1_gordijn_kleur'] ?? '' }}</textarea>
                    </div>

                    <div class="input-group">
                        <div class="section-title">
                            <span>6.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_verduistering') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_verduistering][]" value="Hoge drempel" {{ isset($existingSubmission->form_data['kolom_1_verduistering']) && in_array('Hoge drempel', (array)$existingSubmission->form_data['kolom_1_verduistering']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box gray-drempel"></span> {{ __('frontend.pdf_forms.plisseegordijn.opt_hoge_drempel') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_1_verduistering][]" value="Lage drempel" {{ isset($existingSubmission->form_data['kolom_1_verduistering']) && in_array('Lage drempel', (array)$existingSubmission->form_data['kolom_1_verduistering']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box black-drempel"></span> {{ __('frontend.pdf_forms.plisseegordijn.opt_lage_drempel') }}</label
                        >
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="column">
                    <div class="input-group">
                        <div class="section-title">
                            <span>1.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_afmetingen') }}
                        </div>
                        <span class="dim-label">{{ __('frontend.pdf_forms.plisseegordijn.field_breedte') }}</span
                        ><input type="text" class="dim-input" name="form_data[kolom_2_breedte]" value="{{ $existingSubmission->form_data['kolom_2_breedte'] ?? '' }}"  @if($readOnly) readonly @endif />
                        <span class="dim-label">{{ __('frontend.pdf_forms.plisseegordijn.field_lengte') }}</span
                        ><input type="text" class="dim-input" name="form_data[kolom_2_lengte]" value="{{ $existingSubmission->form_data['kolom_2_lengte'] ?? '' }}"  @if($readOnly) readonly @endif />
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>2.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_openingsrichting') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_opening][]" value="Horizontaal" {{ isset($existingSubmission->form_data['kolom_2_opening']) && in_array('Horizontaal', (array)$existingSubmission->form_data['kolom_2_opening']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="arrow">&rarr;</span> {{ __('frontend.pdf_forms.plisseegordijn.opt_horizontaal') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_opening][]" value="Verticaal" {{ isset($existingSubmission->form_data['kolom_2_opening']) && in_array('Verticaal', (array)$existingSubmission->form_data['kolom_2_opening']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="arrow">&darr;</span> {{ __('frontend.pdf_forms.plisseegordijn.opt_verticaal') }}</label
                        >
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>3.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_kleur_profiel') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_profiel_kleur][]" value="Antraciet" {{ isset($existingSubmission->form_data['kolom_2_profiel_kleur']) && in_array('Antraciet', (array)$existingSubmission->form_data['kolom_2_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box anthracite"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.antraciet') }}
                            <span class="ral-code">RAL 7016</span></label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_profiel_kleur][]" value="Creme" {{ isset($existingSubmission->form_data['kolom_2_profiel_kleur']) && in_array('Creme', (array)$existingSubmission->form_data['kolom_2_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box creme"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.creme') }}
                            <span class="ral-code">RAL 9001</span></label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_profiel_kleur][]" value="Zwart" {{ isset($existingSubmission->form_data['kolom_2_profiel_kleur']) && in_array('Zwart', (array)$existingSubmission->form_data['kolom_2_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box black"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.zwart') }}
                            <span class="ral-code">RAL 9005</span></label
                        >
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>4.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_profiel_breedte') }}
                        </div>
                        <label><input type="checkbox" name="form_data[kolom_2_profiel_breedte][]" value="Normaal" {{ isset($existingSubmission->form_data['kolom_2_profiel_breedte']) && in_array('Normaal', (array)$existingSubmission->form_data['kolom_2_profiel_breedte']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.plisseegordijn.opt_normaal') }}</label
                        ><label><input type="checkbox" name="form_data[kolom_2_profiel_breedte][]" value="Smal" {{ isset($existingSubmission->form_data['kolom_2_profiel_breedte']) && in_array('Smal', (array)$existingSubmission->form_data['kolom_2_profiel_breedte']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.plisseegordijn.opt_smal') }}</label>
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>5.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_kleur_gordijn') }}
                        </div>
                        <textarea
                            class="writeable-box"
                            placeholder="{{ __('frontend.pdf_forms.plisseegordijn.placeholder_schrijf') }}"
                            name="form_data[kolom_2_gordijn_kleur]"
                         @if($readOnly) readonly @endif>{{ $existingSubmission->form_data['kolom_2_gordijn_kleur'] ?? '' }}</textarea>
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>6.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_verduistering') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_verduistering][]" value="Hoge drempel" {{ isset($existingSubmission->form_data['kolom_2_verduistering']) && in_array('Hoge drempel', (array)$existingSubmission->form_data['kolom_2_verduistering']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box gray-drempel"></span> {{ __('frontend.pdf_forms.plisseegordijn.opt_hoge_drempel') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_2_verduistering][]" value="Lage drempel" {{ isset($existingSubmission->form_data['kolom_2_verduistering']) && in_array('Lage drempel', (array)$existingSubmission->form_data['kolom_2_verduistering']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box black-drempel"></span> {{ __('frontend.pdf_forms.plisseegordijn.opt_lage_drempel') }}</label
                        >
                    </div>
                </div>

                <!-- Column 3 -->
                <div class="column">
                    <div class="input-group">
                        <div class="section-title">
                            <span>1.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_afmetingen') }}
                        </div>
                        <span class="dim-label">{{ __('frontend.pdf_forms.plisseegordijn.field_breedte') }}</span
                        ><input type="text" class="dim-input" name="form_data[kolom_3_breedte]" value="{{ $existingSubmission->form_data['kolom_3_breedte'] ?? '' }}"  @if($readOnly) readonly @endif />
                        <span class="dim-label">{{ __('frontend.pdf_forms.plisseegordijn.field_lengte') }}</span
                        ><input type="text" class="dim-input" name="form_data[kolom_3_lengte]" value="{{ $existingSubmission->form_data['kolom_3_lengte'] ?? '' }}"  @if($readOnly) readonly @endif />
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>2.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_openingsrichting') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_opening][]" value="Horizontaal" {{ isset($existingSubmission->form_data['kolom_3_opening']) && in_array('Horizontaal', (array)$existingSubmission->form_data['kolom_3_opening']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="arrow">&rarr;</span> {{ __('frontend.pdf_forms.plisseegordijn.opt_horizontaal') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_opening][]" value="Verticaal" {{ isset($existingSubmission->form_data['kolom_3_opening']) && in_array('Verticaal', (array)$existingSubmission->form_data['kolom_3_opening']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="arrow">&darr;</span> {{ __('frontend.pdf_forms.plisseegordijn.opt_verticaal') }}</label
                        >
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>3.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_kleur_profiel') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_profiel_kleur][]" value="Antraciet" {{ isset($existingSubmission->form_data['kolom_3_profiel_kleur']) && in_array('Antraciet', (array)$existingSubmission->form_data['kolom_3_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box anthracite"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.antraciet') }}
                            <span class="ral-code">RAL 7016</span></label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_profiel_kleur][]" value="Creme" {{ isset($existingSubmission->form_data['kolom_3_profiel_kleur']) && in_array('Creme', (array)$existingSubmission->form_data['kolom_3_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box creme"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.creme') }}
                            <span class="ral-code">RAL 9001</span></label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_profiel_kleur][]" value="Zwart" {{ isset($existingSubmission->form_data['kolom_3_profiel_kleur']) && in_array('Zwart', (array)$existingSubmission->form_data['kolom_3_profiel_kleur']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box black"></span> {{ __('frontend.static.pages_pdf_forms_plisseegordijn.zwart') }}
                            <span class="ral-code">RAL 9005</span></label
                        >
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>4.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_profiel_breedte') }}
                        </div>
                        <label><input type="checkbox" name="form_data[kolom_3_profiel_breedte][]" value="Normaal" {{ isset($existingSubmission->form_data['kolom_3_profiel_breedte']) && in_array('Normaal', (array)$existingSubmission->form_data['kolom_3_profiel_breedte']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.plisseegordijn.opt_normaal') }}</label
                        ><label><input type="checkbox" name="form_data[kolom_3_profiel_breedte][]" value="Smal" {{ isset($existingSubmission->form_data['kolom_3_profiel_breedte']) && in_array('Smal', (array)$existingSubmission->form_data['kolom_3_profiel_breedte']) ? 'checked' : '' }}  @if($readOnly) disabled @endif /> {{ __('frontend.pdf_forms.plisseegordijn.opt_smal') }}</label>
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>5.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_kleur_gordijn') }}
                        </div>
                        <textarea
                            class="writeable-box"
                            placeholder="{{ __('frontend.pdf_forms.plisseegordijn.placeholder_schrijf') }}"
                            name="form_data[kolom_3_gordijn_kleur]"
                         @if($readOnly) readonly @endif>{{ $existingSubmission->form_data['kolom_3_gordijn_kleur'] ?? '' }}</textarea>
                    </div>
                    <div class="input-group">
                        <div class="section-title">
                            <span>6.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_verduistering') }}
                        </div>
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_verduistering][]" value="Hoge drempel" {{ isset($existingSubmission->form_data['kolom_3_verduistering']) && in_array('Hoge drempel', (array)$existingSubmission->form_data['kolom_3_verduistering']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box gray-drempel"></span> {{ __('frontend.pdf_forms.plisseegordijn.opt_hoge_drempel') }}</label
                        >
                        <label
                            ><input type="checkbox" name="form_data[kolom_3_verduistering][]" value="Lage drempel" {{ isset($existingSubmission->form_data['kolom_3_verduistering']) && in_array('Lage drempel', (array)$existingSubmission->form_data['kolom_3_verduistering']) ? 'checked' : '' }}  @if($readOnly) disabled @endif />
                            <span class="color-box black-drempel"></span> {{ __('frontend.pdf_forms.plisseegordijn.opt_lage_drempel') }}</label
                        >
                    </div>
                </div>
            </div>

            <div class="extra-full-width">
                <div class="section-title"><span>7.</span>{{ __('frontend.pdf_forms.plisseegordijn.section_extras') }}</div>
                <textarea
                    class="extra-textarea"
                    placeholder="{{ __('frontend.pdf_forms.plisseegordijn.placeholder_extras') }}"
                    name="form_data[extras]"
                 @if($readOnly) readonly @endif>{{ $existingSubmission->form_data['extras'] ?? '' }}</textarea>
            </div>

            @if(!$readOnly)
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="submit-btn">{{ __('frontend.pdf_forms.common.submit') }}</button>
            </div>
            @endif

            </form>

            <footer>
                <div class="doc-footer-brand">AZ <span>ALUMINIUM</span></div>
                <p>
                    WEB: AZALUMINIUM.COM &nbsp;||&nbsp; MAIL: INFO@AZALUMINIUM.COM &nbsp;||&nbsp; WHATSAPP:
                    +31642035804
                </p>
                <p>
                    BTW: NL005077604B83 &nbsp;||&nbsp; KVK: 94342814 &nbsp;||&nbsp; IBAN: NL52 INGB 58 3142
                    0107
                </p>
                <p class="address">{{ __('frontend.static.pages_pdf_forms_plisseegordijn.lupinestraat_3_9_6841gb_arnhem_nederla') }}</p>
            </footer>
        </div>
    </body>
</html>
