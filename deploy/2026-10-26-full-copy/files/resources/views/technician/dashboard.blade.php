@extends('layouts.technician')

@section('title', __('frontend.technician.dashboard.title'))

@push('styles')
<style>
    .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
    .stat-card { background: #fff; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,.04); display: flex; align-items: center; gap: 14px; transition: .35s; }
    .stat-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); transform: translateY(-2px); }
    .stat-card .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
    .stat-card .stat-icon.c1 { background: linear-gradient(135deg,#ecfeff,#cffafe); color: var(--t-accent); }
    .stat-card .stat-icon.c2 { background: linear-gradient(135deg,#f0fdf4,#d1fae5); color: var(--t-success); }
    .stat-card .stat-icon.c3 { background: linear-gradient(135deg,#fffbeb,#fef3c7); color: var(--t-warning); }
    .stat-card .stat-icon.c4 { background: linear-gradient(135deg,#fef2f2,#fecaca); color: var(--t-danger); }
    .stat-card .stat-content { display: flex; flex-direction: column; }
    .stat-card .stat-number { font-size: 24px; font-weight: 700; color: var(--t-primary); line-height: 1; }
    .stat-card .stat-label { font-size: 11px; color: #64748b; }
    .section-block { margin-bottom: 32px; }
    .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .section-title { font-size: 16px; font-weight: 600; color: var(--t-primary); margin: 0; display: flex; align-items: center; gap: 8px; }
    .section-title i { color: var(--t-accent); }
    .section-link { font-size: 12px; font-weight: 600; color: var(--t-accent); text-decoration: none; }
    .section-link i { font-size: 10px; }
    .schedule-timeline { display: flex; flex-direction: column; gap: 12px; }
    .st-item { display: flex; gap: 14px; align-items: flex-start; }
    .st-dot { width: 12px; height: 12px; border-radius: 50%; background: var(--t-accent); margin-top: 6px; flex-shrink: 0; }
    .st-dot.dot-warning { background: var(--t-warning); }
    .st-dot.dot-success { background: var(--t-success); }
    .st-card { background: #fff; border-radius: 14px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,.04); flex: 1; display: flex; align-items: center; gap: 16px; transition: .25s; }
    .st-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); }
    .st-time { font-size: 12px; font-weight: 700; color: var(--t-accent); background: var(--t-accent-light); padding: 4px 12px; border-radius: 6px; white-space: nowrap; }
    .st-info { flex: 1; }
    .st-info .st-project { font-size: 14px; font-weight: 600; color: var(--t-primary); display: block; }
    .st-info .st-meta { display: flex; gap: 14px; font-size: 11px; color: #64748b; margin-top: 2px; }
    .st-info .st-meta i { color: var(--t-accent); width: 12px; }
    .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 600; }
    .status-pill.in-progress { background: rgba(8,145,178,.12); color: var(--t-accent); }
    .status-pill.pending { background: rgba(245,158,11,.12); color: var(--t-warning); }
    .status-pill.completed { background: rgba(16,185,129,.12); color: var(--t-success); }
    .status-pill.cancelled { background: rgba(239,68,68,.12); color: var(--t-danger); }
    .projects-mini { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; }
    .project-mini-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.04); cursor: pointer; transition: all .35s cubic-bezier(.4,0,.2,1); }
    .project-mini-card:hover { box-shadow: 0 12px 48px rgba(0,0,0,.08); transform: translateY(-4px); }
    .project-mini-card .pm-header { height: 100px; display: flex; align-items: flex-end; padding: 12px; }
    .project-mini-card .pm-header i { font-size: 20px; color: #fff; background: rgba(0,0,0,.3); padding: 8px; border-radius: 8px; backdrop-filter: blur(4px); }
    .project-mini-card .pm-body { padding: 14px 16px 16px; }
    .project-mini-card .pm-body h4 { font-size: 14px; font-weight: 600; color: var(--t-primary); margin: 0 0 2px; }
    .project-mini-card .pm-body .pm-client { font-size: 11px; color: #64748b; margin: 0 0 10px; }
    .project-mini-card .pm-body .pm-progress { margin-bottom: 10px; }
    .project-mini-card .pm-body .pm-pbar { height: 4px; background: #e2e8f0; border-radius: 10px; overflow: hidden; }
    .project-mini-card .pm-body .pm-pbar .pm-pfill { height: 100%; border-radius: 10px; background: var(--t-accent); }
    .project-mini-card .pm-body .pm-plabel { display: flex; justify-content: space-between; font-size: 10px; color: #94a3b8; margin-top: 3px; }
    .project-mini-card .pm-body .pm-footer { display: flex; justify-content: space-between; align-items: center; }
    .project-mini-card .pm-body .pm-status { font-size: 10px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
    .project-mini-card .pm-body .pm-status.go { background: rgba(8,145,178,.12); color: var(--t-accent); }
    .project-mini-card .pm-body .pm-status.done { background: rgba(16,185,129,.12); color: var(--t-success); }
    .project-mini-card .pm-body .pm-days { font-size: 10px; color: #94a3b8; display: flex; align-items: center; gap: 4px; }
    .quick-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .quick-btn { padding: 12px 24px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; color: var(--t-primary); font-size: 13px; font-weight: 500; transition: .3s; display: flex; align-items: center; gap: 8px; }
    .quick-btn:hover { border-color: var(--t-accent); color: var(--t-accent); box-shadow: 0 4px 16px rgba(8,145,178,.1); }
    .quick-btn.qb-alt { background: var(--t-accent); color: #fff; border-color: var(--t-accent); }
    .quick-btn.qb-alt:hover { background: var(--t-accent-hover); }
    .quick-btn.qb-amber { background: var(--t-warning); color: #fff; border-color: var(--t-warning); }
    .quick-btn.qb-amber:hover { background: #d97706; }
    @media (max-width:992px) { .stats-row { grid-template-columns: repeat(2,1fr); } .projects-mini { grid-template-columns: 1fr; } }
    @media (max-width:576px) { .stats-row { grid-template-columns: 1fr; } .st-card { flex-wrap: wrap; } }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="ph-left">
            <h2>{{ __('frontend.technician.dashboard.welcome', ['name' => $user->name]) }}</h2>
            <p>{{ __('frontend.technician.dashboard.subtitle') }}</p>
        </div>
        <div class="ph-badge">
            <i class="fa-solid fa-calendar-day"></i>
            <span id="currentDate"></span>
        </div>
    </div>

    <section class="stats-row">
        <div class="stat-card">
            <div class="stat-icon c1"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="stat-content"><span class="stat-number">{{ $todayAppointments->count() }}</span><span class="stat-label">{{ __('frontend.technician.dashboard.today_appointments') }}</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon c2"><i class="fa-solid fa-hard-hat"></i></div>
            <div class="stat-content"><span class="stat-number">{{ $activeProjects->count() }}</span><span class="stat-label">{{ __('frontend.technician.dashboard.active_projects') }}</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon c3"><i class="fa-solid fa-list-check"></i></div>
            <div class="stat-content">            <span class="stat-number">{{ $pendingTasks }}</span><span class="stat-label">{{ __('frontend.technician.dashboard.pending_tasks') }}</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon c4"><i class="fa-solid fa-envelope"></i></div>
            <div class="stat-content"><span class="stat-number">{{ $unreadMessages }}</span><span class="stat-label">{{ __('frontend.technician.dashboard.unread_messages') }}</span></div>
        </div>
    </section>

    <section class="section-block">
        <div class="section-header">
            <h3 class="section-title"><i class="fa-solid fa-clock"></i> {{ __('frontend.technician.dashboard.today_schedule') }}</h3>
            <a href="{{ route('technician.appointments') }}" class="section-link">{{ __('frontend.technician.dashboard.view_all') }} <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="schedule-timeline">
            @forelse($todayAppointments as $appointment)
            @php
                $typeLabels = [
                    'survey' => __('frontend.technician.appointments.type_survey'),
                    'installation' => __('frontend.technician.appointments.type_installation'),
                    'inspection' => __('frontend.technician.appointments.type_inspection'),
                    'maintenance' => __('frontend.technician.appointments.type_maintenance'),
                    'measurement' => __('frontend.technician.appointments.type_measurement'),
                    'service' => __('frontend.technician.appointments.type_service'),
                ];
                $typeLabel = $typeLabels[$appointment->type] ?? ucfirst(str_replace('_', ' ', $appointment->type ?? 'appointment'));
            @endphp
            <div class="st-item">
                <div class="st-dot {{ $appointment->status === 'completed' ? 'dot-success' : ($appointment->status === 'pending' ? 'dot-warning' : '') }}"></div>
                <div class="st-card">
                    <div class="st-time">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('H:i') }}</div>
                    <div class="st-info">
                        <span class="st-project">{{ $typeLabel }}</span>
                        <div class="st-meta">
                            <span><i class="fa-solid fa-location-dot"></i> {{ $appointment->location ?? $appointment->customer?->address ?? 'N/A' }}</span>
                            <span><i class="fa-solid fa-user"></i> {{ $appointment->customer?->contact_name ?? $appointment->customer?->company_name ?? 'N/A' }}</span>
                            @if($appointment->order?->order_number)
                            <span><i class="fa-solid fa-hashtag"></i> {{ __('frontend.technician.appointments.order_reference') }}: {{ $appointment->order->order_number }}</span>
                            @endif
                        </div>
                        @if(($appointment->customer_message ?? '') !== '')
                        <div style="margin-top:6px;font-size:11px;color:var(--t-warning);background:#fff7ed;border:1px solid #ffedd5;border-radius:8px;padding:6px 10px;line-height:1.5;"><strong>{{ __('frontend.technician.appointments.team_message') }}:</strong> {{ $appointment->customer_message }}</div>
                        @endif
                    </div>
                    <div class="st-status"><span class="status-pill {{ $appointment->status === 'in_progress' ? 'in-progress' : $appointment->status }}">{{ ucfirst(str_replace('_', ' ', $appointment->status ?? 'pending')) }}</span></div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:40px 0;color:#94a3b8;"><i class="fa-solid fa-calendar-circle-plus" style="font-size:32px;display:block;margin-bottom:8px;"></i> {{ __('frontend.technician.dashboard.no_appointments') }}</div>
            @endforelse
        </div>
    </section>

    <section class="section-block">
        <div class="section-header">
            <h3 class="section-title"><i class="fa-solid fa-hard-hat"></i> {{ __('frontend.technician.dashboard.active_projects') }}</h3>
            <a href="{{ route('technician.projects') }}" class="section-link">{{ __('frontend.technician.dashboard.view_all') }} <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="projects-mini">
            @forelse($activeProjects as $project)
            <div class="project-mini-card" onclick="location.href='{{ route('technician.project-detail', ['id' => $project->id]) }}'">
                <div class="pm-header" style="background-image:url('{{ $project->cover_image ?: ($project->image ?: asset('front/images/hero.jfif')) }}');background-size:cover;background-position:center">
                    <i class="fa-solid fa-hard-hat"></i>
                </div>
                <div class="pm-body">
                    <h4>{{ $project->name }}</h4>
                    <p class="pm-client">{{ $project->customer?->contact_name ?? $project->customer?->company_name ?? 'N/A' }} &middot; {{ $project->location ?? $project->customer?->address ?? 'N/A' }}</p>
                    <div class="pm-progress">
                        <div class="pm-pbar"><div class="pm-pfill" style="width:{{ $project->progress ?? 0 }}%"></div></div>
                        <div class="pm-plabel">
                            <span>{{ $project->progress ?? 0 }}%</span>
                            <span>{{ $project->days_left ? $project->days_left.' days left' : ($project->status === 'completed' ? 'Completed' : 'N/A') }}</span>
                        </div>
                    </div>
                    <div class="pm-footer">
                        <span class="pm-status {{ $project->status === 'completed' ? 'done' : 'go' }}">{{ ucfirst(str_replace('_', ' ', $project->status ?? 'in_progress')) }}</span>
                        <span class="pm-days"><i class="fa-solid {{ $project->status === 'completed' ? 'fa-circle-check' : 'fa-clock' }}"></i> {{ $project->days_left ? $project->days_left.'d' : ($project->status === 'completed' ? 'Done' : '—') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:40px 0;color:#94a3b8;grid-column:1/-1;"><i class="fa-solid fa-hard-hat" style="font-size:32px;display:block;margin-bottom:8px;"></i> {{ __('frontend.technician.dashboard.no_active_projects') }}</div>
            @endforelse
        </div>
    </section>

    <section class="section-block">
        <div class="section-header">
            <h3 class="section-title"><i class="fa-solid fa-bolt"></i> {{ __('frontend.technician.dashboard.quick_actions') }}</h3>
        </div>
        <div class="quick-actions">
            <div class="quick-btn" onclick="openNewVisit()" style="cursor:pointer"><i class="fa-solid fa-play"></i> {{ __('frontend.technician.dashboard.start_visit') }}</div>
            <div class="quick-btn qb-alt" onclick="openProgressReport()" style="cursor:pointer"><i class="fa-solid fa-pen"></i> {{ __('frontend.technician.dashboard.submit_report') }}</div>
            <div class="quick-btn qb-amber" onclick="openContactAdmin()" style="cursor:pointer"><i class="fa-solid fa-headset"></i> {{ __('frontend.technician.dashboard.contact_admin') }}</div>
        </div>
    </section>
</div>

<footer class="t-footer">
    <div class="footer-inner">
        <div class="fi-copy"><i class="fa-solid fa-hard-hat"></i> &copy; {{ date('Y') }} AZ Aluminium. {{ __('frontend.footer.rights') }}</div>
        <div class="fi-links"><a href="{{ route('privacy-policy') }}">{{ __('frontend.nav.privacy') }}</a><span class="fi-dot"></span><a href="{{ route('terms') }}">{{ __('frontend.nav.terms') }}</a><span class="fi-dot"></span><a href="{{ route('contact') }}">{{ __('frontend.footer.support') }}</a></div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
    const now = new Date();
    const opts = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-GB', opts);

    const activeProjects = @json($activeProjects->values());

    function submitAction(url, data, successMsg) {
        fetch(url, { method: 'PATCH', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: JSON.stringify(data) })
        .then(r => r.json()).then(d => {
            if (d.success) Swal.fire({ icon: 'success', title: '{!! addslashes(__('frontend.portal.done')) !!}', text: d.message || successMsg, timer: 2000, showConfirmButton: false }).then(() => location.reload());
            else Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: d.message });
        }).catch(() => Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: '{{ __("frontend.common.network_error") }}' }));
    }

    function openNewVisit() {
        if (!activeProjects.length) {
            Swal.fire({ icon: 'info', title: '{!! addslashes(__('frontend.portal.no_active_projects')) !!}', text: '{!! addslashes(__('frontend.portal.no_active_projects_text')) !!}' });
            return;
        }
        const options = activeProjects.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
        Swal.fire({
            title: '{{ __("frontend.technician.dashboard.start_visit") }}',
            html: `<div style="text-align:left"><label style="display:block;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __("frontend.technician.dashboard.start_visit_modal.select_project") }}</label><select id="sv-project" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;outline:none;background:#fff;margin-bottom:12px;">${options}</select></div>`,
            confirmButtonText: '<i class="fa-solid fa-play"></i> Go to Project', confirmButtonColor: '#0891b2', showCancelButton: true, cancelButtonText: '{!! addslashes(__('frontend.portal.cancel')) !!}', cancelButtonColor: '#64748b'
        }).then(r => {
            if (r.isConfirmed) {
                const projectId = document.getElementById('sv-project').value;
                window.location.href = '{{ route('technician.project-detail', ['id' => '__ID__']) }}'.replace('__ID__', projectId);
            }
        });
    }

    function openProgressReport() {
        if (!activeProjects.length) {
            Swal.fire({ icon: 'info', title: '{!! addslashes(__('frontend.portal.no_active_projects')) !!}', text: '{!! addslashes(__('frontend.portal.no_active_projects_text')) !!}' });
            return;
        }
        const options = activeProjects.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
        Swal.fire({
            title: '{{ __("frontend.technician.dashboard.submit_report_modal.title") }}',
            html: `<div style="text-align:left"><label style="display:block;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __("frontend.technician.dashboard.submit_report_modal.project_id") }}</label><select id="pr-project" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;outline:none;background:#fff;margin-bottom:12px;">${options}</select><label style="display:block;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __("frontend.technician.dashboard.submit_report_modal.progress") }}</label><input type="range" id="pr-range" min="0" max="100" value="50" style="width:100%;margin-bottom:4px;" oninput="document.getElementById('pr-val').textContent=this.value+'%'"><div style="text-align:center;font-size:18px;font-weight:700;color:var(--t-accent);margin-bottom:12px;" id="pr-val">50%</div></div>`,
            confirmButtonText: '<i class="fa-solid fa-paper-plane"></i> {{ __("frontend.technician.dashboard.submit_report_modal.submit_report") }}', confirmButtonColor: '#0891b2', showCancelButton: true
        }).then(r => {
            if (r.isConfirmed) {
                const projectId = document.getElementById('pr-project').value;
                const progress = document.getElementById('pr-range').value;
                submitAction('{{ route('technician.projects.progress', ['project' => '__ID__']) }}'.replace('__ID__', projectId), { progress }, '{{ __("frontend.technician.dashboard.submit_report_success.message") }}');
            }
        });
    }

    function openContactAdmin() {
        Swal.fire({
            title: '{{ __("frontend.technician.dashboard.contact_admin_modal.title") }}',
            html: `<div style="text-align:left"><label style="display:block;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __("frontend.technician.dashboard.contact_admin_modal.subject") }}</label><input id="ca-subject" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;outline:none;background:#fff;margin-bottom:12px;" placeholder="{{ __("frontend.technician.dashboard.placeholders.subject") }}"><label style="display:block;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __("frontend.technician.dashboard.contact_admin_modal.message") }}</label><textarea id="ca-msg" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;resize:none;min-height:100px;outline:none;" placeholder="{{ __("frontend.technician.dashboard.placeholders.message") }}"></textarea></div>`,
            confirmButtonText: '<i class="fa-solid fa-paper-plane"></i> {{ __("frontend.technician.dashboard.contact_admin_modal.send_message") }}', confirmButtonColor: '#f59e0b', showCancelButton: true,
            preConfirm: () => {
                const s = document.getElementById('ca-subject').value.trim();
                const m = document.getElementById('ca-msg').value.trim();
                if (!s || !m) { Swal.showValidationMessage('{!! addslashes(__('frontend.portal.fill_all_fields')) !!}'); return false; }
                return { subject: s, message: m };
            }
        }).then(async r => {
            if (r.isConfirmed && r.value) {
                try {
                    const res = await fetch('{{ route('technician.messages.contact-admin') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify(r.value)
                    });
                    const j = await res.json();
                    if (j.success) {
                        Swal.fire({ icon: 'success', title: '{!! addslashes(__('frontend.portal.message_sent')) !!}', text: j.message, timer: 2000, showConfirmButton: false });
                    } else {
                        Swal.fire({ icon: 'error', title: '{!! addslashes(__('frontend.portal.error')) !!}', text: j.message });
                    }
                } catch(e) {
                    Swal.fire({ icon: 'error', title: '{!! addslashes(__('frontend.portal.error')) !!}', text: '{!! addslashes(__('frontend.portal.network_error')) !!}' });
                }
            }
        });
    }
</script>
@endpush
