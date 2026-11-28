@extends('layouts.vendor')

@section('title', __('frontend.vendor.profile.title'))

@push('styles')
<style>
  .section-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 32px 36px; margin-bottom: 24px; }
  .section-card h5 { font-weight: 700; color: var(--v-primary); font-size: 17px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
  .section-card h5 i { color: var(--v-accent); }

  .profile-cover {
    background: var(--v-sidebar-bg); border-radius: 18px; padding: 40px 36px;
    position: relative; overflow: hidden; margin-bottom: 24px;
  }
  .profile-cover::before {
    content: ''; position: absolute; top: -50%; right: -20%;
    width: 400px; height: 400px; border-radius: 50%;
    background: rgba(16,185,129,.08);
  }
  .profile-cover::after {
    content: ''; position: absolute; bottom: -30%; left: 10%;
    width: 250px; height: 250px; border-radius: 50%;
    background: rgba(16,185,129,.05);
  }
  .pc-content { display: flex; align-items: center; gap: 20px; position: relative; z-index: 1; }
  .pc-avatar {
    width: 72px; height: 72px; border-radius: 50%;
    background: var(--v-accent); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 26px; flex-shrink: 0;
    box-shadow: 0 4px 20px rgba(16,185,129,.3);
  }
  .pc-info { color: #fff; }
  .pc-info .pc-name { font-size: 22px; font-weight: 700; margin: 0; }
  .pc-info .pc-detail { font-size: 13px; color: #94a3b8; margin: 2px 0 0; display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
  .pc-info .pc-detail span { display: flex; align-items: center; gap: 5px; }
  .pc-info .pc-detail .pc-tier { background: rgba(16,185,129,.2); color: var(--v-accent); padding: 2px 12px; border-radius: 50px; font-size: 11px; font-weight: 600; }

  .form-custom {
    border-radius: 12px; border: 2px solid #e2e8f0; padding: 11px 16px;
    font-size: 13px; font-weight: 500; transition: .25s; outline: none;
    font-family: 'Poppins', sans-serif; width: 100%;
  }
  .form-custom:focus { border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,.1); }
  .form-custom-lg { padding: 13px 18px; font-size: 14px; }
  textarea.form-custom { resize: vertical; min-height: 80px; }
  label.form-label { font-size: 12px; font-weight: 600; color: var(--v-primary); margin-bottom: 5px; }

  .btn-emerald {
    background: var(--v-accent); color: #fff; border: none; padding: 11px 28px;
    border-radius: 12px; font-size: 13px; font-weight: 600; transition: .25s;
    font-family: 'Poppins', sans-serif; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-emerald:hover { background: var(--v-accent-hover); color: #fff; }
  .btn-outline-custom {
    background: transparent; color: var(--v-primary); border: 2px solid #e2e8f0;
    padding: 11px 28px; border-radius: 12px; font-size: 13px; font-weight: 600;
    transition: .25s; font-family: 'Poppins', sans-serif; cursor: pointer;
    display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-outline-custom:hover { border-color: var(--v-accent); color: var(--v-accent); }
  .btn-danger-outline {
    background: transparent; color: #ef4444; border: 2px solid #fecaca;
    padding: 11px 28px; border-radius: 12px; font-size: 13px; font-weight: 600;
    transition: .25s; font-family: 'Poppins', sans-serif; cursor: pointer;
    display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-danger-outline:hover { background: #fef2f2; border-color: #ef4444; }

  .toggle-wrap { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
  .toggle-wrap:last-child { border-bottom: none; }
  .toggle-wrap .toggle-label { font-size: 13px; font-weight: 500; color: var(--v-primary); }
  .toggle-wrap .toggle-desc { font-size: 11px; color: #94a3b8; margin: 0; }
  .toggle-switch { position: relative; width: 48px; height: 26px; flex-shrink: 0; }
  .toggle-switch input { opacity: 0; width: 0; height: 0; }
  .toggle-switch .slider {
    position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
    background: #cbd5e1; border-radius: 26px; transition: .3s;
  }
  .toggle-switch .slider::before {
    content: ''; position: absolute; height: 20px; width: 20px;
    left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: .3s;
  }
  .toggle-switch input:checked + .slider { background: var(--v-accent); }
  .toggle-switch input:checked + .slider::before { transform: translateX(22px); }

  .security-grid { display: flex; gap: 12px; flex-wrap: wrap; }
  .security-grid .btn-emerald, .security-grid .btn-outline-custom { flex: 1; justify-content: center; min-width: 160px; }

  @media (max-width: 576px) {
    .section-card { padding: 20px 18px; }
    .profile-cover { padding: 24px 20px; }
    .pc-content { flex-direction: column; text-align: center; }
    .pc-info .pc-detail { justify-content: center; }
    .security-grid { flex-direction: column; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.vendor.profile.title') }}</h2>
        <p>{{ __('frontend.vendor.profile.subtitle') }}</p>
    </div>

    @php
        $initials = strtoupper(substr($supplier->company_name, 0, 2));
        $vendorUser = auth()->user() ?? \App\Models\User::where('email', $supplier->email)->first();
        $prefs = ($vendorUser?->notification_preferences ?? [])['vendor'] ?? [];
    @endphp

    <div class="profile-cover">
        <div class="pc-content">
            <div class="pc-avatar">{{ $initials }}</div>
            <div class="pc-info">
                <h3 class="pc-name">{{ $supplier->company_name }}</h3>
                <div class="pc-detail">
                    <span><i class="fa-solid fa-calendar"></i> {{ __('frontend.vendor.profile.member_since', ['date' => $supplier->created_at->format('M Y')]) }}</span>
                    <span class="pc-tier"><i class="fa-solid fa-crown"></i> {{ __('frontend.vendor.profile.premium_vendor') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <h5><i class="fa-solid fa-building"></i> {{ __('frontend.vendor.profile.business_info') }}</h5>
        <form id="bizForm" onsubmit="saveBiz(event)">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.company_name') }}</label><input type="text" name="company_name" class="form-custom" value="{{ $supplier->company_name }}" required /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.contact_person') }}</label><input type="text" name="contact_name" class="form-custom" value="{{ $supplier->contact_name }}" /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.email') }}</label><input type="email" name="email" class="form-custom" value="{{ $supplier->email }}" required /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.phone') }}</label><input type="text" name="phone" class="form-custom" value="{{ $supplier->phone }}" /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.website') }}</label><input type="text" name="website" class="form-custom" value="{{ $supplier->website }}" placeholder="https://example.com" /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.vat_number') }}</label><input type="text" name="vat_number" class="form-custom" value="{{ $supplier->vat_number }}" /></div>
            </div>
            <div class="mt-3"><button type="submit" class="btn-emerald"><i class="fa-solid fa-floppy-disk"></i> {{ __('frontend.vendor.profile.save_changes') }}</button></div>
        </form>
    </div>

    <div class="section-card">
        <h5><i class="fa-solid fa-location-dot"></i> {{ __('frontend.vendor.profile.contact_address') }}</h5>
        <form id="addressForm" onsubmit="saveAddress(event)">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.street') }}</label><input type="text" name="address" class="form-custom" value="{{ $supplier->address }}" /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.city') }}</label><input type="text" name="city" class="form-custom" value="{{ $supplier->city }}" /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.country') }}</label><input type="text" name="country" class="form-custom" value="{{ $supplier->country }}" /></div>
                <div class="col-md-6"><label class="form-label">{{ __('frontend.vendor.profile.postal_code') }}</label><input type="text" name="postal_code" class="form-custom" value="{{ $supplier->postal_code ?? '' }}" /></div>
            </div>
            <div class="mt-3"><button type="submit" class="btn-emerald"><i class="fa-solid fa-floppy-disk"></i> {{ __('frontend.vendor.profile.save_changes') }}</button></div>
        </form>
    </div>

    <div class="section-card">
        <h5><i class="fa-solid fa-lock"></i> {{ __('frontend.vendor.profile.login_security') }}</h5>
        <form id="passwordForm" onsubmit="updatePassword(event)">
            <div class="row g-3 mb-3">
                <div class="col-md-4"><label class="form-label">{{ __('frontend.vendor.profile.current_password') }}</label><input type="password" name="current_password" class="form-custom" required autocomplete="current-password" placeholder="{{ __('frontend.vendor.profile.current_password_placeholder') }}" /></div>
                <div class="col-md-4"><label class="form-label">{{ __('frontend.vendor.profile.new_password') }}</label><input type="password" name="password" class="form-custom" required minlength="8" autocomplete="new-password" placeholder="{{ __('frontend.vendor.profile.new_password_placeholder') }}" /></div>
                <div class="col-md-4"><label class="form-label">{{ __('frontend.vendor.profile.confirm_password') }}</label><input type="password" name="password_confirmation" class="form-custom" required minlength="8" autocomplete="new-password" placeholder="{{ __('frontend.vendor.profile.confirm_password_placeholder') }}" /></div>
            </div>
            <div class="security-grid">
                <button type="submit" class="btn-emerald"><i class="fa-solid fa-key"></i> {{ __('frontend.vendor.profile.update_password') }}</button>
            </div>
        </form>
    </div>

    <div class="section-card">
        <h5><i class="fa-solid fa-bell"></i> {{ __('frontend.vendor.profile.notification_preferences') }}</h5>
        <div>
            <div class="toggle-wrap">
                <div><div class="toggle-label">{{ __('frontend.vendor.profile.email_notifications') }}</div><div class="toggle-desc">{{ __('frontend.vendor.profile.email_notifications_desc') }}</div></div>
                <label class="toggle-switch"><input type="checkbox" data-pref="email" onchange="savePreferences()" @checked($prefs['email'] ?? true) /><span class="slider"></span></label>
            </div>
            <div class="toggle-wrap">
                <div><div class="toggle-label">{{ __('frontend.vendor.profile.sms_alerts') }}</div><div class="toggle-desc">{{ __('frontend.vendor.profile.sms_alerts_desc') }}</div></div>
                <label class="toggle-switch"><input type="checkbox" data-pref="sms" onchange="savePreferences()" @checked($prefs['sms'] ?? false) /><span class="slider"></span></label>
            </div>
            <div class="toggle-wrap">
                <div><div class="toggle-label">{{ __('frontend.vendor.profile.quote_alerts') }}</div><div class="toggle-desc">{{ __('frontend.vendor.profile.quote_alerts_desc') }}</div></div>
                <label class="toggle-switch"><input type="checkbox" data-pref="quotes" onchange="savePreferences()" @checked($prefs['quotes'] ?? true) /><span class="slider"></span></label>
            </div>
            <div class="toggle-wrap">
                <div><div class="toggle-label">{{ __('frontend.vendor.profile.order_updates') }}</div><div class="toggle-desc">{{ __('frontend.vendor.profile.order_updates_desc') }}</div></div>
                <label class="toggle-switch"><input type="checkbox" data-pref="orders" onchange="savePreferences()" @checked($prefs['orders'] ?? true) /><span class="slider"></span></label>
            </div>
            <div class="toggle-wrap">
                <div><div class="toggle-label">{{ __('frontend.vendor.profile.weekly_summary') }}</div><div class="toggle-desc">{{ __('frontend.vendor.profile.weekly_summary_desc') }}</div></div>
                <label class="toggle-switch"><input type="checkbox" data-pref="weekly" onchange="savePreferences()" @checked($prefs['weekly'] ?? false) /><span class="slider"></span></label>
            </div>
        </div>
    </div>

    <div class="section-card">
        <h5><i class="fa-solid fa-user-gear"></i> {{ __('frontend.vendor.profile.account') }}</h5>
        <div class="d-flex gap-3 flex-wrap">
            <button class="btn-outline-custom" onclick="downloadData()"><i class="fa-solid fa-download"></i> {{ __('frontend.vendor.profile.download_data') }}</button>
            <button class="btn-danger-outline" onclick="deleteAccount()"><i class="fa-solid fa-trash-can"></i> {{ __('frontend.vendor.profile.delete_account') }}</button>
        </div>
    </div>
</div>

<footer class="v-footer">
    <span>&copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</span>
    <span>{{ __('frontend.layout.vendor_portal') }} <i class="fa-solid fa-circle" style="font-size:6px;color:var(--v-accent);margin:0 6px;"></i> Powered by AZ Platform</span>
</footer>
@endsection

@push('scripts')
<script>
    const csrf = '{{ csrf_token() }}';
    // Sends JSON and shows the server's message (validation errors included).
    function vendorRequest(url, method, data) {
        return fetch(url, {
            method, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(data),
        }).then(async r => {
            const d = await r.json().catch(() => ({}));
            const message = d.errors ? Object.values(d.errors).flat().join('\n') : (d.message || '');
            return { ok: r.ok && d.success !== false, message };
        }).then(res => {
            Swal.fire({ title: res.ok ? @json(__('frontend.vendor.profile.saved_title')) : @json(__('frontend.common.error')), text: res.message, icon: res.ok ? 'success' : 'error', timer: res.ok ? 1600 : undefined, showConfirmButton: !res.ok });
            return res.ok;
        }).catch(() => { Swal.fire({ icon: 'error', title: @json(__('frontend.common.error')), text: @json(__('frontend.common.network_error')) }); return false; });
    }
    const formData = (id) => Object.fromEntries(new FormData(document.getElementById(id)).entries());

    function saveBiz(e) { e.preventDefault(); vendorRequest('{{ route('vendor.profile.update') }}', 'PUT', formData('bizForm')); }
    function saveAddress(e) { e.preventDefault(); vendorRequest('{{ route('vendor.profile.update') }}', 'PUT', formData('addressForm')); }
    function updatePassword(e) {
        e.preventDefault();
        vendorRequest('{{ route('vendor.profile.password') }}', 'PUT', formData('passwordForm')).then(ok => { if (ok) document.getElementById('passwordForm').reset(); });
    }
    function savePreferences() {
        const data = {};
        document.querySelectorAll('[data-pref]').forEach(el => data[el.dataset.pref] = el.checked);
        vendorRequest('{{ route('vendor.profile.preferences') }}', 'PUT', data);
    }
    function downloadData() { window.location.href = '{{ route('vendor.profile.export') }}'; }
    function deleteAccount() {
        Swal.fire({
            title: @json(__('frontend.vendor.profile.delete_confirm_title')),
            text: @json(__('frontend.vendor.profile.delete_confirm_text')),
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#64748b',
            confirmButtonText: @json(__('frontend.vendor.profile.yes_delete')), cancelButtonText: @json(__('frontend.vendor.profile.cancel'))
        }).then(r => { if (r.isConfirmed) vendorRequest('{{ route('vendor.profile.delete-request') }}', 'POST', {}); });
    }
</script>
@endpush
