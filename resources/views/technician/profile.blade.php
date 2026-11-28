@extends('layouts.technician')

@section('title', __('frontend.technician.profile.title'))

@push('styles')
<style>
    .st-layout { display: grid; grid-template-columns: 300px 1fr; gap: 28px; align-items: start; }
    .st-sidecard { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
    .st-sidecard .st-cover { height: 80px; background: linear-gradient(135deg,var(--t-sidebar-bg),#1a2a4a); position: relative; }
    .st-sidecard .st-cover .st-avatar-wrap { position: absolute; bottom: -36px; left: 50%; transform: translateX(-50%); }
    .st-sidecard .st-cover .st-avatar-wrap .st-avatar { width: 80px; height: 80px; border-radius: 50%; border: 4px solid #fff; background: linear-gradient(135deg,var(--t-accent),#06b6d4); display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 700; color: #fff; box-shadow: 0 4px 16px rgba(8,145,178,.2); }
    .st-sidecard .st-cover .st-avatar-wrap .st-edit { position: absolute; bottom: 2px; right: 2px; width: 28px; height: 28px; border-radius: 50%; background: var(--t-accent); color: #fff; border: 3px solid #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; transition: .2s; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
    .st-sidecard .st-cover .st-avatar-wrap .st-edit:hover { background: var(--t-accent-hover); transform: scale(1.1); }
    .st-sidecard .st-info { padding: 48px 24px 24px; text-align: center; }
    .st-sidecard .st-info h3 { font-size: 18px; font-weight: 700; color: var(--t-primary); margin: 0; }
    .st-sidecard .st-info .st-role { font-size: 12px; color: #64748b; margin: 2px 0 16px; }
    .st-sidecard .st-info .st-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 18px; border-radius: 20px; font-size: 12px; font-weight: 600; background: #d1fae5; color: #059669; }
    .st-sidecard .st-info .st-badge i { font-size: 8px; }
    .st-sidecard .st-divider { height: 1px; background: #f1f5f9; margin: 0 24px; }
    .st-sidecard .st-numbers { display: flex; justify-content: center; gap: 28px; padding: 20px 24px; }
    .st-sidecard .st-numbers div { text-align: center; }
    .st-sidecard .st-numbers .num { display: block; font-size: 20px; font-weight: 700; color: var(--t-primary); }
    .st-sidecard .st-numbers .lbl { font-size: 10px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; }
    .st-main { display: flex; flex-direction: column; gap: 24px; }
    .st-card { background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.04); transition: .25s; }
    .st-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); }
    .st-card .st-card-header { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; }
    .st-card .st-card-header i { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg,var(--t-accent-light),#cffafe); color: var(--t-accent); display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .st-card .st-card-header h4 { font-size: 15px; font-weight: 600; color: var(--t-primary); margin: 0; }
    .st-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .st-field { display: flex; flex-direction: column; gap: 4px; }
    .st-field label { font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: .5px; }
    .st-field input, .st-field select { padding: 11px 14px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-family: inherit; transition: .25s; outline: none; background: #fff; color: var(--t-primary); }
    .st-field input:focus, .st-field select:focus { border-color: var(--t-accent); box-shadow: 0 0 0 3px rgba(8,145,178,.1); }
    .st-field input:disabled { background: #f8fafc; color: #94a3b8; }
    .st-field .st-hint { font-size: 11px; color: #94a3b8; }
    .st-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
    .st-btn { padding: 11px 28px; border-radius: 10px; border: none; font-weight: 600; font-size: 13px; cursor: pointer; transition: .3s; display: flex; align-items: center; gap: 6px; }
    .st-btn.primary { background: linear-gradient(135deg,var(--t-accent),#06b6d4); color: #fff; box-shadow: 0 3px 10px rgba(8,145,178,.2); }
    .st-btn.primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(8,145,178,.3); }
    .st-btn.ghost { background: transparent; color: #64748b; border: 1.5px solid #e2e8f0; }
    .st-btn.ghost:hover { border-color: var(--t-accent); color: var(--t-accent); }
    .st-checklist { display: flex; flex-direction: column; gap: 10px; }
    .st-check { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 12px; background: #f8fafc; transition: .2s; cursor: pointer; }
    .st-check:hover { background: var(--t-accent-light); }
    .st-check input[type="checkbox"] { width: 18px; height: 18px; accent-color: var(--t-accent); cursor: pointer; }
    .st-check label { font-size: 13px; color: var(--t-primary); cursor: pointer; flex: 1; }
    .st-token { display: flex; align-items: center; gap: 10px; padding: 14px 18px; background: #f8fafc; border-radius: 12px; border: 1px dashed #d1d9e6; font-family:'Courier New',monospace; font-size: 13px; }
    .st-token .st-token-val { flex:1; overflow:hidden; text-overflow:ellipsis; color: var(--t-primary); }
    .st-token .st-token-btn { padding: 6px 16px; border-radius: 8px; border: none; background: var(--t-accent); color: #fff; font-size: 11px; font-weight: 600; cursor: pointer; transition: .2s; display: flex; align-items: center; gap: 4px; }
    .st-token .st-token-btn:hover { background: var(--t-accent-hover); }
    .st-token .st-token-btn.alt { background: #64748b; }
    .st-token .st-token-btn.alt:hover { background: #475569; }
    @media (max-width:992px) { .st-layout { grid-template-columns: 1fr; } .st-sidecard { max-width: 360px; margin: 0 auto; } }
    @media (max-width:576px) { .st-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="ph-left">
            <h2>{{ __('frontend.technician.profile.title') }}</h2>
            <p>{{ __('frontend.technician.profile.subtitle') }}</p>
        </div>
        <div class="ph-badge"><i class="fa-solid fa-user-check"></i> {{ __('frontend.static.technician_profile.profile_active') }}</div>
    </div>

    @php
        $words = explode(' ', $user->name);
        $initials = strtoupper(($words[0][0] ?? '') . ($words[1][0] ?? ''));
    @endphp

    <div class="st-layout">
        <div class="st-sidecard">
            <div class="st-cover">
                <div class="st-avatar-wrap">
                    <div class="st-avatar">{{ $initials ?: '?' }}</div>
                    <div class="st-edit" onclick="Swal.fire({title:'{{ __('frontend.technician.profile.change_photo') }}',text:'{{ __('frontend.technician.profile.upload_coming_soon') }}',icon:'info',confirmButtonColor:'#0891b2'})"><i class="fa-solid fa-camera"></i></div>
                </div>
            </div>
            <div class="st-info">
                <h3>{{ $user->name }}</h3>
                <p class="st-role">{{ $user->getRoleNames()->first() ?? __('frontend.technician.profile.role') }} &middot; {{ $user->department ?? __('frontend.technician.profile.specialization') }}</p>
                <span class="st-badge"><i class="fa-solid fa-circle"></i> {{ __('frontend.technician.profile.available') }}</span>
            </div>
            <div class="st-divider"></div>
            <div class="st-numbers">
                <div><span class="num">{{ $user->projects_count ?? $stats['projects'] ?? '0' }}</span><span class="lbl">{{ __('frontend.technician.profile.projects') }}</span></div>
                <div><span class="num">{{ $user->satisfaction ?? $stats['satisfaction'] ?? '98%' }}</span><span class="lbl">{{ __('frontend.technician.profile.satisfaction') }}</span></div>
                <div><span class="num">{{ $user->certifications_count ?? $stats['certs'] ?? '0' }}</span><span class="lbl">{{ __('frontend.technician.profile.certs') }}</span></div>
            </div>
        </div>

        <div class="st-main">
            <div class="st-card">
                <div class="st-card-header"><i class="fa-solid fa-user-pen"></i><h4>{{ __('frontend.technician.profile.personal_info.title') }}</h4></div>
                <div class="st-grid">
                    <div class="st-field"><label>{{ __('frontend.technician.profile.personal_info.name') }}</label><input type="text" id="prof_name" value="{{ $user->name }}" /></div>
                    <div class="st-field"><label>{{ __('frontend.technician.profile.personal_info.email') }}</label><input type="email" id="prof_email" value="{{ $user->email }}" /></div>
                    <div class="st-field"><label>{{ __('frontend.technician.profile.personal_info.phone') }}</label><input type="tel" id="prof_phone" value="{{ $user->phone ?? '' }}" placeholder="+31 6 1234 5678" /></div>
                    <div class="st-field"><label>{{ __('frontend.technician.profile.personal_info.employee_id') }}</label><input type="text" value="{{ $user->employee_id ?: ('TECH-' . str_pad($user->id, 3, '0', STR_PAD_LEFT)) }}" disabled /></div>
                    <div class="st-field"><label>{{ __('frontend.technician.profile.personal_info.department') }}</label><input type="text" id="prof_department" value="{{ $user->department ?? __('frontend.portal.installation_maintenance') }}" /></div>
                    <div class="st-field"><label>{{ __('frontend.technician.profile.personal_info.vehicle_plate') }}</label><input type="text" id="prof_plate" value="{{ $user->vehicle_plate ?? '' }}" placeholder="AZ-202-TC" /></div>
                </div>
                <div class="st-actions">
                    <button class="st-btn primary" onclick="saveProfile()"><i class="fa-solid fa-floppy-disk"></i> {{ __('frontend.technician.profile.personal_info.save') }}</button>
                </div>
            </div>

            @php
                $prefs = is_array($user->notification_preferences) ? $user->notification_preferences : (json_decode($user->notification_preferences, true) ?: []);
            @endphp
            <div class="st-card">
                <div class="st-card-header"><i class="fa-solid fa-bell"></i><h4>{{ __('frontend.technician.profile.notification_preferences.title') }}</h4></div>
                <div class="st-checklist">
                    <label class="st-check"><input type="checkbox" id="pref_appointments" {{ ($prefs['appointments'] ?? true) ? 'checked' : '' }} /><span>{{ __('frontend.technician.profile.notification_preferences.appointments') }}</span></label>
                    <label class="st-check"><input type="checkbox" id="pref_schedule" {{ ($prefs['schedule_changes'] ?? true) ? 'checked' : '' }} /><span>{{ __('frontend.technician.profile.notification_preferences.schedule_changes') }}</span></label>
                    <label class="st-check"><input type="checkbox" id="pref_projects" {{ ($prefs['project_updates'] ?? true) ? 'checked' : '' }} /><span>{{ __('frontend.technician.profile.notification_preferences.project_updates') }}</span></label>
                    <label class="st-check"><input type="checkbox" id="pref_admin" {{ ($prefs['admin_messages'] ?? true) ? 'checked' : '' }} /><span>{{ __('frontend.technician.profile.notification_preferences.admin_messages') }}</span></label>
                    <label class="st-check"><input type="checkbox" id="pref_weather" {{ ($prefs['weather_alerts'] ?? true) ? 'checked' : '' }} /><span>{{ __('frontend.technician.profile.notification_preferences.weather_alerts') }}</span></label>
                </div>
                <div class="st-actions">
                    <button class="st-btn primary" onclick="saveNotifications()"><i class="fa-solid fa-floppy-disk"></i> {{ __('frontend.technician.profile.notification_preferences.save') }}</button>
                </div>
            </div>

            <div class="st-card">
                <div class="st-card-header"><i class="fa-solid fa-lock"></i><h4>{{ __('frontend.technician.profile.security.title') }}</h4></div>
                <div class="st-grid">
                    <div class="st-field"><label>{{ __('frontend.technician.profile.security.current_password') }}</label><input type="password" id="cur_password" placeholder="••••••••" /></div>
                    <div class="st-field"><label>{{ __('frontend.technician.profile.security.new_password') }}</label><input type="password" id="new_password" placeholder="{{ __('frontend.technician.profile.security.placeholder_new') }}" /></div>
                    <div class="st-field" style="grid-column:1/-1"><label>{{ __('frontend.technician.profile.security.confirm_password') }}</label><input type="password" id="new_password_confirmation" placeholder="{{ __('frontend.technician.profile.security.placeholder_confirm') }}" /></div>
                </div>
                <div class="st-actions">
                    <button class="st-btn primary" onclick="updatePassword()"><i class="fa-solid fa-key"></i> {{ __('frontend.technician.profile.security.update') }}</button>
                </div>
            </div>

            <div class="st-card">
                <div class="st-card-header"><i class="fa-solid fa-mobile-screen"></i><h4>{{ __('frontend.technician.profile.access_token.title') }}</h4></div>
                <p style="font-size:13px;color:#64748b;margin:0 0 14px;">{{ __('frontend.technician.profile.access_token.description') }}</p>
                <div class="st-token">
                    <span class="st-token-val" id="apiTokenVal">{{ $user->api_token ?? ('az_tech_' . strtolower(str_replace(' ', '_', $user->name)) . '_' . substr(md5($user->email), 0, 24)) }}</span>
                    <button class="st-token-btn" onclick="navigator.clipboard.writeText(document.getElementById('apiTokenVal').textContent);Swal.fire({title:'{{ __('frontend.technician.profile.copied_title') }}',text:'{{ __('frontend.technician.profile.copied_message') }}',icon:'success',timer:1500,showConfirmButton:false})"><i class="fa-solid fa-copy"></i> {{ __('frontend.technician.profile.access_token.copy') }}</button>
                    <button class="st-token-btn alt" onclick="regenerateToken()"><i class="fa-solid fa-rotate"></i> {{ __('frontend.technician.profile.access_token.new') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="t-footer">
    <div class="footer-inner">
        <div class="fi-copy"><i class="fa-solid fa-hard-hat"></i> &copy; {{ date('Y') }} AZ Aluminium</div>
        <div class="fi-links"><a href="{{ route('privacy-policy') }}">{{ __('frontend.nav.privacy') }}</a><span class="fi-dot"></span><a href="{{ route('terms') }}">{{ __('frontend.nav.terms') }}</a><span class="fi-dot"></span><a href="{{ route('contact') }}">{{ __('frontend.footer.support') }}</a></div>
    </div>
</footer>

<script>
  function saveProfile() {
    const data = {
      name: document.getElementById('prof_name')?.value || '',
      email: document.getElementById('prof_email')?.value || '',
      phone: document.getElementById('prof_phone')?.value || '',
      department: document.getElementById('prof_department')?.value || '',
      vehicle_plate: document.getElementById('prof_plate')?.value || '',
    };
    fetch('{{ route('technician.profile.update') }}', {
      method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: JSON.stringify(data)
    }).then(r => r.json()).then(d => {
      if (d.success) Swal.fire({ title:'{!! addslashes(__('frontend.portal.saved')) !!}', text: d.message || 'Profile updated successfully.', icon:'success', confirmButtonColor:'#0891b2' });
      else Swal.fire({ title:'{!! addslashes(__('frontend.portal.error')) !!}', text: d.message || 'Failed to update profile.', icon:'error', confirmButtonColor:'#0891b2' });
    }).catch(() => Swal.fire({ title:'{!! addslashes(__('frontend.portal.error')) !!}', text:'{{ __("frontend.common.network_error") }}', icon:'error', confirmButtonColor:'#0891b2' }));
  }

  function saveNotifications() {
    const data = {
      appointments: document.getElementById('pref_appointments').checked,
      schedule_changes: document.getElementById('pref_schedule').checked,
      project_updates: document.getElementById('pref_projects').checked,
      admin_messages: document.getElementById('pref_admin').checked,
      weather_alerts: document.getElementById('pref_weather').checked,
    };
    fetch('{{ route('technician.profile.notifications') }}', {
      method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: JSON.stringify(data)
    }).then(r => r.json()).then(d => {
      if (d.success) Swal.fire({ title:'{!! addslashes(__('frontend.portal.saved')) !!}', text: d.message, icon:'success', timer: 1500, showConfirmButton: false });
      else Swal.fire({ title:'{!! addslashes(__('frontend.portal.error')) !!}', text: d.message, icon:'error' });
    }).catch(() => Swal.fire({ title:'{!! addslashes(__('frontend.portal.error')) !!}', text:'{{ __("frontend.common.network_error") }}', icon:'error' }));
  }

  function updatePassword() {
    const cur = document.getElementById('cur_password').value;
    const np = document.getElementById('new_password').value;
    const conf = document.getElementById('new_password_confirmation').value;
    if (!cur || !np || !conf) {
      Swal.fire({ icon: 'warning', title: '{!! addslashes(__('frontend.portal.fill_password_fields')) !!}' });
      return;
    }
    if (np !== conf) {
      Swal.fire({ icon: 'error', title: '{!! addslashes(__('frontend.portal.passwords_do_not_match')) !!}' });
      return;
    }
    fetch('{{ route('technician.profile.password') }}', {
      method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: JSON.stringify({ current_password: cur, new_password: np, new_password_confirmation: conf })
    }).then(r => r.json()).then(d => {
      if (d.success) {
        document.getElementById('cur_password').value = '';
        document.getElementById('new_password').value = '';
        document.getElementById('new_password_confirmation').value = '';
        Swal.fire({ icon: 'success', title: 'Updated', text: d.message, timer: 2000, showConfirmButton: false });
      } else {
        Swal.fire({ icon: 'error', title: '{!! addslashes(__('frontend.portal.error')) !!}', text: d.message });
      }
    }).catch(() => Swal.fire({ icon: 'error', title: '{!! addslashes(__('frontend.portal.error')) !!}', text: 'Network error.' }));
  }

  function regenerateToken() {
    fetch('{{ route('technician.profile.token') }}', {
      method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    }).then(r => r.json()).then(d => {
      if (d.success) {
        document.getElementById('apiTokenVal').textContent = d.token;
        Swal.fire({ icon: 'success', title: 'Token Generated', text: d.message, timer: 1500, showConfirmButton: false });
      }
    }).catch(() => Swal.fire({ icon: 'error', title: '{!! addslashes(__('frontend.portal.error')) !!}', text: 'Network error.' }));
  }
</script>
@endsection
