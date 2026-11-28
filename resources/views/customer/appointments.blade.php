@extends('layouts.customer')

@section('title', __('frontend.customer.appointments.title'))

@push('styles')
<style>
.appt-hero {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #15304a 100%);
    border-radius: 20px; padding: 36px 40px; margin-bottom: 28px;
    position: relative; overflow: hidden;
}
.appt-hero::before {
    content: ''; position: absolute; top: -60%; right: -10%;
    width: 400px; height: 400px; border-radius: 50%;
    background: rgba(255,255,255,.04);
}
.appt-hero::after {
    content: ''; position: absolute; bottom: -40%; left: 20%;
    width: 300px; height: 300px; border-radius: 50%;
    background: rgba(255,255,255,.03);
}
.appt-hero .ah-content { position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; }
.appt-hero .ah-left { flex: 1; min-width: 200px; }
.appt-hero .ah-left h2 { color: #fff; font-weight: 700; font-size: 28px; margin: 0 0 4px; }
.appt-hero .ah-left p { color: rgba(255,255,255,.7); margin: 0 0 16px; font-size: 14px; }
.appt-hero .ah-stats { display: flex; gap: 8px; flex-wrap: wrap; }
.appt-hero .ah-stats .ah-stat {
    background: rgba(255,255,255,.1); backdrop-filter: blur(4px);
    padding: 8px 18px; border-radius: 50px; font-size: 13px;
    display: flex; align-items: center; gap: 8px; color: #fff; font-weight: 500;
}
.appt-hero .ah-stats .ah-stat i { font-size: 14px; opacity: .8; }
.appt-hero .ah-stats .ah-stat strong { font-size: 16px; }
.appt-hero .ah-right { flex-shrink: 0; }
.appt-hero .ah-right .btn-book {
    background: var(--cta-orange); color: #fff; border: none; text-decoration: none;
    padding: 14px 28px; border-radius: 14px; font-weight: 600; font-size: 14px;
    transition: .25s; display: inline-flex; align-items: center; gap: 10px;
}
.appt-hero .ah-right .btn-book:hover { background: #d45d1a; transform: translateY(-1px); box-shadow: 0 6px 24px rgba(224,100,40,0.3); }

.appt-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px; }

.cal-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 18px;
    padding: 24px; height: fit-content;
}
.cal-card .cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.cal-card .cal-header h6 { font-weight: 600; color: var(--primary-blue); margin: 0; font-size: 16px; }
.cal-card .cal-header .cal-nav { display: flex; gap: 4px; }
.cal-card .cal-header .cal-nav button {
    width: 36px; height: 36px; border-radius: 10px; border: none;
    background: #f8fafc; color: #64748b; transition: .25s;
}
.cal-card .cal-header .cal-nav button:hover { background: #eef2f7; color: var(--primary-blue); }
.cal-card .cal-days { display: grid; grid-template-columns: repeat(7,1fr); gap: 4px; margin-bottom: 6px; }
.cal-card .cal-days .cal-dow { text-align: center; font-size: 11px; font-weight: 600; color: #94a3b8; padding: 6px 0; text-transform: uppercase; }
.cal-card .cal-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: 3px; }
.cal-card .cal-grid .cal-cell {
    aspect-ratio: 1; display: flex; align-items: center; justify-content: center;
    border-radius: 10px; font-size: 13px; font-weight: 500; cursor: pointer;
    transition: .2s; border: none; background: transparent; color: var(--primary-blue);
}
.cal-card .cal-grid .cal-cell:hover { background: #eef2f7; }
.cal-card .cal-grid .cal-cell.other { color: #cbd5e1; cursor: default; }
.cal-card .cal-grid .cal-cell.other:hover { background: transparent; }
.cal-card .cal-grid .cal-cell.past { color: #cbd5e1; cursor: not-allowed; }
.cal-card .cal-grid .cal-cell.past:hover { background: transparent; }
.cal-card .cal-grid .cal-cell.available { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
.cal-card .cal-grid .cal-cell.available:hover { background: #dcfce7; }
.cal-card .cal-grid .cal-cell.selected { background: var(--primary-blue); color: #fff; font-weight: 700; box-shadow: 0 4px 14px rgba(10,25,41,0.2); }
.cal-card .cal-grid .cal-cell.selected:hover { background: #15304a; }
.cal-card .cal-grid .cal-cell.today { border: 2px solid var(--primary-blue); font-weight: 700; }
.cal-card .cal-grid .cal-cell.has-appt { position: relative; }
.cal-card .cal-grid .cal-cell.has-appt::after {
    content: ''; position: absolute; bottom: 4px; left: 50%; transform: translateX(-50%);
    width: 5px; height: 5px; border-radius: 50%; background: var(--cta-orange);
}
.cal-card .cal-legend { display: flex; gap: 16px; margin-top: 14px; padding-top: 14px; border-top: 1px solid #f1f5f9; font-size: 11px; color: #64748b; flex-wrap: wrap; }
.cal-card .cal-legend span { display: flex; align-items: center; gap: 6px; }
.cal-card .cal-legend .legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; flex-shrink: 0; }

.appt-list { display: flex; flex-direction: column; gap: 0; }
.appt-list .al-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 16px; flex-wrap: wrap; gap: 12px;
}
.appt-list .al-header .al-title h5 { font-weight: 700; color: var(--primary-blue); margin: 0; font-size: 17px; }
.appt-list .al-header .al-title p { margin: 2px 0 0; font-size: 12px; color: #94a3b8; }
.appt-list .al-header .al-filters { display: flex; gap: 6px; flex-wrap: wrap; }
.appt-list .al-header .al-filters .al-fil {
    padding: 7px 16px; border-radius: 50px; border: 2px solid #e2e8f0;
    background: #fff; font-size: 12px; font-weight: 600; color: #64748b;
    cursor: pointer; transition: .25s; font-family: inherit;
}
.appt-list .al-header .al-filters .al-fil:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
.appt-list .al-header .al-filters .al-fil.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }

.appt-timeline { position: relative; padding-left: 32px; }
.appt-timeline::before {
    content: ''; position: absolute; left: 11px; top: 8px; bottom: 8px;
    width: 2px; background: #e2e8f0;
}
.tl-item {
    position: relative; padding: 16px 20px; margin-bottom: 8px;
    background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
    transition: .3s; cursor: pointer;
}
.tl-item:hover { border-color: var(--primary-blue); box-shadow: 0 6px 24px rgba(0,0,0,.04); }
.tl-item::before {
    content: ''; position: absolute; left: -25px; top: 22px;
    width: 14px; height: 14px; border-radius: 50%;
    background: #fff; border: 3px solid var(--primary-blue);
}
.tl-item.status-completed::before { border-color: #22c55e; }
.tl-item.status-cancelled::before { border-color: #ef4444; }
.tl-item .tl-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
.tl-item .tl-left { flex: 1; min-width: 0; }
.tl-item .tl-left .tl-title { font-weight: 600; color: var(--primary-blue); font-size: 15px; margin-bottom: 2px; }
.tl-item .tl-left .tl-meta { display: flex; flex-wrap: wrap; gap: 12px; font-size: 12px; color: #64748b; }
.tl-item .tl-left .tl-meta span { display: flex; align-items: center; gap: 5px; }
.tl-item .tl-left .tl-meta i { color: #94a3b8; width: 14px; font-size: 11px; }
.tl-item .tl-right { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0; }
.tl-item .tl-right .tl-tags { display: flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
.tl-item .tl-right .tl-tags .tl-badge { padding: 3px 12px; border-radius: 50px; font-size: 10px; font-weight: 600; }
.tl-badge.type-measurement { background: #e8daef; color: #6c3483; }
.tl-badge.type-installation { background: #d1ecf1; color: #0c5460; }
.tl-badge.type-service { background: #fef5ed; color: #c05621; }
.tl-badge.status-scheduled { background: #cce5ff; color: #004085; }
.tl-badge.status-completed { background: #d4edda; color: #155724; }
.tl-badge.status-cancelled { background: #f8d7da; color: #721c24; }
.tl-item .tl-right .tl-tech { font-size: 11px; color: #94a3b8; display: flex; align-items: center; gap: 5px; }
.tl-item .tl-right .tl-tech .tl-avatar { width: 24px; height: 24px; border-radius: 50%; background: var(--primary-blue); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 600; }
.tl-item .tl-bottom { margin-top: 10px; padding-top: 10px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
.tl-item .tl-bottom .tl-actions { display: flex; gap: 6px; }
.tl-item .tl-bottom .tl-actions button { padding: 5px 12px; border-radius: 8px; font-size: 10px; font-weight: 600; border: none; transition: .2s; font-family: inherit; }
.tl-item .tl-bottom .tl-actions .tl-reschedule { background: #eef2f7; color: var(--primary-blue); }
.tl-item .tl-bottom .tl-actions .tl-reschedule:hover { background: #e2e8f0; }
.tl-item .tl-bottom .tl-actions .tl-cancel { background: #fef2f2; color: #e53e3e; }
.tl-item .tl-bottom .tl-actions .tl-cancel:hover { background: #f8d7da; }
.tl-item .tl-bottom .tl-address { font-size: 11px; color: #94a3b8; }
.tl-item .tl-bottom .tl-address i { margin-right: 4px; }

.modal-content { border-radius: 20px; border: none; overflow: hidden; }
.modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 28px; }
.modal-header .modal-title { font-weight: 700; color: var(--primary-blue); font-size: 18px; }
.modal-body { padding: 28px; }
.modal-footer { border-top: 1px solid #f1f5f9; padding: 16px 28px; gap: 8px; }
.modal-footer .btn-modal { padding: 12px 28px; border-radius: 12px; font-weight: 600; font-size: 14px; border: none; transition: .25s; }

.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
.detail-grid .dg-item label { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; display: block; margin-bottom: 4px; }
.detail-grid .dg-item p { font-size: 15px; color: var(--primary-blue); font-weight: 500; margin: 0; }
.detail-notes { padding: 18px 22px; background: #f8fafc; border-radius: 14px; font-size: 14px; color: #64748b; line-height: 1.7; border-left: 3px solid var(--primary-blue); }

.new-appt-form .form-label { font-weight: 600; color: var(--primary-blue); font-size: 13px; margin-bottom: 4px; }
.new-appt-form .form-control, .new-appt-form .form-select { border-radius: 12px; padding: 11px 16px; border: 2px solid #e2e8f0; font-size: 14px; transition: .3s; }
.new-appt-form .form-control:focus, .new-appt-form .form-select:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
.new-appt-form textarea.form-control { min-height: 90px; resize: vertical; }

.empty-state { text-align: center; padding: 50px 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; }
.empty-state i { font-size: 44px; color: #e2e8f0; margin-bottom: 12px; display: block; }
.empty-state h6 { color: var(--primary-blue); font-weight: 600; }
.empty-state p { font-size: 13px; color: #94a3b8; margin: 0; }

@media (max-width: 992px) {
    .appt-layout { grid-template-columns: 1fr; }
    .appt-hero { padding: 28px 24px; }
    .appt-hero .ah-left h2 { font-size: 24px; }
}
@media (max-width: 576px) {
    .appt-hero { padding: 24px 18px; }
    .appt-hero .ah-content { flex-direction: column; }
    .appt-hero .ah-right { width: 100%; }
    .appt-hero .ah-right .btn-book { width: 100%; justify-content: center; }
    .appt-hero .ah-left h2 { font-size: 21px; }
    .tl-item { padding: 14px 16px; }
    .tl-item .tl-top { flex-direction: column; }
    .tl-item .tl-right { align-items: flex-start; width: 100%; }
    .detail-grid { grid-template-columns: 1fr; }
    .modal-body { padding: 20px; }
}
</style>
@endpush

@php
    $apptsData = $appointments->items();
    $totalAppts = $appointments->total();
    $upcomingCount = $appointments->where('status', 'scheduled')->count();
    $completedCount = $appointments->where('status', 'completed')->count();
    $cancelledCount = $appointments->where('status', 'cancelled')->count();

    $typeLabels = [
        'measurement' => __('frontend.customer.appointments.type_measurement'),
        'installation' => __('frontend.customer.appointments.type_installation'),
        'service' => __('frontend.customer.appointments.type_service'),
    ];
    $statusLabels = [
        'requested' => __('frontend.customer.appointments.status_requested'),
        'scheduled' => __('frontend.customer.appointments.status_scheduled'),
        'completed' => __('frontend.customer.appointments.status_completed'),
        'cancelled' => __('frontend.customer.appointments.status_cancelled'),
    ];
    $titlePrefixes = [
        'measurement' => __('frontend.customer.appointments.title_measurement'),
        'installation' => __('frontend.customer.appointments.title_installation'),
        'service' => __('frontend.customer.appointments.title_service'),
    ];

    $apptsJson = array_map(function($a) use ($typeLabels, $statusLabels, $titlePrefixes) {
        $scheduled = $a->scheduled_at ? \Carbon\Carbon::parse($a->scheduled_at) : null;
        $tech = $a->assignedTo;
        $techName = $tech?->name ?? __('frontend.customer.project_detail.unassigned');
        $techInitials = $tech ? collect(explode(' ', $tech->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') : '?';
        $prefix = $titlePrefixes[$a->type] ?? 'Appointment';
        return [
            'id' => $a->id,
            'title' => $prefix,
            'type' => $a->type,
            'typeLabel' => $typeLabels[$a->type] ?? ucfirst($a->type),
            'date' => $scheduled ? $scheduled->format('Y-m-d') : '',
            'time' => $scheduled ? $scheduled->format('H:i') : '—',
            'status' => $a->status,
            'badge' => $statusLabels[$a->status] ?? ucfirst($a->status),
            'orderRef' => '—',
            'technician' => [
                'name' => $techName,
                'initials' => $techInitials === '' ? '?' : $techInitials,
            ],
            'notes' => $a->notes ?? 'No notes provided.',
            'message' => $a->customer_message ?? '',
            'address' => $a->location ?? 'Address not specified',
            'latitude' => $a->latitude,
            'longitude' => $a->longitude,
        ];
    }, $apptsData);

    $apptDatesJson = array_values(array_unique(array_filter(array_map(function($a) {
        $scheduled = $a->scheduled_at ? \Carbon\Carbon::parse($a->scheduled_at) : null;
        return $scheduled && $a->status !== 'cancelled' ? $scheduled->format('Y-m-d') : null;
    }, $apptsData))));
@endphp

@section('content')
<div class="appt-hero">
    <div class="ah-content">
        <div class="ah-left">
            <h2>{{ __('frontend.customer.appointments.title') }}</h2>
            <p>{{ __('frontend.customer.appointments.subtitle') }}</p>
            <div class="ah-stats">
                <span class="ah-stat"><strong>{{ $totalAppts }}</strong> {{ __('frontend.customer.appointments.total') }}</span>
                <span class="ah-stat"><i class="fa-solid fa-clock"></i> <strong>{{ $upcomingCount }}</strong> {{ __('frontend.customer.appointments.upcoming') }}</span>
                <span class="ah-stat"><i class="fa-solid fa-circle-check"></i> <strong>{{ $completedCount }}</strong> {{ __('frontend.customer.appointments.completed') }}</span>
                <span class="ah-stat"><i class="fa-solid fa-circle-xmark"></i> <strong>{{ $cancelledCount }}</strong> {{ __('frontend.customer.appointments.cancelled') }}</span>
            </div>
        </div>
        <div class="ah-right">
            <a class="btn-book" href="{{ route('contact') }}"><i class="fa-solid fa-headset"></i> {{ __('frontend.common.contact_us') }}</a>
        </div>
    </div>
</div>

<div class="appt-layout">
    <div class="cal-card" id="calendarWidget">
        <div class="cal-header">
            <h6 id="calMonthLabel">{{ now()->format('F Y') }}</h6>
            <div class="cal-nav">
                <button onclick="changeMonth(-1)"><i class="fa-solid fa-chevron-left"></i></button>
                <button onclick="changeMonth(1)"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="cal-days" id="calDayHeaders"></div>
        <div class="cal-grid" id="calGrid"></div>
        <div class="cal-legend">
            <span><span class="legend-dot" style="border:2px solid var(--primary-blue);background:#fff;"></span> {{ __('frontend.customer.appointments.today') }}</span>
            <span><span class="legend-dot" style="background:var(--cta-orange);"></span> {{ __('frontend.customer.appointments.has_appt') }}</span>
        </div>
    </div>

    <div class="appt-list">
        <div class="al-header">
            <div class="al-title">
                <h5>{{ __('frontend.customer.appointments.scheduled_visits') }}</h5>
                <p id="apptCountLabel">{{ $upcomingCount }} upcoming · {{ $completedCount }} completed · {{ $cancelledCount }} cancelled</p>
            </div>
            <div class="al-filters">
                <span class="al-fil active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.customer.appointments.all') }}</span>
                <span class="al-fil" data-filter="upcoming" onclick="setFilter(this,'upcoming')">{{ __('frontend.customer.appointments.upcoming') }}</span>
                <span class="al-fil" data-filter="completed" onclick="setFilter(this,'completed')">{{ __('frontend.customer.appointments.completed') }}</span>
                <span class="al-fil" data-filter="cancelled" onclick="setFilter(this,'cancelled')">{{ __('frontend.customer.appointments.cancelled') }}</span>
            </div>
        </div>
        <div class="appt-timeline" id="apptsContainer"></div>
    </div>
</div>

@if($appointments->hasPages())
<div class="d-flex justify-content-center mb-4">
    {{ $appointments->links() }}
</div>
@endif

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>

<div class="modal fade" id="apptModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="apptModalContent"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const weekDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
const today = new Date();
let calDate = new Date(today.getFullYear(), today.getMonth(), 1);

const appointments = @json($apptsJson);
const apptDates = @json($apptDatesJson);

let currentFilter = 'all';
const statusMap = { requested: 'requested', scheduled: 'upcoming', completed: 'completed', cancelled: 'cancelled' };

function renderCalendar() {
    const year = calDate.getFullYear();
    const month = calDate.getMonth();
    const todayDate = new Date();
    todayDate.setHours(0,0,0,0);
    document.getElementById('calMonthLabel').textContent =
        new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    document.getElementById('calDayHeaders').innerHTML = weekDays.map(d => `<div class="cal-dow">${d}</div>`).join('');
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const prevMonthDays = new Date(year, month, 0).getDate();
    const apptDateSet = new Set(apptDates);
    let grid = [];
    for (let i = firstDay - 1; i >= 0; i--) grid.push({ day: prevMonthDays - i, other: true });
    for (let d = 1; d <= daysInMonth; d++) {
        const date = new Date(year, month, d);
        const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const cls = date.toDateString() === todayDate.toDateString() ? 'today' : '';
        grid.push({ day: d, cls, hasAppt: apptDateSet.has(dateStr), date });
    }
    while (grid.length % 7 !== 0) grid.push({ day: (grid[grid.length-1].day || 0) + 1, other: true });

    document.getElementById('calGrid').innerHTML = grid.map(c => {
        const cls = c.cls ? ` cal-cell ${c.cls}${c.hasAppt ? ' has-appt' : ''}` : `cal-cell${c.hasAppt ? ' has-appt' : ''}`;
        const other = c.other ? ' other' : '';
        return `<button class="${cls.trim()}${other}" disabled>${c.day}</button>`;
    }).join('');
}

function changeMonth(delta) { calDate.setMonth(calDate.getMonth() + delta); renderCalendar(); }
renderCalendar();

function renderAppts(data) {
    const container = document.getElementById('apptsContainer');
    const upcoming = appointments.filter(a => a.status === 'scheduled').length;
    const completed = appointments.filter(a => a.status === 'completed').length;
    const cancelled = appointments.filter(a => a.status === 'cancelled').length;
    document.getElementById('apptCountLabel').textContent =
        `${upcoming} upcoming · ${completed} completed · ${cancelled} cancelled`;
    if (!data.length) {
        container.innerHTML = `<div class="empty-state"><i class="fa-solid fa-calendar"></i><h6>{{ __('frontend.customer.appointments.no_appointments') }}</h6><p>{{ __('frontend.customer.appointments.no_appointments_desc') }}</p></div>`;
        return;
    }
    container.innerHTML = data.map(a => {
        const d = new Date(a.date + 'T' + (a.time !== '—' ? a.time : '00:00'));
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const timeDisplay = a.time !== '—' ? a.time : 'All day';
        const noTech = a.technician.initials === '?';
        const actions = '';
        return `<div class="tl-item status-${a.status}" onclick="viewAppt(${a.id})">
            <div class="tl-top">
                <div class="tl-left">
                    <div class="tl-title">${a.title}</div>
                    <div class="tl-meta">
                        <span><i class="fa-solid fa-calendar"></i> ${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}</span>
                        <span><i class="fa-solid fa-clock"></i> ${timeDisplay}</span>
                        ${a.orderRef !== '—' ? `<span><i class="fa-solid fa-file-lines"></i> ${a.orderRef}</span>` : ''}
                    </div>
                </div>
                <div class="tl-right">
                    <div class="tl-tags">
                        <span class="tl-badge type-${a.type}">${a.typeLabel}</span>
                        <span class="tl-badge status-${a.status}">${a.badge}</span>
                    </div>
                    <div class="tl-tech">
                        ${!noTech ? `<span class="tl-avatar">${a.technician.initials}</span>` : ''}
                        ${a.technician.name}
                    </div>
                </div>
            </div>
            <div class="tl-bottom">
                <div class="tl-address"><i class="fa-solid fa-location-dot"></i> ${a.address}</div>
                <div class="tl-actions">${actions}</div>
            </div>
        </div>`;
    }).join('');
}

function setFilter(el, f) {
    document.querySelectorAll('.al-fil').forEach(b => b.classList.remove('active'));
    el.classList.add('active'); currentFilter = f; applyFilters();
}
function applyFilters() {
    let filtered = appointments;
    if (currentFilter !== 'all') filtered = filtered.filter(a => statusMap[a.status] === currentFilter);
    renderAppts(filtered);
}

function viewAppt(id) {
    const a = appointments.find(x => x.id === id);
    if (!a) return;
    const noTech = a.technician.initials === '?';
    const techInfo = !noTech
        ? `<div style="display:flex;align-items:center;gap:10px;margin-top:4px;"><div style="width:36px;height:36px;border-radius:50%;background:var(--primary-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;">${a.technician.initials}</div><span style="font-weight:500;">${a.technician.name}</span></div>`
        : '<p style="color:#94a3b8;margin:4px 0 0;">{{ __("frontend.customer.appointments.not_yet_assigned") }}</p>';
    const d = new Date(a.date + 'T' + (a.time !== '—' ? a.time : '00:00'));
    const dateFormatted = d.toLocaleDateString('en-GB', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
    const timeDisplay = a.time !== '—' ? a.time : 'All day';
    document.getElementById('apptModalContent').innerHTML = `
        <div class="modal-header"><h5 class="modal-title">${a.title}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:20px;">
                <span style="font-size:13px;color:#94a3b8;"><i class="fa-solid fa-location-dot me-1"></i> ${a.address}</span>
                <div style="display:flex;gap:8px;">
                    <span class="tl-badge type-${a.type}" style="padding:4px 14px;border-radius:50px;font-size:11px;font-weight:600;">${a.typeLabel}</span>
                    <span class="tl-badge status-${a.status}" style="padding:4px 14px;border-radius:50px;font-size:11px;font-weight:600;">${a.badge}</span>
                </div>
            </div>
            <div class="detail-grid">
                <div class="dg-item"><label>{{ __('frontend.customer.appointments.date') }}</label><p>${dateFormatted}</p></div>
                <div class="dg-item"><label>{{ __('frontend.customer.appointments.time') }}</label><p>${timeDisplay}</p></div>
                <div class="dg-item"><label>{{ __('frontend.customer.appointments.order_reference') }}</label><p>${a.orderRef}</p></div>
                <div class="dg-item"><label>{{ __('frontend.customer.appointments.technician') }}</label>${techInfo}</div>
            </div>
            <div class="detail-notes"><strong style="color:var(--primary-blue);">{{ __('frontend.customer.appointments.notes') }}:</strong> ${a.notes}</div>
            ${a.message ? `<div class="detail-notes" style="margin-top:12px;border-left-color:var(--cta-orange);"><strong style="color:var(--cta-orange);">${'{{ __("frontend.customer.appointments.team_message") }}'}:</strong> ${a.message}</div>` : ''}
        </div>
        <div class="modal-footer">
            <button class="btn-modal" style="background:#e2e8f0;color:var(--primary-blue);" data-bs-dismiss="modal">{{ __('frontend.customer.appointments.close') }}</button>
        </div>`;
    new bootstrap.Modal(document.getElementById('apptModal')).show();
}

window.addEventListener('load', function() {
    renderAppts(appointments);
});
</script>
@endpush
