@extends('layouts.technician')

@section('title', __('frontend.technician.appointments.title'))

@push('styles')
<style>
    .apt-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
    .apt-stat { background: #fff; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,.04); display: flex; align-items: center; gap: 14px; transition: .35s; }
    .apt-stat:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); transform: translateY(-2px); }
    .apt-stat .as-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
    .apt-stat .as-icon.c1 { background: linear-gradient(135deg,#ecfeff,#cffafe); color: var(--t-accent); }
    .apt-stat .as-icon.c2 { background: linear-gradient(135deg,#f0fdf4,#d1fae5); color: var(--t-success); }
    .apt-stat .as-icon.c3 { background: linear-gradient(135deg,#fffbeb,#fef3c7); color: var(--t-warning); }
    .apt-stat .as-icon.c4 { background: linear-gradient(135deg,#fef2f2,#fecaca); color: var(--t-danger); }
    .apt-stat .as-num { font-size: 24px; font-weight: 700; color: var(--t-primary); line-height: 1; }
    .apt-stat .as-lbl { font-size: 11px; color: #64748b; }
    .apt-filters { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
    .apt-filters .af-btn { padding: 9px 20px; border-radius: 20px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: .3s; background: #f1f5f9; color: #64748b; display: flex; align-items: center; gap: 6px; }
    .apt-filters .af-btn i { font-size: 13px; }
    .apt-filters .af-btn:hover { background: #e2e8f0; }
    .apt-filters .af-btn.active { background: linear-gradient(135deg,var(--t-accent),#06b6d4); color: #fff; box-shadow: 0 3px 10px rgba(8,145,178,.25); }
    .apt-list { display: flex; flex-direction: column; gap: 14px; }
    .apt-card { display: flex; align-items: center; gap: 20px; background: #fff; border-radius: 18px; padding: 18px 22px; box-shadow: 0 1px 3px rgba(0,0,0,.04); transition: all .35s cubic-bezier(.4,0,.2,1); position: relative; overflow: hidden; }
    .apt-card::before { content: ''; position: absolute; left: 0; top: 12px; bottom: 12px; width: 4px; border-radius: 0 4px 4px 0; }
    .apt-card.go::before { background: var(--t-accent); box-shadow: 0 0 12px rgba(8,145,178,.3); }
    .apt-card.warn::before { background: var(--t-warning); }
    .apt-card.done::before { background: var(--t-success); }
    .apt-card.wait::before { background: var(--t-blue); }
    .apt-card.cancel::before { background: var(--t-danger); }
    .apt-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,.07); transform: translateY(-3px); }
    .apt-card .ac-date { display: flex; flex-direction: column; align-items: center; min-width: 60px; padding: 10px 6px; background: #f8fafc; border-radius: 12px; }
    .apt-card .ac-date .ac-day { font-size: 24px; font-weight: 700; color: var(--t-primary); line-height: 1; }
    .apt-card .ac-date .ac-month { font-size: 10px; color: #94a3b8; text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }
    .apt-card .ac-date .ac-dow { font-size: 10px; color: var(--t-accent); font-weight: 600; margin-top: 2px; }
    .apt-card .ac-body { flex: 1; min-width: 0; }
    .apt-card .ac-body .ac-top { display: flex; align-items: center; gap: 10px; margin-bottom: 2px; flex-wrap: wrap; }
    .apt-card .ac-body .ac-top .ac-time { padding: 3px 12px; border-radius: 6px; background: var(--t-accent-light); color: var(--t-accent); font-weight: 700; font-size: 12px; }
    .apt-card .ac-body .ac-top .ac-project { font-weight: 600; font-size: 15px; color: var(--t-primary); }
    .apt-card .ac-body .ac-meta { display: flex; gap: 18px; font-size: 12px; color: #64748b; margin-top: 4px; flex-wrap: wrap; }
    .apt-card .ac-body .ac-meta i { color: var(--t-accent); width: 14px; font-size: 10px; }
    .apt-card .ac-body .ac-meta span { display: flex; align-items: center; gap: 4px; }
    .apt-card .ac-actions { display: flex; gap: 8px; flex-shrink: 0; }
    .apt-card .ac-detail { margin-top: 10px; display: flex; flex-direction: column; gap: 6px; }
    .apt-card .ac-detail .ac-note { display: flex; gap: 8px; align-items: flex-start; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 10px; padding: 8px 12px; font-size: 12px; color: #64748b; line-height: 1.55; }
    .apt-card .ac-detail .ac-note i { color: var(--t-accent); margin-top: 3px; flex-shrink: 0; }
    .apt-card .ac-detail .ac-note.team { background: #fff7ed; border-color: #ffedd5; }
    .apt-card .ac-detail .ac-note.team i { color: var(--t-warning); }
    .apt-card .status-pill { padding: 3px 12px; border-radius: 20px; font-size: 10px; font-weight: 600; }
    .apt-card .status-pill.scheduled { background: rgba(8,145,178,.12); color: var(--t-accent); }
    .apt-card .status-pill.requested, .apt-card .status-pill.pending { background: rgba(245,158,11,.12); color: var(--t-warning); }
    .apt-card .status-pill.in_progress { background: rgba(59,130,246,.12); color: var(--t-blue); }
    .apt-card .status-pill.go { background: rgba(8,145,178,.12); color: var(--t-accent); }
    .apt-card .status-pill.completed { background: rgba(16,185,129,.12); color: var(--t-success); }
    .apt-card .status-pill.cancelled { background: rgba(239,68,68,.12); color: var(--t-danger); }
    .apt-card .ac-actions .ac-btn { padding: 9px 18px; border-radius: 10px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: .3s; display: flex; align-items: center; gap: 6px; }
    .apt-card .ac-actions .ac-btn.primary { background: linear-gradient(135deg,var(--t-accent),#06b6d4); color: #fff; box-shadow: 0 3px 10px rgba(8,145,178,.2); }
    .apt-card .ac-actions .ac-btn.primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(8,145,178,.3); }
    .apt-card .ac-actions .ac-btn.ghost { background: transparent; color: #64748b; border: 1.5px solid #e2e8f0; }
    .apt-card .ac-actions .ac-btn.ghost:hover { border-color: var(--t-accent); color: var(--t-accent); background: var(--t-accent-light); }
    .week-section { background: #fff; border-radius: 18px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
    .week-section .ws-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .week-section .ws-header h3 { font-size: 16px; font-weight: 600; color: var(--t-primary); margin: 0; display: flex; align-items: center; gap: 8px; }
    .week-section .ws-header h3 i { color: var(--t-accent); }
    .week-section .ws-header .ws-nav { display: flex; gap: 4px; }
    .week-section .ws-header .ws-nav button { width: 34px; height: 34px; border-radius: 10px; border: none; background: #f1f5f9; color: #64748b; cursor: pointer; transition: .2s; display: flex; align-items: center; justify-content: center; }
    .week-section .ws-header .ws-nav button:hover { background: var(--t-accent); color: #fff; }
    .week-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: 8px; }
    .week-grid .wg-day { text-align: center; padding: 12px 4px; border-radius: 12px; transition: .25s; cursor: pointer; }
    .week-grid .wg-day:hover { background: #f8fafc; }
    .week-grid .wg-day.today { background: var(--t-accent-light); border: 2px solid var(--t-accent); }
    .week-grid .wg-day .wg-dow { font-size: 11px; color: #94a3b8; font-weight: 500; }
    .week-grid .wg-day .wg-num { font-size: 20px; font-weight: 700; color: var(--t-primary); margin: 2px 0; }
    .week-grid .wg-day .wg-dots { display: flex; justify-content: center; gap: 3px; min-height: 8px; }
    .week-grid .wg-day .wg-dots span { width: 6px; height: 6px; border-radius: 50%; }
    .week-grid .wg-day .wg-dots span.go { background: var(--t-accent); }
    .week-grid .wg-day .wg-dots span.warn { background: var(--t-warning); }
    .week-grid .wg-day .wg-dots span.done { background: var(--t-success); }
    .week-grid .wg-day .wg-dots span.cancel { background: var(--t-danger); }
    @media (max-width:992px) { .apt-stats { grid-template-columns: repeat(2,1fr); } .apt-card { flex-wrap: wrap; } .apt-card .ac-actions { width: 100%; justify-content: flex-end; padding-top: 10px; border-top: 1px solid #f1f5f9; } }
    @media (max-width:768px) { .week-grid { grid-template-columns: repeat(4,1fr); } .week-grid .wg-day:nth-child(n+5) { display: none; } }
    @media (max-width:576px) { .apt-stats { grid-template-columns: 1fr; } .apt-card { flex-direction: column; align-items: flex-start; } .apt-card .ac-date { flex-direction: row; gap: 8px; min-width: auto; width: 100%; justify-content: flex-start; } .apt-card .ac-actions { flex-direction: column; } .apt-card .ac-actions .ac-btn { width: 100%; justify-content: center; } }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="ph-left">
            <h2>{{ __('frontend.static.technician_appointments.my_schedule') }}</h2>
            <p>{{ __('frontend.technician.appointments.subtitle') }}</p>
        </div>
        <div class="ph-badge"><i class="fa-solid fa-calendar"></i> <span id="aptDate"></span></div>
    </div>

    <div class="apt-stats">
        <div class="apt-stat">
            <div class="as-icon c1"><i class="fa-solid fa-calendar-check"></i></div>
            <div><span class="as-num">{{ $appointments->where('scheduled_at', '>=', now()->startOfDay())->where('scheduled_at', '<=', now()->endOfDay())->count() }}</span><br><span class="as-lbl">{{ __('frontend.technician.appointments.today') }}</span></div>
        </div>
        <div class="apt-stat">
            <div class="as-icon c2"><i class="fa-solid fa-check"></i></div>
            <div><span class="as-num">{{ $appointments->where('status', 'completed')->count() }}</span><br><span class="as-lbl">{{ __('frontend.technician.appointments.completed') }}</span></div>
        </div>
        <div class="apt-stat">
            <div class="as-icon c3"><i class="fa-solid fa-clock"></i></div>
            <div><span class="as-num">{{ $appointments->where('status', 'pending')->count() + $appointments->where('status', 'scheduled')->count() }}</span><br><span class="as-lbl">{{ __('frontend.technician.appointments.pending') }}</span></div>
        </div>
        <div class="apt-stat">
            <div class="as-icon c4"><i class="fa-solid fa-ban"></i></div>
            <div><span class="as-num">{{ $appointments->where('status', 'cancelled')->count() }}</span><br><span class="as-lbl">{{ __('frontend.technician.appointments.cancelled') }}</span></div>
        </div>
    </div>

    <div class="apt-filters">
        <button class="af-btn active" data-filter="all" onclick="setFilter(this,'all')"><i class="fa-solid fa-list"></i> {{ __('frontend.technician.appointments.all') }}</button>
        <button class="af-btn" data-filter="today" onclick="setFilter(this,'today')"><i class="fa-solid fa-sun"></i> {{ __('frontend.technician.appointments.today') }}</button>
        <button class="af-btn" data-filter="week" onclick="setFilter(this,'week')"><i class="fa-solid fa-calendar"></i> {{ __('frontend.technician.appointments.this_week') }}</button>
        <button class="af-btn" data-filter="pending" onclick="setFilter(this,'pending')"><i class="fa-solid fa-clock"></i> {{ __('frontend.technician.appointments.pending') }}</button>
    </div>

    <div class="apt-list">
        @forelse($appointments as $appointment)
        @php
            $date = \Carbon\Carbon::parse($appointment->scheduled_at);
            $cardClass = match($appointment->status) {
                'in_progress' => 'go',
                'pending' => 'warn',
                'completed' => 'done',
                'cancelled' => 'cancel',
                default => 'wait'
            };
            $typeLabels = [
                'survey' => __('frontend.technician.appointments.type_survey'),
                'installation' => __('frontend.technician.appointments.type_installation'),
                'inspection' => __('frontend.technician.appointments.type_inspection'),
                'maintenance' => __('frontend.technician.appointments.type_maintenance'),
                'measurement' => __('frontend.technician.appointments.type_measurement'),
                'service' => __('frontend.technician.appointments.type_service'),
            ];
            $typeLabel = $typeLabels[$appointment->type] ?? ucfirst(str_replace('_', ' ', $appointment->type ?? 'appointment'));
            $statusLabels = [
                'scheduled' => __('frontend.technician.appointments.status_scheduled'),
                'requested' => __('frontend.technician.appointments.status_requested'),
                'in_progress' => __('frontend.technician.appointments.status_in_progress'),
                'pending' => __('frontend.technician.appointments.pending'),
                'completed' => __('frontend.technician.appointments.completed'),
                'cancelled' => __('frontend.technician.appointments.cancelled'),
            ];
            $statusLabel = $statusLabels[$appointment->status] ?? ucfirst(str_replace('_', ' ', $appointment->status ?? ''));
            $orderRef = $appointment->order?->order_number ?? '—';
            $apptNotes = ($appointment->notes ?? '') !== '' ? $appointment->notes : null;
            $apptMessage = ($appointment->customer_message ?? '') !== '' ? $appointment->customer_message : null;
        @endphp
        <div class="apt-card {{ $cardClass }}">
            <div class="ac-date">
                <span class="ac-day">{{ $date->format('d') }}</span>
                <span class="ac-month">{{ $date->format('M') }}</span>
                <span class="ac-dow">{{ $date->format('D') }}</span>
            </div>
            <div class="ac-body">
                <div class="ac-top">
                    <span class="ac-time">{{ $date->format('H:i') }}</span>
                    <span class="ac-project">{{ $typeLabel }}</span>
                    <span class="status-pill {{ $appointment->status }}">{{ $statusLabel }}</span>
                </div>
                <div class="ac-meta">
                    <span><i class="fa-solid fa-hashtag"></i> {{ __('frontend.technician.appointments.order_reference') }}: <strong>{{ $orderRef }}</strong></span>
                    <span><i class="fa-solid fa-location-dot"></i> {{ $appointment->location ?? $appointment->customer?->address ?? 'N/A' }}</span>
                    <span><i class="fa-solid fa-user"></i> {{ $appointment->customer?->contact_name ?? $appointment->customer?->company_name ?? 'N/A' }}</span>
                </div>
                @if($apptNotes || $apptMessage)
                <div class="ac-detail">
                    @if($apptNotes)
                    <div class="ac-note"><i class="fa-solid fa-note-sticky"></i> <span><strong>{{ __('frontend.technician.appointments.notes') }}:</strong> {{ $apptNotes }}</span></div>
                    @endif
                    @if($apptMessage)
                    <div class="ac-note team"><i class="fa-solid fa-envelope-circle-check"></i> <span><strong>{{ __('frontend.technician.appointments.team_message') }}:</strong> {{ $apptMessage }}</span></div>
                    @endif
                </div>
                @endif
            </div>
            <div class="ac-actions">
                @if(in_array($appointment->status, ['pending', 'scheduled']))
                <button class="ac-btn primary" onclick="startVisit({{ $appointment->id }})"><i class="fa-solid fa-play"></i> {{ __('frontend.technician.appointments.start') }}</button>
                <button class="ac-btn ghost" onclick="reportIssue({{ $appointment->id }})"><i class="fa-solid fa-flag"></i> {{ __('frontend.technician.appointments.issue') }}</button>
                @elseif($appointment->status === 'in_progress')
                <button class="ac-btn ghost" onclick="completeVisit({{ $appointment->id }})"><i class="fa-solid fa-check"></i> {{ __('frontend.technician.appointments.complete') }}</button>
                <button class="ac-btn ghost" onclick="reportIssue({{ $appointment->id }})"><i class="fa-solid fa-flag"></i> {{ __('frontend.technician.appointments.issue') }}</button>
                @elseif($appointment->status === 'completed')
                <span class="status-pill completed">{{ __('frontend.technician.appointments.completed') }}</span>
                @elseif($appointment->status === 'cancelled')
                <span class="status-pill cancelled">{{ __('frontend.technician.appointments.cancelled') }}</span>
                @endif
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:60px 20px;color:#94a3b8;">
            <i class="fa-solid fa-calendar-circle-plus" style="font-size:48px;display:block;margin-bottom:12px;"></i>
            <p>{{ __('frontend.technician.appointments.no_appointments') }}</p>
        </div>
        @endforelse
    </div>

    <div style="margin-top:24px;">
        {{ $appointments->links() }}
    </div>

    <div class="week-section" style="margin-top:32px">
        <div class="ws-header">
            <h3><i class="fa-solid fa-calendar"></i> {{ __('frontend.technician.appointments.this_week') }}</h3>
            <div class="ws-nav">
                <button><i class="fa-solid fa-chevron-left"></i></button>
                <button><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="week-grid" id="weekGrid">
            @php
                $startOfWeek = now()->startOfWeek();
                $todayDay = now()->day;
            @endphp
            @for($i = 0; $i < 7; $i++)
                @php
                    $day = $startOfWeek->copy()->addDays($i);
                    $isToday = $day->isToday();
                    $dayAppts = $appointments->filter(function($a) use ($day) {
                        return \Carbon\Carbon::parse($a->scheduled_at)->isSameDay($day);
                    });
                @endphp
                <div class="wg-day {{ $isToday ? 'today' : '' }}">
                    <span class="wg-dow">{{ $day->format('D') }}</span>
                    <div class="wg-num">{{ $day->format('d') }}</div>
                    <div class="wg-dots">
                        @foreach($dayAppts as $a)
                            @php
                                $dotClass = match($a->status) {
                                    'in_progress' => 'go',
                                    'pending' => 'warn',
                                    'completed' => 'done',
                                    'cancelled' => 'cancel',
                                    default => 'go'
                                };
                            @endphp
                            <span class="{{ $dotClass }}"></span>
                        @endforeach
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>

<footer class="t-footer">
    <div class="footer-inner">
        <div class="fi-copy"><i class="fa-solid fa-hard-hat"></i> &copy; 2026 AZ Aluminium</div>
        <div class="fi-links"><a href="{{ route('privacy-policy') }}">{{ __('frontend.nav.privacy') }}</a><span class="fi-dot"></span><a href="{{ route('terms') }}">{{ __('frontend.nav.terms') }}</a><span class="fi-dot"></span><a href="{{ route('contact') }}">{{ __('frontend.footer.support') }}</a></div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
    const d = new Date();
    document.getElementById('aptDate').textContent = d.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long' });

    document.querySelectorAll('.af-btn').forEach(b => {
        b.addEventListener('click', function() {
            document.querySelectorAll('.af-btn').forEach(x => x.classList.remove('active'));
            this.classList.add('active');
        });
    });

    const apptData = @json($appointments->items());

    function setFilter(el, f) {
        document.querySelectorAll('.af-btn').forEach(x => x.classList.remove('active'));
        el.classList.add('active');
        const cards = document.querySelectorAll('.apt-card');
        const today = new Date(); today.setHours(0,0,0,0);
        const weekEnd = new Date(today); weekEnd.setDate(weekEnd.getDate() + (7 - weekEnd.getDay()));
        cards.forEach((card, i) => {
            if (i >= apptData.length) return;
            const a = apptData[i];
            const d = new Date(a.scheduled_at);
            let show = true;
            if (f === 'today') show = d.toDateString() === today.toDateString();
            else if (f === 'week') { const s = new Date(today); const e = new Date(weekEnd); show = d >= s && d <= e; }
            else if (f === 'pending') show = a.status === 'pending' || a.status === 'scheduled';
            card.style.display = show ? '' : 'none';
        });
    }

    function startVisit(appointmentId) {
        Swal.fire({
            title: "{{ __('frontend.technician.appointments.start_visit.title') }}",
            html: `<div style="margin-top:16px;padding:12px;background:#f8fafc;border-radius:10px;"><label style="display:block;text-align:left;font-size:12px;font-weight:600;color:#64748b;margin-bottom:6px;">{{ __('frontend.technician.appointments.start_visit.check_in_note') }}</label><textarea id="swal-note" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;resize:none;min-height:60px;outline:none;" placeholder="{{ __('frontend.technician.appointments.start_visit.placeholder') }}"></textarea></div>`,
            confirmButtonText: '<i class="fa-solid fa-play"></i> {{ __('frontend.technician.appointments.start_visit.start_now') }}', confirmButtonColor: '#0891b2', showCancelButton: true
        }).then(r => {
            if (r.isConfirmed) {
                const note = document.getElementById('swal-note')?.value || '';
                fetch('{{ route('technician.appointments.start', ['appointment' => '__ID__']) }}'.replace('__ID__', appointmentId), {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ note })
                }).then(r => r.json()).then(d => {
                    if (d.success) { Swal.fire({ icon: 'success', title: "{{ __('frontend.technician.appointments.started_title') }}", text: d.message, timer: 2000, showConfirmButton: false }); location.reload(); }
                    else Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: d.message });
                }).catch(() => Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: "{{ __('frontend.common.network_error') }}" }));
            }
        });
    }

    function completeVisit(appointmentId) {
        Swal.fire({
            title: "{{ __('frontend.technician.appointments.complete_visit.title') }}",
            text: "{{ __('frontend.technician.appointments.complete_visit.confirm') }}",
            icon: 'question',
            confirmButtonText: '<i class="fa-solid fa-check"></i> {{ __('frontend.technician.appointments.complete') }}', confirmButtonColor: '#10b981', showCancelButton: true
        }).then(r => {
            if (r.isConfirmed) {
                fetch('{{ route('technician.appointments.complete', ['appointment' => '__ID__']) }}'.replace('__ID__', appointmentId), {
                    method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                }).then(r => r.json()).then(d => {
                    if (d.success) { Swal.fire({ icon: 'success', title: "{{ __('frontend.technician.appointments.completed_title') }}", text: d.message, timer: 2000, showConfirmButton: false }); location.reload(); }
                    else Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: d.message });
                }).catch(() => Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: "{{ __('frontend.common.network_error') }}" }));
            }
        });
    }

    function reportIssue(appointmentId) {
        Swal.fire({
            title: "{{ __('frontend.technician.appointments.report_issue.title') }}",
            html: `<div style="margin-bottom:12px;"><label style="display:block;text-align:left;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __('frontend.technician.appointments.report_issue.issue_type') }}</label><select id="swal-issue-type" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;outline:none;background:#fff;"><option>{{ __('frontend.technician.appointments.report_issue.material_defect') }}</option><option>{{ __('frontend.technician.appointments.report_issue.site_access') }}</option><option>{{ __('frontend.technician.appointments.report_issue.client_concern') }}</option><option>{{ __('frontend.technician.appointments.report_issue.safety_hazard') }}</option><option>{{ __('frontend.technician.appointments.report_issue.equipment_problem') }}</option><option>{{ __('frontend.technician.appointments.report_issue.other') }}</option></select></div><div><label style="display:block;text-align:left;font-size:12px;font-weight:600;color:#64748b;margin-bottom:4px;">{{ __('frontend.technician.appointments.report_issue.description') }}</label><textarea id="swal-issue-desc" style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-family:inherit;font-size:13px;resize:none;min-height:80px;outline:none;" placeholder="{{ __('frontend.technician.appointments.report_issue.placeholder') }}"></textarea></div>`,
            confirmButtonText: '<i class="fa-solid fa-flag"></i> {{ __('frontend.technician.appointments.report_issue.submit_issue') }}', confirmButtonColor: '#ef4444', showCancelButton: true
        }).then(r => {
            if (r.isConfirmed) {
                const issueType = document.getElementById('swal-issue-type').value;
                const description = document.getElementById('swal-issue-desc').value;
                fetch('{{ route('technician.appointments.issue', ['appointment' => '__ID__']) }}'.replace('__ID__', appointmentId), {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ issue_type: issueType, description })
                }).then(r => r.json()).then(d => {
                    if (d.success) Swal.fire({ icon: 'warning', title: "{{ __('frontend.technician.appointments.issue_reported') }}", text: d.message, timer: 2500, showConfirmButton: false });
                    else Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: d.message });
                }).catch(() => Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: "{{ __('frontend.common.network_error') }}" }));
            }
        });
    }
</script>
@endpush
