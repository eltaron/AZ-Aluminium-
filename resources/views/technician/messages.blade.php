@extends('layouts.technician')

@section('title', __('frontend.technician.messages.title'))

@push('styles')
<style>
  :root { --t-primary: #0f172a; --t-accent: #0891b2; --t-accent-hover: #0e7490; --t-success: #10b981; --t-warning: #f59e0b; --t-danger: #ef4444; }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  .messages-layout { display: flex; gap: 0; background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.06); overflow: hidden; min-height: 600px; }
  .msg-sidebar { width: 35%; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; background: #fafbfc; }
  .msg-sidebar-header { padding: 18px 16px; border-bottom: 1px solid #e2e8f0; }
  .msg-sidebar-header h3 { font-size: 15px; font-weight: 600; color: var(--t-primary); margin: 0; }
  .msg-sidebar-header p { font-size: 12px; color: #94a3b8; margin: 2px 0 0; }
  .msg-list { flex: 1; overflow-y: auto; }
  .msg-list-item { display: flex; align-items: flex-start; gap: 12px; padding: 16px; cursor: pointer; transition: .2s; border-left: 3px solid transparent; border-bottom: 1px solid #f1f5f9; }
  .msg-list-item:hover { background: #f8fafc; }
  .msg-list-item.selected { border-left-color: var(--t-accent); background: #f0fdfe; }
  .msg-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--t-accent); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; flex-shrink: 0; }
  .msg-avatar.ops { background: var(--t-warning); }
  .msg-avatar.admin { background: var(--t-success); }
  .msg-avatar.hr { background: #8b5cf6; }
  .msg-preview { flex: 1; min-width: 0; }
  .msg-preview .mp-header { display: flex; align-items: center; gap: 8px; margin-bottom: 2px; }
  .msg-preview .mp-header .mp-sender { font-size: 13px; font-weight: 600; color: var(--t-primary); }
  .msg-preview .mp-header .mp-time { font-size: 11px; color: #94a3b8; margin-left: auto; white-space: nowrap; }
  .msg-preview .mp-role { font-size: 11px; color: #94a3b8; }
  .msg-preview .mp-text { font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
  .unread-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--t-accent); flex-shrink: 0; margin-top: 4px; }
  .msg-detail { flex: 1; display: flex; flex-direction: column; }
  .msg-detail-header { padding: 20px 24px; border-bottom: 1px solid #e2e8f0; }
  .msg-detail-header .md-sender { font-size: 16px; font-weight: 600; color: var(--t-primary); }
  .msg-detail-header .md-role { font-size: 12px; color: #94a3b8; }
  .msg-detail-header .md-date { font-size: 12px; color: #94a3b8; margin-top: 2px; }
  .msg-body { flex: 1; padding: 24px; overflow-y: auto; }
  .msg-body p { font-size: 14px; color: #334155; line-height: 1.7; }
  .msg-reply { padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; gap: 10px; align-items: flex-end; }
  .msg-reply textarea { flex: 1; min-height: 44px; max-height: 100px; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; font-family: 'Poppins', sans-serif; font-size: 13px; resize: vertical; outline: none; transition: .2s; }
  .msg-reply textarea:focus { border-color: var(--t-accent); box-shadow: 0 0 0 3px rgba(8,145,178,.1); }
  .msg-reply .btn-send { padding: 10px 20px; border-radius: 10px; border: none; background: var(--t-accent); color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; transition: .2s; white-space: nowrap; }
  .msg-reply .btn-send:hover { background: var(--t-accent-hover); }
  .msg-back-btn { display: none; }
  @media (max-width: 992px) {
    .msg-sidebar { width: 100%; }
    .msg-detail { display: none; }
    .msg-detail.show { display: flex; }
    .msg-sidebar.hide { display: none; }
    .msg-back-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border: none; background: transparent; color: var(--t-accent); font-size: 13px; font-weight: 500; cursor: pointer; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.technician.messages.title') }}</h2>
        <p>{{ __('frontend.technician.messages.subtitle') }}</p>
    </div>

    <section class="messages-layout" id="messagesLayout">
        <div class="msg-sidebar" id="msgSidebar">
            <div class="msg-sidebar-header">
                <h3>{{ __('frontend.technician.messages.inbox') }}</h3>
                <p id="unreadCount">{{ $tickets->filter(fn($t) => !$t->read_at)->count() }} {{ __('frontend.technician.messages.unread') }}</p>
            </div>
            <div class="msg-list" id="msgList">
                @forelse($tickets as $ticket)
                @php
                    $lastMessage = $ticket->messages?->last();
                    $customer = $ticket->customer;
                    $senderName = $customer->contact_name ?? $customer->company_name ?? $ticket->subject;
                    $words = explode(' ', $senderName);
                    $initials = strtoupper(($words[0][0] ?? '') . ($words[1][0] ?? ''));
                @endphp
                <div class="msg-list-item" onclick="selectTicket({{ $ticket->id }})">
                    <div class="msg-avatar">{{ $initials ?: '?' }}</div>
                    <div class="msg-preview">
                        <div class="mp-header">
                            <span class="mp-sender">{{ $senderName }}</span>
                            <span class="mp-time">{{ $ticket->created_at ? \Carbon\Carbon::parse($ticket->created_at)->diffForHumans() : '' }}</span>
                        </div>
                        <div class="mp-role">{{ $ticket->subject }}</div>
                        <div class="mp-text">{{ $lastMessage->body ?? $lastMessage->message ?? $ticket->subject }}</div>
                    </div>
                    @if(!$ticket->read_at)
                    <div class="unread-dot"></div>
                    @endif
                </div>
                @empty
                <div style="text-align:center;padding:40px 20px;color:#94a3b8;">
                    <i class="fa-solid fa-envelope-open" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    <p>{{ __('frontend.technician.messages.no_messages') }}</p>
                </div>
                @endforelse
            </div>
        </div>
        <div class="msg-detail" id="msgDetail">
            <div class="msg-detail-header" id="detailHeader">
                <button class="msg-back-btn" id="msgBackBtn" onclick="showSidebar()"><i class="fas fa-arrow-left"></i> {{ __('frontend.technician.messages.back') }}</button>
                <div class="md-sender" id="mdSender"></div>
                <div class="md-role" id="mdRole"></div>
                <div class="md-date" id="mdDate"></div>
            </div>
            <div class="msg-body" id="msgBody"></div>
            <div class="msg-reply">
                <textarea id="replyText" placeholder="{{ __('frontend.technician.messages.type_reply') }}" rows="1"></textarea>
                <button class="btn-send" onclick="sendReply()"><i class="fas fa-paper-plane"></i> {{ __('frontend.technician.messages.send') }}</button>
            </div>
        </div>
    </section>
</div>

<footer class="t-footer">
    <div class="footer-inner">
        <div class="fi-copy"><i class="fa-solid fa-hard-hat"></i> &copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</div>
        <div class="fi-links"><a href="{{ route('privacy-policy') }}">{{ __('frontend.nav.privacy') }}</a><span class="fi-dot"></span><a href="{{ route('terms') }}">{{ __('frontend.nav.terms') }}</a><span class="fi-dot"></span><a href="{{ route('contact') }}">{{ __('frontend.footer.support') }}</a></div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
  const tickets = @json($tickets->items());

  let selectedId = null;

  function renderList() {
    const container = document.getElementById('msgList');
    const unread = tickets.filter(t => !t.read_at).length;
    document.getElementById('unreadCount').textContent = unread + ' {{ __('frontend.technician.messages.unread') }}';
    container.innerHTML = tickets.map(t => {
      const lastMsg = t.messages && t.messages.length > 0 ? t.messages[t.messages.length - 1] : null;
      const senderName = t.customer?.contact_name ?? t.customer?.company_name ?? t.subject ?? 'Unknown';
      const words = senderName.split(' ');
      const initials = ((words[0]?.[0] ?? '') + (words[1]?.[0] ?? '')).toUpperCase() || '?';
      return '<div class="msg-list-item ' + (t.id === selectedId ? 'selected' : '') + '" onclick="selectTicket(' + t.id + ')">' +
        '<div class="msg-avatar">' + initials + '</div>' +
        '<div class="msg-preview">' +
          '<div class="mp-header">' +
            '<span class="mp-sender">' + senderName + '</span>' +
            '<span class="mp-time">' + (t.created_at ? new Date(t.created_at).toLocaleDateString() : '') + '</span>' +
          '</div>' +
          '<div class="mp-role">' + (t.subject ?? '') + '</div>' +
          '<div class="mp-text">' + (lastMsg?.body ?? lastMsg?.message ?? t.subject ?? '') + '</div>' +
        '</div>' +
        (!t.read_at ? '<div class="unread-dot"></div>' : '') +
      '</div>';
    }).join('');
  }

  function selectTicket(id) {
    selectedId = id;
    const t = tickets.find(tk => tk.id === id);
    if (!t) return;
    if (!t.read_at) t.read_at = new Date().toISOString();
    const senderName = t.customer?.contact_name ?? t.customer?.company_name ?? t.subject ?? 'Unknown';
    document.getElementById('mdSender').textContent = senderName;
    document.getElementById('mdRole').textContent = t.subject ?? '';
    document.getElementById('mdDate').textContent = '';
    const msgs = (t.messages || []).map(m =>
      '<p style="margin-bottom:12px;padding:10px 14px;background:#f8fafc;border-radius:8px;">' +
        '<strong>' + (m.sender ?? senderName) + '</strong>' +
        ' <span style="color:#94a3b8;font-size:11px;">' + (m.created_at ? new Date(m.created_at).toLocaleString() : '') + '</span><br>' +
        (m.body ?? m.message ?? '') +
      '</p>'
    ).join('') || '<p style="color:#94a3b8;">{{ __('frontend.technician.messages.no_messages_thread') }}</p>';
    document.getElementById('msgBody').innerHTML = msgs;
    renderList();
    if (window.innerWidth <= 992) {
      document.getElementById('msgSidebar').classList.add('hide');
      document.getElementById('msgDetail').classList.add('show');
    }
  }

  function showSidebar() {
    document.getElementById('msgSidebar').classList.remove('hide');
    document.getElementById('msgDetail').classList.remove('show');
  }

  function sendReply() {
    const text = document.getElementById('replyText').value.trim();
    if (!text || !selectedId) return;
    fetch('{{ route('technician.tickets.reply', ['ticket' => '__ID__']) }}'.replace('__ID__', selectedId), {
      method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      body: JSON.stringify({ message: text })
    }).then(r => r.json()).then(d => {
      if (d.success) {
        const t = tickets.find(tk => tk.id === selectedId);
        if (t) { if (!t.messages) t.messages = []; t.messages.push({ body: text, sender: 'You', created_at: new Date().toISOString() }); }
        document.getElementById('replyText').value = '';
        selectTicket(selectedId);
        Swal.fire({ icon: 'success', title: '{{ __('frontend.technician.messages.sent_title') }}', text: '{{ __('frontend.technician.messages.sent_message') }}', background: '#0f172a', color: '#f1f5f9', confirmButtonColor: '#0891b2', timer: 2000, showConfirmButton: false });
      } else {
        Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: d.message || '{{ __('frontend.technician.messages.failed') }}' });
      }
    }).catch(() => Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}' }));
  }

  document.addEventListener('DOMContentLoaded', () => {
    if (tickets.length > 0) selectTicket(tickets[0].id);
  });
</script>
@endpush
