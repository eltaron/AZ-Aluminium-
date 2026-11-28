@extends('layouts.customer')

@section('title', __('frontend.customer.profile.title'))

@push('styles')
<style>
    :root { --sidebar-w: 280px; }
    .profile-hero {
        background: linear-gradient(135deg, var(--primary-blue) 0%, #1e3a8a 100%);
        border-radius: 20px; padding: 40px 36px; position: relative; overflow: hidden;
    }
    .profile-hero::before {
        content: ""; position: absolute; inset: 0;
        background-image: radial-gradient(circle at 80% 20%, rgba(255,107,0,0.12) 0%, transparent 50%),
            radial-gradient(circle at 20% 80%, rgba(255,255,255,0.04) 0%, transparent 50%);
        pointer-events: none;
    }
    .profile-hero .ph-row { display: flex; align-items: center; gap: 24px; position: relative; z-index: 1; flex-wrap: wrap; }
    .profile-hero .ph-avatar { width: 90px; height: 90px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 34px; font-weight: 700; color: var(--primary-blue); flex-shrink: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
    .profile-hero .ph-info { flex: 1; }
    .profile-hero .ph-info h3 { font-weight: 700; color: #fff; margin: 0; font-size: 24px; }
    .profile-hero .ph-info p { color: rgba(255,255,255,0.75); margin: 2px 0 0; font-size: 14px; }
    .profile-hero .ph-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .profile-hero .ph-actions button {
        padding: 10px 22px; border-radius: 12px; font-weight: 500; font-size: 13px;
        border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1);
        color: #fff; transition: .3s; display: flex; align-items: center; gap: 8px;
    }
    .profile-hero .ph-actions button:hover { background: rgba(255,255,255,0.2); }
    .tabs-nav {
        display: flex; gap: 4px; background: #fff; border: 1px solid #e2e8f0;
        border-radius: 16px; padding: 6px; overflow-x: auto; margin-bottom: 24px;
    }
    .tabs-nav::-webkit-scrollbar { height: 0; }
    .tabs-nav .tab-btn {
        padding: 12px 22px; border-radius: 12px; border: none; background: transparent;
        font-size: 13px; font-weight: 500; color: #64748b; cursor: pointer;
        transition: .25s; display: flex; align-items: center; gap: 8px; white-space: nowrap;
    }
    .tabs-nav .tab-btn:hover { background: #f1f5f9; color: var(--primary-blue); }
    .tabs-nav .tab-btn.active { background: var(--primary-blue); color: #fff; box-shadow: 0 4px 12px rgba(10,25,41,0.15); }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
    .section-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 32px 36px; }
    .section-card .sc-title { font-size: 16px; font-weight: 600; color: var(--primary-blue); margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
    .section-card .sc-title i { font-size: 18px; }
    .form-label { font-weight: 500; color: var(--primary-blue); font-size: 13px; margin-bottom: 6px; }
    .form-control, .form-select { border-radius: 12px; padding: 12px 16px; border: 2px solid #e2e8f0; font-size: 14px; transition: .3s; }
    .form-control:focus, .form-select:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
    .form-control-plaintext { font-size: 14px; color: var(--primary-blue); font-weight: 500; padding: 12px 0; }
    .btn-primary-solid { padding: 12px 32px; border-radius: 12px; background: var(--primary-blue); color: #fff; font-weight: 600; font-size: 14px; border: none; transition: .3s; }
    .btn-primary-solid:hover { background: #15304a; transform: translateY(-2px); }
    .btn-outline-primary { padding: 12px 32px; border-radius: 12px; background: transparent; color: var(--primary-blue); border: 2px solid var(--primary-blue); font-weight: 600; font-size: 14px; transition: .3s; }
    .btn-outline-primary:hover { background: var(--primary-blue); color: #fff; }
    .btn-danger-ghost { padding: 12px 32px; border-radius: 12px; background: transparent; color: #e53e3e; border: 2px solid #f8d7da; font-weight: 600; font-size: 14px; transition: .3s; }
    .btn-danger-ghost:hover { background: #fef2f2; }
    .toggle-switch { position: relative; display: inline-block; width: 46px; height: 26px; flex-shrink: 0; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; }
    .toggle-switch .slider { position: absolute; cursor: pointer; inset: 0; background: #e2e8f0; border-radius: 26px; transition: .3s; }
    .toggle-switch .slider::before { content: ""; position: absolute; height: 20px; width: 20px; left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: .3s; }
    .toggle-switch input:checked + .slider { background: var(--primary-blue); }
    .toggle-switch input:checked + .slider::before { transform: translateX(20px); }
    .notif-row { display: flex; justify-content: space-between; align-items: center; padding: 18px 0; border-bottom: 1px solid #f1f5f9; gap: 16px; }
    .notif-row:last-child { border-bottom: none; padding-bottom: 0; }
    .notif-row .nr-info h6 { font-size: 14px; font-weight: 600; color: var(--primary-blue); margin: 0 0 2px; }
    .notif-row .nr-info p { font-size: 13px; color: #64748b; margin: 0; }
    .addr-card {
        display: flex; justify-content: space-between; align-items: flex-start;
        padding: 20px 0; border-bottom: 1px solid #f1f5f9; gap: 16px;
    }
    .addr-card:last-of-type { border-bottom: none; padding-bottom: 0; }
    .addr-card .ac-info h6 { font-size: 14px; font-weight: 600; color: var(--primary-blue); margin: 0 0 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .addr-card .ac-info h6 .ac-badge { font-size: 9px; padding: 3px 10px; border-radius: 50px; background: var(--primary-blue); color: #fff; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
    .addr-card .ac-info p { font-size: 13px; color: #64748b; margin: 0; line-height: 1.7; }
    .addr-card .ac-actions { display: flex; gap: 6px; flex-shrink: 0; }
    .addr-card .ac-actions button { padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; border: none; transition: .2s; }
    .addr-card .ac-actions .btn-edit { background: #eef2f7; color: var(--primary-blue); }
    .addr-card .ac-actions .btn-edit:hover { background: #e2e8f0; }
    .addr-card .ac-actions .btn-del { background: #fef2f2; color: #e53e3e; }
    .addr-card .ac-actions .btn-del:hover { background: #f8d7da; }
    @media (max-width: 576px) {
        .profile-hero { padding: 30px 24px; }
        .profile-hero .ph-row { flex-direction: column; text-align: center; }
        .section-card { padding: 24px; }
    }
</style>
@endpush

@php
    $nameParts = explode(' ', $customer->contact_name, 2);
    $firstName = $nameParts[0] ?? '';
    $lastName = $nameParts[1] ?? '';
    $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName ?? '', 0, 1));
    $memberSince = $customer->created_at ? $customer->created_at->format('Y') : date('Y');
@endphp

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.customer.profile.title') }}</h2>
        <p>{{ __('frontend.customer.profile.subtitle') }}</p>
    </div>

    <div class="profile-hero mb-4">
        <div class="ph-row">
            @php $avatarUrl = $customer->avatar ? asset('storage/' . $customer->avatar) : null; @endphp
            <div class="ph-avatar" id="phAvatar" @if($avatarUrl) style="background-image:url('{{ $avatarUrl }}');background-size:cover;background-position:center;" @endif>{{ $avatarUrl ? '' : ($initials ?: 'U') }}</div>
            <div class="ph-info">
                <h3>{{ $customer->contact_name }}</h3>
                <p>{{ $customer->company_name ? $customer->company_name . ' • ' : '' }}{{ __('frontend.customer.profile.member_since', ['year' => $memberSince]) }}</p>
            </div>
            <div class="ph-actions">
                <button type="button" id="btnChangePhoto"><i class="fa-solid fa-camera"></i> {{ __('frontend.customer.profile.change_photo') }}</button>
                <input type="file" id="avatarInput" accept="image/*" style="display:none;" />
                <button type="button" id="btnViewPublic"><i class="fa-solid fa-eye"></i> {{ __('frontend.customer.profile.view_public') }}</button>
            </div>
        </div>
    </div>

    <div class="tabs-nav" id="tabsNav">
        <button class="tab-btn active" data-tab="profile"><i class="fa-solid fa-user"></i> {{ __('frontend.customer.profile.tab_profile') }}</button>
        <button class="tab-btn" data-tab="security"><i class="fa-solid fa-lock"></i> {{ __('frontend.customer.profile.tab_security') }}</button>
        <button class="tab-btn" data-tab="addresses"><i class="fa-solid fa-location-dot"></i> {{ __('frontend.customer.profile.tab_addresses') }}</button>
        <button class="tab-btn" data-tab="notifications"><i class="fa-solid fa-bell"></i> {{ __('frontend.customer.profile.tab_notifications') }}</button>
        <button class="tab-btn" data-tab="account"><i class="fa-solid fa-circle-exclamation"></i> {{ __('frontend.customer.profile.tab_account') }}</button>
    </div>

    <div class="tab-panel active" id="tab-profile">
        <div class="section-card">
            <div class="sc-title"><i class="fa-solid fa-user" style="color:var(--cta-orange);"></i> {{ __('frontend.customer.profile.personal_info') }}</div>
            <form onsubmit="return saveProfile(event)">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('frontend.customer.profile.first_name') }}</label>
                        <input type="text" id="profFirstName" class="form-control" value="{{ $firstName }}" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('frontend.customer.profile.last_name') }}</label>
                        <input type="text" id="profLastName" class="form-control" value="{{ $lastName }}" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('frontend.customer.profile.email') }}</label>
                        <input type="email" id="profEmail" class="form-control" value="{{ $customer->email }}" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('frontend.customer.profile.phone') }}</label>
                        <input type="tel" id="profPhone" class="form-control" value="{{ $customer->phone ?? $customer->mobile ?? '' }}" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('frontend.customer.profile.company') }}</label>
                        <input type="text" id="profCompany" class="form-control" value="{{ $customer->company_name ?? '' }}" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('frontend.customer.profile.preferred_language') }}</label>
                        <select id="profLang" class="form-select">
                            <option value="nl" {{ in_array($customer->language ?? app()->getLocale(), ['nl', 'Dutch']) ? 'selected' : '' }}>{{ __('frontend.static.customer_profile.nederlands_dutch') }}</option>
                            <option value="en" {{ in_array($customer->language ?? app()->getLocale(), ['en', 'English']) ? 'selected' : '' }}>English</option>
                            <option value="ar" {{ in_array($customer->language ?? app()->getLocale(), ['ar', 'Arabic']) ? 'selected' : '' }}>{{ __('frontend.static.customer_profile.arabic') }}</option>
                            <option value="de" {{ in_array($customer->language ?? app()->getLocale(), ['de', 'German']) ? 'selected' : '' }}>{{ __('frontend.static.customer_profile.deutsch_german') }}</option>
                            <option value="fr" {{ in_array($customer->language ?? app()->getLocale(), ['fr', 'French']) ? 'selected' : '' }}>{{ __('frontend.static.customer_profile.fran_ais_french') }}</option>
                            <option value="tr" {{ in_array($customer->language ?? app()->getLocale(), ['tr', 'Turkish']) ? 'selected' : '' }}>{{ __('frontend.static.customer_profile.t_rk_e_turkish') }}</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn-primary-solid"><i class="fa-solid fa-floppy-disk me-2"></i> {{ __('frontend.customer.profile.save_changes') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="tab-panel" id="tab-security">
        <div class="section-card">
            <div class="sc-title"><i class="fa-solid fa-lock" style="color:var(--cta-orange);"></i> {{ __('frontend.customer.profile.change_password') }}</div>
            <form onsubmit="return changePassword(event)">
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('frontend.customer.profile.current_password') }}</label>
                        <input type="password" id="curPass" class="form-control" placeholder="{{ __('frontend.customer.profile.current_password_placeholder') }}" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('frontend.customer.profile.new_password') }}</label>
                        <input type="password" id="newPass" class="form-control" placeholder="{{ __('frontend.customer.profile.new_password_placeholder') }}" required minlength="8" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('frontend.customer.profile.confirm_password') }}</label>
                        <input type="password" id="confPass" class="form-control" placeholder="{{ __('frontend.customer.profile.confirm_password_placeholder') }}" required minlength="8" />
                    </div>
                </div>
                <div class="mt-4 d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn-primary-solid"><i class="fa-solid fa-key me-2"></i> {{ __('frontend.customer.profile.update_password') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="tab-panel" id="tab-addresses">
        <div class="section-card">
            <div class="sc-title"><i class="fa-solid fa-location-dot" style="color:var(--cta-orange);"></i> {{ __('frontend.customer.profile.my_addresses') }} <button class="btn-outline-primary" style="padding:6px 18px;font-size:12px;margin-left:auto;" onclick="editPrimaryAddress()"><i class="fa-solid fa-pen-to-square me-1"></i> {{ __('frontend.customer.profile.edit_address') }}</button></div>
            <div id="addressesContainer">
                <div class="addr-card">
                    <div class="ac-info">
                        <h6>{{ __('frontend.customer.profile.primary_address') }} <span class="ac-badge">{{ __('frontend.customer.profile.default') }}</span></h6>
                        <p id="dispAddress">{{ $customer->address ?? 'N/A' }}<br /><span id="dispCity">{{ $customer->city ?? '' }}</span>{{ $customer->city && $customer->postal_code ? ', ' : '' }}<span id="dispZip">{{ $customer->postal_code ?? '' }}</span><br /><span id="dispCountry">{{ $customer->country ?? 'Netherlands' }}</span></p>
                    </div>
                    <div class="ac-actions">
                        <button class="btn-edit" onclick="editPrimaryAddress()"><i class="fa-solid fa-pen-to-square me-1"></i> {{ __('frontend.customer.profile.edit') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $notifPrefs = $customer->notes['notification_preferences'] ?? [
            'email_notif' => true,
            'sms_notif' => true,
            'quote_expiry' => true,
            'promo_notif' => false,
        ];
    @endphp

    <div class="tab-panel" id="tab-notifications">
        <div class="section-card">
            <div class="sc-title"><i class="fa-solid fa-bell" style="color:var(--cta-orange);"></i> {{ __('frontend.customer.profile.notification_prefs') }}</div>
            <div class="notif-row">
                <div class="nr-info">
                    <h6>{{ __('frontend.customer.profile.email_notif') }}</h6>
                    <p>{{ __('frontend.customer.profile.email_notif_desc') }}</p>
                </div>
                <label class="toggle-switch"><input type="checkbox" id="prefEmail" {{ ($notifPrefs['email_notif'] ?? true) ? 'checked' : '' }} onchange="saveNotifPrefs()" /><span class="slider"></span></label>
            </div>
            <div class="notif-row">
                <div class="nr-info">
                    <h6>{{ __('frontend.customer.profile.sms_notif') }}</h6>
                    <p>{{ __('frontend.customer.profile.sms_notif_desc') }}</p>
                </div>
                <label class="toggle-switch"><input type="checkbox" id="prefSms" {{ ($notifPrefs['sms_notif'] ?? true) ? 'checked' : '' }} onchange="saveNotifPrefs()" /><span class="slider"></span></label>
            </div>
            <div class="notif-row">
                <div class="nr-info">
                    <h6>{{ __('frontend.customer.profile.quote_expiry') }}</h6>
                    <p>{{ __('frontend.customer.profile.quote_expiry_desc') }}</p>
                </div>
                <label class="toggle-switch"><input type="checkbox" id="prefQuote" {{ ($notifPrefs['quote_expiry'] ?? true) ? 'checked' : '' }} onchange="saveNotifPrefs()" /><span class="slider"></span></label>
            </div>
            <div class="notif-row">
                <div class="nr-info">
                    <h6>{{ __('frontend.customer.profile.promo_notif') }}</h6>
                    <p>{{ __('frontend.customer.profile.promo_notif_desc') }}</p>
                </div>
                <label class="toggle-switch"><input type="checkbox" id="prefPromo" {{ ($notifPrefs['promo_notif'] ?? false) ? 'checked' : '' }} onchange="saveNotifPrefs()" /><span class="slider"></span></label>
            </div>
        </div>
    </div>

    <div class="tab-panel" id="tab-account">
        <div class="section-card">
            <div class="sc-title"><i class="fa-solid fa-circle-exclamation" style="color:var(--cta-orange);"></i> {{ __('frontend.customer.profile.account_actions') }}</div>
            <div class="row g-4">
                <div class="col-md-12">
                    <div style="background:#fef2f2;border-radius:16px;padding:24px;border:1px solid #fee2e2;">
                        <h6 style="font-weight:600;color:#e53e3e;margin-bottom:8px;"><i class="fa-solid fa-circle-xmark me-2" style="color:#e53e3e;"></i> {{ __('frontend.customer.profile.delete_account') }}</h6>
                        <p style="font-size:13px;color:#64748b;margin-bottom:16px;">{{ __('frontend.customer.profile.delete_account_desc') }}</p>
                        <button class="btn-danger-ghost" style="width:100%;max-width:300px;" onclick="deleteAccount()"><i class="fa-solid fa-circle-xmark me-2"></i> {{ __('frontend.customer.profile.delete_my_account') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>
@endsection

@push('scripts')
<script>
    (function () {
        const btnChangePhoto = document.getElementById('btnChangePhoto');
        const avatarInput = document.getElementById('avatarInput');
        const phAvatar = document.getElementById('phAvatar');
        const btnViewPublic = document.getElementById('btnViewPublic');

        if (btnChangePhoto && avatarInput) {
            btnChangePhoto.addEventListener('click', () => avatarInput.click());
            avatarInput.addEventListener('change', async function () {
                const file = this.files[0];
                if (!file) return;
                const fd = new FormData();
                fd.append('avatar', file);
                try {
                    const r = await fetch('{{ route('customer.profile.avatar') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: fd });
                    const j = await r.json();
                    if (j.success && j.avatar) {
                        if (phAvatar) {
                            phAvatar.textContent = '';
                            phAvatar.style.backgroundImage = "url('" + j.avatar + "')";
                            phAvatar.style.backgroundSize = 'cover';
                            phAvatar.style.backgroundPosition = 'center';
                        }
                        Swal.fire({ title: @json(__('frontend.customer.profile.photo_updated')), text: @json(__('frontend.customer.profile.photo_updated_desc')), icon: 'success', timer: 1500, showConfirmButton: false });
                    } else {
                        Swal.fire({ title: @json(__('frontend.customer.error')), text: j.message || @json(__('frontend.customer.profile.error_saving')), icon: 'error' });
                    }
                } catch (e) {
                    Swal.fire({ title: @json(__('frontend.customer.error')), text: @json(__('frontend.customer.profile.connection_error')), icon: 'error' });
                }
                this.value = '';
            });
        }

        if (btnViewPublic) {
            btnViewPublic.addEventListener('click', () => Swal.fire({ title: @json(__('frontend.customer.profile.profile_view')), text: @json(__('frontend.customer.profile.profile_view_desc')), icon: 'info', confirmButtonColor: 'var(--primary-blue)' }));
        }
    })();

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + this.dataset.tab).classList.add('active');
        });
    });

    async function saveProfile(e) {
        e.preventDefault();
        const d = {
            contact_name: document.getElementById('profFirstName').value.trim() + ' ' + document.getElementById('profLastName').value.trim(),
            email: document.getElementById('profEmail').value.trim(),
            phone: document.getElementById('profPhone').value.trim(),
            company_name: document.getElementById('profCompany').value.trim(),
            language: document.getElementById('profLang').value,
        };
        try {
            const r = await fetch('{{ route('customer.profile.update') }}', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(d)
            });
            const j = await r.json();
            if (j.success) {
                Swal.fire({ title: '{{ __('frontend.customer.profile.profile_saved') }}', text: j.message, icon: 'success', timer: 1800, showConfirmButton: false });
            } else {
                Swal.fire({ title: '{{ __('frontend.customer.error') }}', text: j.message || '{{ __('frontend.customer.profile.error_saving') }}', icon: 'error' });
            }
        } catch(e) {
            Swal.fire({ title: '{{ __('frontend.customer.error') }}', text: '{{ __('frontend.customer.profile.connection_error') }}', icon: 'error' });
        }
        return false;
    }

    async function changePassword(e) {
        e.preventDefault();
        const cur = document.getElementById('curPass').value;
        const n = document.getElementById('newPass').value;
        const c = document.getElementById('confPass').value;
        if (n !== c) {
            Swal.fire({ title: '{!! addslashes(__('frontend.portal.error')) !!}', text: '{!! addslashes(__('frontend.portal.password_mismatch')) !!}', icon: 'warning' });
            return false;
        }
        try {
            const r = await fetch('{{ route('customer.profile.password') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ current_password: cur, new_password: n, new_password_confirmation: c })
            });
            const j = await r.json();
            if (j.success) {
                document.getElementById('curPass').value = '';
                document.getElementById('newPass').value = '';
                document.getElementById('confPass').value = '';
                Swal.fire({ title: '{!! addslashes(__('frontend.portal.success')) !!}', text: j.message, icon: 'success', timer: 2000, showConfirmButton: false });
            } else {
                Swal.fire({ title: '{!! addslashes(__('frontend.portal.error')) !!}', text: j.message || 'Failed to update password.', icon: 'error' });
            }
        } catch(e) {
            Swal.fire({ title: '{!! addslashes(__('frontend.portal.error')) !!}', text: '{!! addslashes(__('frontend.portal.network_error')) !!}', icon: 'error' });
        }
        return false;
    }

    async function saveNotifPrefs() {
        const d = {
            email_notif: document.getElementById('prefEmail').checked,
            sms_notif: document.getElementById('prefSms').checked,
            quote_expiry: document.getElementById('prefQuote').checked,
            promo_notif: document.getElementById('prefPromo').checked,
        };
        try {
            await fetch('{{ route('customer.profile.notifications') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(d)
            });
        } catch(e) {}
    }

    function editPrimaryAddress() {
        Swal.fire({
            title: '{{ __('frontend.customer.profile.update_address') }}',
            html: `<div class="d-flex flex-column gap-3" style="text-align:left;">
                <input class="form-control" id="swAStreet" placeholder="{{ __('frontend.customer.profile.add_address_street_placeholder') }}" value="{{ $customer->address ?? '' }}" />
                <div class="d-flex gap-2">
                    <input class="form-control" id="swACity" placeholder="{{ __('frontend.customer.profile.add_address_city_placeholder') }}" style="flex:2;" value="{{ $customer->city ?? '' }}" />
                    <input class="form-control" id="swAZip" placeholder="{{ __('frontend.customer.profile.add_address_zip_placeholder') }}" style="flex:1;" value="{{ $customer->postal_code ?? '' }}" />
                </div>
                <input class="form-control" id="swACountry" placeholder="{{ __('frontend.customer.profile.add_address_country_placeholder') }}" value="{{ $customer->country ?? 'Netherlands' }}" />
            </div>`,
            showCancelButton: true, confirmButtonColor: 'var(--primary-blue)', cancelButtonColor: '#64748b',
            confirmButtonText: '{{ __('frontend.customer.profile.save_address') }}',
            cancelButtonText: '{{ __('frontend.customer.cancel') }}',
            preConfirm: () => {
                const street = document.getElementById('swAStreet').value.trim();
                const city = document.getElementById('swACity').value.trim();
                const zip = document.getElementById('swAZip').value.trim();
                const country = document.getElementById('swACountry').value.trim();
                if (!street) { Swal.showValidationMessage('{{ __('frontend.customer.profile.street_required') }}'); return false; }
                return { address: street, city, postal_code: zip, country };
            }
        }).then(async r => {
            if (r.isConfirmed && r.value) {
                const a = r.value;
                try {
                    const res = await fetch('{{ route('customer.profile.update') }}', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            contact_name: '{{ $customer->contact_name }}',
                            email: '{{ $customer->email }}',
                            address: a.address,
                            city: a.city,
                            postal_code: a.postal_code,
                            country: a.country,
                        })
                    });
                    const j = await res.json();
                    if (j.success) {
                        document.getElementById('dispAddress').innerHTML = `${a.address}<br />${a.city ? a.city + ', ' : ''}${a.postal_code || ''}<br />${a.country || 'Netherlands'}`;
                        Swal.fire({ title: '{{ __('frontend.customer.profile.saved') }}', text: '{{ __('frontend.customer.profile.address_updated') }}', icon: 'success', timer: 1500, showConfirmButton: false });
                    }
                } catch(e) {
                    Swal.fire({ title: '{{ __('frontend.customer.error') }}', text: '{{ __('frontend.customer.profile.failed_save_address') }}', icon: 'error' });
                }
            }
        });
    }

    function deleteAccount() {
        Swal.fire({
            title: '{{ __('frontend.customer.profile.delete_confirm_title') }}',
            text: '{{ __('frontend.customer.profile.delete_confirm_text') }}',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#e53e3e', cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-circle-xmark me-1"></i> {{ __('frontend.customer.profile.delete_my_account') }}',
            cancelButtonText: '{{ __('frontend.customer.cancel') }}',
        }).then(async r => {
            if (r.isConfirmed) {
                try {
                    const res = await fetch('{{ route('customer.profile.delete-account') }}', {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                    });
                    const j = await res.json();
                    if (j.success) {
                        Swal.fire({ title: '{{ __('frontend.customer.profile.account_deleted') }}', text: '{{ __('frontend.customer.profile.account_deleted_desc') }}', icon: 'info' }).then(() => {
                            window.location.href = '{{ route('home') }}';
                        });
                    }
                } catch(e) {
                    Swal.fire({ title: '{{ __('frontend.customer.error') }}', text: '{{ __('frontend.customer.profile.failed_request') }}', icon: 'error' });
                }
            }
        });
    }
</script>
@endpush
