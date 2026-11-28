@extends('layouts.customer')

@section('title', __('frontend.customer.notifications.title'))

@push('styles')
<style>
.notif-item { display: flex; gap: 16px; padding: 18px 24px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; transition: .3s; cursor: pointer; }
.notif-item:hover { border-color: var(--primary-blue); box-shadow: 0 4px 16px rgba(0,0,0,0.04); }
.notif-item .ni-icon { width: 44px; height: 44px; min-width: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.notif-item .ni-body { flex: 1; }
.notif-item .ni-body .ni-title { font-size: 14px; font-weight: 600; color: var(--primary-blue); margin-bottom: 2px; }
.notif-item .ni-body .ni-title .ni-badge { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-left: 8px; }
.notif-item .ni-body .ni-text { font-size: 13px; color: #64748b; margin: 0; line-height: 1.5; }
.notif-item .ni-body .ni-time { font-size: 11px; color: #94a3b8; margin-top: 6px; }
.notif-item .ni-action { color: #94a3b8; transition: .2s; }
.notif-item .ni-action:hover { color: var(--primary-blue); }
.controls-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
.controls-bar .filter-group { display: flex; gap: 8px; flex-wrap: wrap; }
.controls-bar .filter-group .fil-btn { padding: 10px 20px; border-radius: 50px; border: 2px solid #e2e8f0; background: #fff; font-size: 13px; font-weight: 500; color: #64748b; cursor: pointer; transition: .25s; }
.controls-bar .filter-group .fil-btn:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
.controls-bar .filter-group .fil-btn.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }
.controls-bar .btn-mark-read { padding: 10px 24px; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 12px; font-weight: 500; color: #64748b; transition: .25s; }
.controls-bar .btn-mark-read:hover { background: #eef2f7; color: var(--primary-blue); }

@media (max-width: 576px) {
    .notif-item { padding: 14px 18px; }
    .controls-bar { flex-direction: column; align-items: stretch; }
}
</style>
@endpush

@php
    $notifTypes = [
        'quote' => ['icon' => 'fa-solid fa-file-lines', 'bg' => '#eef2f7', 'color' => 'var(--primary-blue)'],
        'order' => ['icon' => 'fa-solid fa-truck', 'bg' => '#fef5ed', 'color' => 'var(--cta-orange)'],
        'appointment' => ['icon' => 'fa-solid fa-calendar', 'bg' => '#e8daef', 'color' => '#6c3483'],
        'invoice' => ['icon' => 'fa-solid fa-file-invoice', 'bg' => '#d4edda', 'color' => '#155724'],
        'ticket' => ['icon' => 'fa-solid fa-message', 'bg' => '#cce5ff', 'color' => '#004085'],
        'project' => ['icon' => 'fa-solid fa-hard-hat', 'bg' => '#f1f5f9', 'color' => 'var(--primary-blue)'],
        'system' => ['icon' => 'fa-solid fa-bell', 'bg' => '#f1f5f9', 'color' => 'var(--primary-blue)'],
    ];
    $notificationsJson = $notifications->map(function($n) use ($notifTypes) {
        $className = class_basename($n->type ?? '');
        $typeMap = [
            'QuoteStatusNotification' => 'quote',
            'OrderStatusNotification' => 'order',
            'CustomerNoticeNotification' => $n->data['type'] ?? 'system',
            'AppointmentReminderNotification' => 'appointment',
            'NewAppointmentNotification' => 'appointment',
            'ContactMessageNotification' => 'ticket',
            'TicketAssigned' => 'ticket',
            'PdfSubmissionNotification' => 'system',
            'AdminAlertNotification' => 'system',
        ];
        $mapped = $typeMap[$className] ?? 'system';
        $type = in_array($mapped, array_keys($notifTypes), true) ? $mapped : 'system';
        $iconInfo = $notifTypes[$type];
        return [
            'id' => $n->id,
            'type' => $type,
            'icon' => $iconInfo['icon'],
            'iconBg' => $iconInfo['bg'],
            'iconColor' => $iconInfo['color'],
            'title' => $n->data['title'] ?? $n->title ?? 'Notification',
            'text' => $n->data['message'] ?? $n->message ?? $n->description ?? '',
            'time' => $n->created_at ? $n->created_at->diffForHumans() : '',
            'unread' => is_null($n->read_at),
        ];
    })->toArray();
@endphp

@section('content')
<div class="page-header">
    <h2>{{ __('frontend.customer.notifications.title') }}</h2>
    <p>{{ __('frontend.customer.notifications.subtitle') }}</p>
</div>

<div class="controls-bar">
    <div class="filter-group">
        <span class="fil-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.customer.notifications.all') }}</span>
        <span class="fil-btn" data-filter="unread" onclick="setFilter(this,'unread')">{{ __('frontend.customer.notifications.unread') }}</span>
        <span class="fil-btn" data-filter="quotes" onclick="setFilter(this,'quotes')">{{ __('frontend.customer.notifications.quotes') }}</span>
        <span class="fil-btn" data-filter="orders" onclick="setFilter(this,'orders')">{{ __('frontend.customer.notifications.orders') }}</span>
    </div>
    <button class="btn-mark-read" onclick="markAllRead()"><i class="fa-solid fa-check-double me-1"></i> {{ __('frontend.customer.notifications.mark_all_read') }}</button>
</div>

<div id="notifsContainer" class="d-flex flex-column gap-3"></div>

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>
@endsection

@push('scripts')
<script>
    const notifications = @json($notificationsJson);

    let currentFilter = 'all';

    function renderNotifs(data) {
        const container = document.getElementById('notifsContainer');
        if (!data.length) {
            container.innerHTML = `<div class="text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-bell-slash" style="font-size:48px;margin-bottom:16px;display:block;"></i><h5 style="color:var(--primary-blue);">{{ __('frontend.customer.notifications.no_notifications') }}</h5></div>`;
            return;
        }
        container.innerHTML = data.map((n,i) => `
            <div class="notif-item" onclick="${n.unread ? `markRead(this,'${n.id}')` : ''}">
                <div class="ni-icon" style="background:${n.iconBg};color:${n.iconColor}"><i class="${n.icon}"></i></div>
                <div class="ni-body">
                    <div class="ni-title">${n.title} ${n.unread ? '<span class="ni-badge" style="background:var(--cta-orange);"></span>' : ''}</div>
                    <p class="ni-text">${n.text}</p>
                    <div class="ni-time">${n.time}</div>
                </div>
                <div class="ni-action"><i class="fa-solid fa-chevron-right"></i></div>
            </div>
        `).join('');
    }

    async function markAllRead() {
        try {
            const r = await fetch('{{ route('customer.notifications.read-all') }}', { method:'POST', headers:{ 'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json' } });
            const j = await r.json();
            if (j.success) { notifications.forEach(n => n.unread = false); renderNotifs(notifications); Swal.fire({title:'{{ __('frontend.customer.notifications.all_read') }}',icon:'success',timer:1200,showConfirmButton:false}); }
        } catch(e) { Swal.fire({title:'{!! addslashes(__('frontend.portal.error')) !!}',icon:'error',text:'{!! addslashes(__('frontend.portal.connection_error')) !!}'}); }
    }

    async function markRead(el, id) {
        const n = notifications.find(x => x.id === id);
        if (!n || !n.unread) return;
        try {
            const r = await fetch('{{ url("/customer/notifications") }}/' + id + '/read', { method:'POST', headers:{ 'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json' } });
            const j = await r.json();
            if (j.success) { n.unread = false; renderNotifs(notifications); }
        } catch(e) {}
    }

    function setFilter(el, f) {
        document.querySelectorAll('.fil-btn').forEach(b => b.classList.remove('active'));
        el.classList.add('active'); currentFilter = f;
        let filtered = notifications;
        if (currentFilter === 'unread') filtered = notifications.filter(n => n.unread);
        else if (currentFilter === 'quotes') filtered = notifications.filter(n => n.type === 'quote');
        else if (currentFilter === 'orders') filtered = notifications.filter(n => n.type === 'order');
        renderNotifs(filtered);
    }

    renderNotifs(notifications);
</script>
@endpush
