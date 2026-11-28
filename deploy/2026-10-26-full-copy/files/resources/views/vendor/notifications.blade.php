@extends('layouts.vendor')

@section('title', __('frontend.vendor.notifications.title'))

@push('styles')
<style>
  .toolbar-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }

  .filter-group { display: flex; gap: 6px; flex-wrap: wrap; }
  .filter-btn {
    padding: 8px 18px; border-radius: 50px; border: 2px solid #e2e8f0;
    background: #fff; font-size: 12px; font-weight: 600; color: var(--v-primary);
    transition: .25s; cursor: pointer; font-family: 'Poppins', sans-serif;
  }
  .filter-btn:hover { border-color: var(--v-accent); color: var(--v-accent); }
  .filter-btn.active { background: var(--v-accent); border-color: var(--v-accent); color: #fff; }

  .btn-emerald-outline {
    padding: 8px 20px; border-radius: 12px; border: 2px solid var(--v-accent);
    background: transparent; font-size: 12px; font-weight: 600; color: var(--v-accent);
    transition: .25s; cursor: pointer; font-family: 'Poppins', sans-serif;
    display: inline-flex; align-items: center; gap: 7px;
  }
  .btn-emerald-outline:hover { background: var(--v-accent); color: #fff; }

  .notif-list { display: flex; flex-direction: column; gap: 8px; }
  .notif-item {
    display: flex; align-items: flex-start; gap: 16px; padding: 18px 22px;
    background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
    transition: .3s; cursor: pointer; position: relative;
  }
  .notif-item:hover { border-color: var(--v-accent); box-shadow: 0 4px 20px rgba(0,0,0,.04); }
  .notif-item.unread { border-left: 3px solid var(--v-accent); }
  .notif-icon {
    width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
  }
  .notif-body { flex: 1; min-width: 0; }
  .notif-body .notif-title { font-weight: 600; font-size: 14px; color: var(--v-primary); margin-bottom: 2px; }
  .notif-body .notif-text { font-size: 13px; color: #64748b; line-height: 1.4; }
  .notif-body .notif-time { font-size: 11px; color: #94a3b8; margin-top: 4px; display: block; }
  .notif-unread-dot {
    width: 10px; height: 10px; border-radius: 50%; background: var(--v-accent);
    flex-shrink: 0; margin-top: 6px; display: none;
  }
  .notif-item.unread .notif-unread-dot { display: block; }

  @media (max-width: 576px) {
    .notif-item { padding: 14px 16px; }
    .toolbar-row { flex-direction: column; align-items: stretch; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.vendor.notifications.title') }}</h2>
        <p>{{ __('frontend.vendor.notifications.subtitle') }}</p>
    </div>

    <div class="toolbar-row">
        <div class="filter-group">
            <button class="filter-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.vendor.notifications.all') }}</button>
            <button class="filter-btn" data-filter="unread" onclick="setFilter(this,'unread')">{{ __('frontend.vendor.notifications.unread') }}</button>
            <button class="filter-btn" data-filter="quote" onclick="setFilter(this,'quote')">{{ __('frontend.vendor.notifications.quotes') }}</button>
            <button class="filter-btn" data-filter="order" onclick="setFilter(this,'order')">{{ __('frontend.vendor.notifications.orders') }}</button>
        </div>
        <button class="btn-emerald-outline" onclick="markAllRead()"><i class="fa-solid fa-check-circle"></i> {{ __('frontend.vendor.notifications.mark_all_read') }}</button>
    </div>

    <div class="notif-list" id="notifList"></div>
</div>

<footer class="v-footer">
    <span>&copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</span>
    <span>{{ __('frontend.layout.vendor_portal') }} <i class="fa-solid fa-circle" style="font-size:6px;color:var(--v-accent);margin:0 6px;"></i> Powered by AZ Platform</span>
</footer>
@endsection

@push('scripts')
@php
$typeMeta = [
    'quote' => ['icon' => 'fa-solid fa-file-lines', 'iconBg' => '#dbeafe', 'iconColor' => '#1e40af'],
    'order' => ['icon' => 'fa-solid fa-truck', 'iconBg' => '#fef3c7', 'iconColor' => '#92400e'],
    'ticket' => ['icon' => 'fa-solid fa-message', 'iconBg' => '#f1f5f9', 'iconColor' => 'var(--v-primary)'],
    'system' => ['icon' => 'fa-solid fa-gear', 'iconBg' => '#f1f5f9', 'iconColor' => '#64748b'],
];

$notificationsJson = $notifications->map(function($notif) use ($typeMeta) {
    $data = $notif->data ?? [];
    $type = $data['type'] ?? 'system';
    $meta = $typeMeta[$type] ?? $typeMeta['system'];
    return [
        'type' => $type,
        'icon' => $data['icon'] ?? $meta['icon'],
        'iconBg' => $data['icon_bg'] ?? $meta['iconBg'],
        'iconColor' => $data['icon_color'] ?? $meta['iconColor'],
        'title' => $data['title'] ?? $data['subject'] ?? 'Notification',
        'text' => $data['text'] ?? $data['message'] ?? $data['body'] ?? '',
        'time' => $notif->created_at->diffForHumans(),
        'unread' => $notif->read_at === null,
    ];
})->values()->toArray();
@endphp
<script>
  const notifications = @json($notificationsJson);

  let currentFilter = 'all';

  function setFilter(el, filter) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    currentFilter = filter;
    renderNotifications();
  }

  function renderNotifications() {
    const filtered = notifications.filter(n => {
      if (currentFilter === 'all') return true;
      if (currentFilter === 'unread') return n.unread;
      return n.type === currentFilter;
    });
    const container = document.getElementById('notifList');
    if (!filtered.length) {
      container.innerHTML = '<div class="text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-bell-slash" style="font-size:48px;display:block;margin-bottom:12px;"></i>{{ __("frontend.vendor.notifications.no_notifications") }}</div>';
      return;
    }
    container.innerHTML = filtered.map((n, i) => {
      const globalIdx = notifications.indexOf(n);
      return `<div class="notif-item${n.unread ? ' unread' : ''}" onclick="openNotifDetail(${globalIdx})">
        <div class="notif-icon" style="background:${n.iconBg};color:${n.iconColor};"><i class="${n.icon}"></i></div>
        <div class="notif-body">
          <div class="notif-title">${n.title}</div>
          <div class="notif-text">${n.text}</div>
          <span class="notif-time">${n.time}</span>
        </div>
        <div class="notif-unread-dot"></div>
      </div>`;
    }).join('');
  }

  function openNotifDetail(idx) {
    const n = notifications[idx];
    Swal.fire({
      title: n.title,
      html: '<div style="text-align:left;color:#64748b;font-size:14px;line-height:1.6;">' + n.text + '</div><div style="text-align:left;margin-top:10px;font-size:12px;color:#94a3b8;"><i class="fa-solid fa-clock me-1"></i>' + n.time + '</div>',
      icon: 'info',
      confirmButtonColor: 'var(--v-accent)',
      confirmButtonText: '{{ __("frontend.vendor.notifications.got_it") }}',
      showCancelButton: n.unread,
      cancelButtonColor: '#64748b',
      cancelButtonText: '{{ __("frontend.vendor.notifications.mark_as_read") }}',
    }).then(r => {
      if (r.dismiss === Swal.DismissReason.cancel) {
        n.unread = false;
        renderNotifications();
        Swal.fire({ title: '{{ __("frontend.vendor.notifications.marked_read") }}', timer: 1000, showConfirmButton: false, icon: 'success' });
      }
    });
  }

  function markAllRead() {
    fetch('{{ route('vendor.notifications.read') }}', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
    notifications.forEach(n => n.unread = false);
    renderNotifications();
    Swal.fire({ title: '{{ __("frontend.vendor.notifications.all_read") }}', text: '{{ __("frontend.vendor.notifications.all_read_text") }}', icon: 'success', timer: 1500, showConfirmButton: false });
  }

  renderNotifications();
</script>
@endpush
