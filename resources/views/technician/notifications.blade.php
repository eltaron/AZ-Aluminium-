@extends('layouts.technician')

@section('title', __('frontend.technician.notifications.title'))

@push('styles')
<style>
  .nt-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
  .nt-stat { background: #fff; border-radius: 14px; padding: 16px 18px; box-shadow: 0 1px 3px rgba(0,0,0,.04); display: flex; align-items: center; gap: 14px; transition: .35s; }
  .nt-stat:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); transform: translateY(-2px); }
  .nt-stat .ns-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
  .nt-stat .ns-icon.c1 { background: linear-gradient(135deg,#ecfeff,#cffafe); color: var(--t-accent); }
  .nt-stat .ns-icon.c2 { background: linear-gradient(135deg,#fef3c7,#fde68a); color: var(--t-warning); }
  .nt-stat .ns-icon.c3 { background: linear-gradient(135deg,#d1fae5,#a7f3d0); color: var(--t-success); }
  .nt-stat .ns-icon.c4 { background: linear-gradient(135deg,#fef2f2,#fecaca); color: var(--t-danger); }
  .nt-stat .ns-num { font-size: 22px; font-weight: 700; color: var(--t-primary); line-height: 1; }
  .nt-stat .ns-lbl { font-size: 10px; color: #64748b; }
  .nt-filters { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
  .nt-filters .nf-group { display: flex; gap: 6px; flex-wrap: wrap; }
  .nt-filters .nf-btn { padding: 8px 18px; border-radius: 20px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: .3s; background: #f1f5f9; color: #64748b; display: flex; align-items: center; gap: 6px; }
  .nt-filters .nf-btn i { font-size: 12px; }
  .nt-filters .nf-btn:hover { background: #e2e8f0; }
  .nt-filters .nf-btn.active { background: linear-gradient(135deg,var(--t-accent),#06b6d4); color: #fff; box-shadow: 0 3px 10px rgba(8,145,178,.25); }
  .nt-filters .nf-mark { font-size: 12px; color: var(--t-accent); background: none; border: none; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: .2s; padding: 8px 14px; border-radius: 10px; }
  .nt-filters .nf-mark:hover { background: var(--t-accent-light); }
  .nt-list { display: flex; flex-direction: column; gap: 12px; }
  .nt-item { display: flex; gap: 16px; padding: 18px 22px; background: #fff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,.04); transition: all .35s cubic-bezier(.4,0,.2,1); cursor: pointer; align-items: flex-start; position: relative; overflow: hidden; }
  .nt-item:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); transform: translateY(-2px); }
  .nt-item.unread::before { content: ''; position: absolute; left: 0; top: 10px; bottom: 10px; width: 4px; border-radius: 0 4px 4px 0; background: var(--t-accent); box-shadow: 0 0 12px rgba(8,145,178,.3); }
  .nt-item .ni-dot { display: none; }
  .nt-item.unread .ni-dot { display: block; width: 8px; height: 8px; border-radius: 50%; background: var(--t-accent); flex-shrink: 0; margin-top: 6px; }
  .nt-item .ni-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
  .nt-item .ni-icon.info { background: linear-gradient(135deg,#e0f2fe,#bae6fd); color: #0284c7; }
  .nt-item .ni-icon.alert { background: linear-gradient(135deg,#fef3c7,#fde68a); color: #d97706; }
  .nt-item .ni-icon.success { background: linear-gradient(135deg,#d1fae5,#a7f3d0); color: #059669; }
  .nt-item .ni-icon.warning { background: linear-gradient(135deg,#fee2e2,#fecaca); color: #dc2626; }
  .nt-item .ni-body { flex: 1; min-width: 0; }
  .nt-item .ni-body .ni-title { font-weight: 600; font-size: 14px; color: var(--t-primary); margin: 0 0 2px; display: flex; align-items: center; gap: 8px; }
  .nt-item .ni-body .ni-title .ni-badge { padding: 1px 10px; border-radius: 10px; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
  .nt-item .ni-body .ni-title .ni-badge.b-schedule { background: #e0f2fe; color: #0284c7; }
  .nt-item .ni-body .ni-title .ni-badge.b-project { background: #d1fae5; color: #059669; }
  .nt-item .ni-body .ni-title .ni-badge.b-admin { background: #f3e8ff; color: #7c3aed; }
  .nt-item .ni-body .ni-text { font-size: 13px; color: #64748b; margin: 0; line-height: 1.6; }
  .nt-item .ni-time { font-size: 11px; color: #94a3b8; white-space: nowrap; flex-shrink: 0; padding: 2px 10px; background: #f8fafc; border-radius: 6px; align-self: flex-start; }
  .nt-empty { text-align: center; padding: 60px 20px; color: #94a3b8; }
  .nt-empty i { font-size: 48px; margin-bottom: 16px; color: #cbd5e1; }
  @media (max-width:992px) { .nt-stats { grid-template-columns: repeat(2,1fr); } }
  @media (max-width:576px) {
    .nt-stats { grid-template-columns: 1fr; }
    .nt-item { flex-wrap: wrap; }
    .nt-item .ni-time { width: 100%; text-align: right; margin-top: 4px; }
    .nt-filters .nf-group { overflow-x: auto; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="ph-left">
            <h2>{{ __('frontend.technician.notifications.title') }}</h2>
            <p>{{ __('frontend.technician.notifications.subtitle') }}</p>
        </div>
        <div class="ph-badge"><i class="fa-solid fa-bell"></i> {{ $notifications->count() }} {{ __('frontend.technician.notifications.total') }}</div>
    </div>

    <div class="nt-stats">
        <div class="nt-stat">
            <div class="ns-icon c1"><i class="fa-solid fa-calendar-check"></i></div>
            <div><span class="ns-num">{{ $notifications->where('type', 'schedule')->count() }}</span><br><span class="ns-lbl">{{ __('frontend.technician.notifications.schedule') }}</span></div>
        </div>
        <div class="nt-stat">
            <div class="ns-icon c2"><i class="fa-solid fa-clock"></i></div>
            <div><span class="ns-num">{{ $notifications->filter(fn($n) => !$n->read_at && !($n->is_read ?? false))->count() }}</span><br><span class="ns-lbl">{{ __('frontend.technician.notifications.unread') }}</span></div>
        </div>
        <div class="nt-stat">
            <div class="ns-icon c3"><i class="fa-solid fa-hard-hat"></i></div>
            <div><span class="ns-num">{{ $notifications->where('type', 'project')->count() }}</span><br><span class="ns-lbl">{{ __('frontend.technician.notifications.projects') }}</span></div>
        </div>
        <div class="nt-stat">
            <div class="ns-icon c4"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div><span class="ns-num">{{ $notifications->where('type', 'admin')->count() }}</span><br><span class="ns-lbl">{{ __('frontend.technician.notifications.admin') }}</span></div>
        </div>
    </div>

    <div class="nt-filters">
        <div class="nf-group">
            <button class="nf-btn active" data-filter="all"><i class="fa-solid fa-list"></i> {{ __('frontend.technician.notifications.all') }}</button>
            <button class="nf-btn" data-filter="unread"><i class="fa-solid fa-circle"></i> {{ __('frontend.technician.notifications.unread') }}</button>
            <button class="nf-btn" data-filter="schedule"><i class="fa-solid fa-calendar"></i> {{ __('frontend.technician.notifications.schedule') }}</button>
            <button class="nf-btn" data-filter="project"><i class="fa-solid fa-hard-hat"></i> {{ __('frontend.technician.notifications.projects') }}</button>
            <button class="nf-btn" data-filter="admin"><i class="fa-solid fa-user-tie"></i> {{ __('frontend.technician.notifications.admin') }}</button>
        </div>
        <button class="nf-mark" onclick="markAllRead()"><i class="fa-solid fa-check-circle"></i> {{ __('frontend.technician.notifications.mark_all_read') }}</button>
    </div>

    <div class="nt-list" id="ntList"></div>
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
  const notifications = @json($notifications->values());
  let currentFilter = 'all';
  const badgeMap = { schedule: 'b-schedule', project: 'b-project', admin: 'b-admin' };
  const iconLabels = { schedule: 'Schedule', project: 'Project', admin: 'Admin' };
  const iconClassMap = { schedule: 'info', project: 'success', admin: 'alert' };
  const iconFaMap = { schedule: 'fa-calendar-check', project: 'fa-hard-hat', admin: 'fa-user-tie' };

  function renderNotifications(filter) {
    const list = document.getElementById('ntList');
    let filtered = filter === 'all' ? notifications : notifications.filter(n => n.type === filter || (filter === 'unread' && !n.read_at && !n.is_read));
    if (!filtered.length) {
      list.innerHTML = '<div class="nt-empty"><i class="fa-solid fa-bell-slash"></i><p>No ' + (filter === 'all' ? '' : filter) + ' notifications</p></div>';
      return;
    }
    list.innerHTML = filtered.map(n => {
      const isUnread = !n.read_at && !n.is_read;
      const iconCls = iconClassMap[n.type] || 'info';
      const iconFa = iconFaMap[n.type] || 'fa-bell';
      return '<div class="nt-item' + (isUnread ? ' unread' : '') + '" onclick="markRead(' + n.id + ')">' +
        '<div class="ni-icon ' + iconCls + '"><i class="fa-solid ' + iconFa + '"></i></div>' +
        '<div class="ni-body">' +
          '<div class="ni-title">' + (n.title ?? '') + ' <span class="ni-badge ' + (badgeMap[n.type] || 'b-schedule') + '">' + (iconLabels[n.type] || '') + '</span></div>' +
          '<p class="ni-text">' + (n.message ?? n.text ?? '') + '</p>' +
        '</div>' +
        '<span class="ni-time">' + (n.created_at ? new Date(n.created_at).toLocaleDateString() : '') + '</span>' +
      '</div>';
    }).join('');
  }

  function markRead(id) {
    fetch('{{ route('technician.notifications.read', ['id' => '__ID__']) }}'.replace('__ID__', id), {
      method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });
    const n = notifications.find(x => x.id === id);
    if (n) { n.read_at = new Date().toISOString(); n.is_read = true; }
    renderNotifications(currentFilter);
  }

  function markAllRead() {
    fetch('{{ route('technician.notifications.read-all') }}', {
      method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });
    notifications.forEach(n => { n.read_at = new Date().toISOString(); n.is_read = true; });
    renderNotifications(currentFilter);
  }

  document.querySelectorAll('.nf-btn').forEach(tab => {
    tab.addEventListener('click', function() {
      document.querySelectorAll('.nf-btn').forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      currentFilter = this.dataset.filter;
      renderNotifications(currentFilter);
    });
  });

  renderNotifications('all');
</script>
@endpush
