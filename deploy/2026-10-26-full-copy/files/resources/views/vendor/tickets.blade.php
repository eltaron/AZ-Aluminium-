@extends('layouts.vendor')

@section('title', __('frontend.vendor.tickets.title'))

@push('styles')
<style>
  .toolbar-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
  .search-wrap { position: relative; flex: 1; min-width: 220px; max-width: 380px; }
  .search-wrap input {
    width: 100%; padding: 10px 16px 10px 40px; border-radius: 12px;
    border: 2px solid #e2e8f0; background: #fff; font-size: 13px; font-weight: 500;
    transition: .25s; outline: none; font-family: 'Poppins', sans-serif;
  }
  .search-wrap input:focus { border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,.1); }
  .search-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 15px; }

  .filter-group { display: flex; gap: 6px; flex-wrap: wrap; }
  .filter-btn {
    padding: 8px 18px; border-radius: 50px; border: 2px solid #e2e8f0;
    background: #fff; font-size: 12px; font-weight: 600; color: var(--v-primary);
    transition: .25s; cursor: pointer; font-family: 'Poppins', sans-serif;
  }
  .filter-btn:hover { border-color: var(--v-accent); color: var(--v-accent); }
  .filter-btn.active { background: var(--v-accent); border-color: var(--v-accent); color: #fff; }

  .btn-emerald {
    background: var(--v-accent); color: #fff; border: none; padding: 10px 24px;
    border-radius: 12px; font-size: 13px; font-weight: 600; transition: .25s;
    font-family: 'Poppins', sans-serif; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-emerald:hover { background: var(--v-accent-hover); color: #fff; }
  .btn-emerald-sm { padding: 7px 16px; font-size: 11px; border-radius: 8px; }

  .ticket-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
    padding: 20px 22px; transition: .3s; cursor: pointer; margin-bottom: 12px;
  }
  .ticket-card:hover { border-color: var(--v-accent); box-shadow: 0 4px 20px rgba(0,0,0,.04); }
  .tc-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
  .tc-ref { font-weight: 700; font-size: 14px; color: var(--v-primary); }
  .tc-date { font-size: 11px; color: #94a3b8; font-weight: 500; }
  .tc-subject { font-weight: 600; font-size: 15px; color: var(--v-primary); margin-bottom: 4px; }
  .tc-customer { font-size: 12px; color: #64748b; margin-bottom: 10px; }
  .tc-customer i { margin-right: 4px; }
  .tc-bottom { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap; }
  .tc-msgs { font-size: 11px; color: #94a3b8; margin-left: auto; }
  .tc-msgs i { margin-right: 3px; }
  .tc-preview { font-size: 12px; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

  .prio-low { background: #f1f5f9; color: #475569; }
  .prio-medium { background: #fef3c7; color: #92400e; }
  .prio-high { background: #fee2e2; color: #991b1b; }
  .prio-urgent { background: #fce7f3; color: #9d174d; }
  .prio-badge {
    font-size: 10px; font-weight: 700; padding: 3px 12px; border-radius: 50px;
    text-transform: uppercase; letter-spacing: .5px;
  }

  .status-badge { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; }
  .status-badge.open { background: #dbeafe; color: #1e40af; }
  .status-badge.in-progress { background: #fef3c7; color: #92400e; }
  .status-badge.resolved { background: #d1fae5; color: #065f46; }

  .modal-content { border-radius: 18px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,.1); }
  .modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 24px; }
  .modal-header .modal-title { font-weight: 700; color: var(--v-primary); font-size: 17px; }
  .modal-body { padding: 24px; }
  .modal-footer { border-top: 1px solid #f1f5f9; padding: 16px 24px; gap: 8px; }

  .ticket-meta { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9; font-size: 12px; color: #64748b; }
  .ticket-meta span { display: flex; align-items: center; gap: 6px; }

  .chat-conversation { max-height: 400px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; padding: 4px 0; }
  .chat-conversation::-webkit-scrollbar { width: 4px; }
  .chat-conversation::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
  .chat-msg { display: flex; gap: 10px; max-width: 85%; }
  .chat-msg.customer { align-self: flex-start; }
  .chat-msg.vendor { align-self: flex-end; flex-direction: row-reverse; }
  .chat-msg .msg-avatar { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 11px; color: #fff; }
  .chat-msg .msg-body { background: #f1f5f9; padding: 12px 16px; border-radius: 14px; }
  .chat-msg.vendor .msg-body { background: var(--v-accent); color: #fff; }
  .chat-msg .msg-body .msg-name { font-size: 11px; font-weight: 600; margin-bottom: 2px; }
  .chat-msg.customer .msg-body .msg-name { color: var(--v-primary); }
  .chat-msg.vendor .msg-body .msg-name { color: rgba(255,255,255,.8); }
  .chat-msg .msg-body .msg-text { font-size: 13px; line-height: 1.5; }
  .chat-msg .msg-body .msg-time { font-size: 10px; color: #94a3b8; margin-top: 4px; display: block; }
  .chat-msg.vendor .msg-body .msg-time { color: rgba(255,255,255,.6); }

  .modal-footer .reply-area { display: flex; gap: 8px; width: 100%; align-items: flex-end; }
  .modal-footer .reply-area textarea {
    flex: 1; border-radius: 12px; border: 2px solid #e2e8f0; padding: 10px 14px;
    font-size: 13px; resize: none; outline: none; transition: .25s; font-family: 'Poppins', sans-serif;
  }
  .modal-footer .reply-area textarea:focus { border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,.1); }
  .modal-footer .reply-actions { display: flex; gap: 6px; flex-shrink: 0; }

  .form-custom { border-radius: 12px; border: 2px solid #e2e8f0; padding: 10px 14px; font-size: 13px; font-weight: 500; transition: .25s; outline: none; font-family: 'Poppins', sans-serif; }
  .form-custom:focus { border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,.1); }

  .pagination-wrap { margin-top: 24px; display: flex; justify-content: center; }

  @media (max-width: 576px) {
    .ticket-card { padding: 16px; }
    .toolbar-row { flex-direction: column; align-items: stretch; }
    .search-wrap { max-width: none; }
    .chat-msg { max-width: 95%; }
    .modal-footer .reply-area { flex-direction: column; }
    .modal-footer .reply-actions { align-self: flex-end; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.vendor.tickets.title') }}</h2>
        <p>{{ __('frontend.vendor.tickets.subtitle') }}</p>
    </div>

    <div class="toolbar-row">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="{{ __('frontend.vendor.tickets.search_placeholder') }}" oninput="renderTickets()" />
        </div>
        <div class="filter-group">
            <button class="filter-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.vendor.tickets.all') }}</button>
            <button class="filter-btn" data-filter="open" onclick="setFilter(this,'open')">{{ __('frontend.vendor.tickets.open') }}</button>
            <button class="filter-btn" data-filter="in-progress" onclick="setFilter(this,'in-progress')">{{ __('frontend.vendor.tickets.in_progress') }}</button>
            <button class="filter-btn" data-filter="resolved" onclick="setFilter(this,'resolved')">{{ __('frontend.vendor.tickets.resolved') }}</button>
        </div>
        <button class="btn-emerald" onclick="openNewTicketModal()"><i class="fa-solid fa-plus"></i> {{ __('frontend.vendor.tickets.new_ticket') }}</button>
    </div>

    <div id="ticketList"></div>

    <div class="pagination-wrap">
        {{ $tickets->links() }}
    </div>
</div>

<footer class="v-footer">
    <span>&copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</span>
    <span>{{ __('frontend.layout.vendor_portal') }} <i class="fa-solid fa-circle" style="font-size:6px;color:var(--v-accent);margin:0 6px;"></i> Powered by AZ Platform</span>
</footer>

<div class="modal fade" id="ticketDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailTitle">{{ __('frontend.vendor.tickets.ticket') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="ticket-meta" id="ticketMeta"></div>
                <div class="chat-conversation" id="chatConversation"></div>
            </div>
            <div class="modal-footer" id="detailFooter">
                <div class="reply-area">
                    <textarea id="replyText" placeholder="{{ __('frontend.vendor.tickets.type_reply') }}" rows="2"></textarea>
                    <div class="reply-actions">
                        <button class="btn-emerald btn-emerald-sm" onclick="sendReply()"><i class="fa-solid fa-paper-plane"></i> {{ __('frontend.vendor.tickets.send') }}</button>
                        <button class="btn btn-outline-secondary btn-sm" style="border-radius:8px;font-weight:600;font-size:11px;padding:7px 16px;" onclick="closeTicket()">{{ __('frontend.vendor.tickets.close_ticket') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('frontend.vendor.tickets.new_support_ticket') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="newTicketForm" onsubmit="createNewTicket(event)">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:var(--v-primary);">{{ __('frontend.vendor.tickets.subject') }}</label>
                        <select class="form-select form-custom" id="ntSubject" required>
                            <option value="">{{ __('frontend.vendor.tickets.select_subject') }}</option>
                            <option value="Product Issue">{{ __('frontend.vendor.tickets.product_issue') }}</option>
                            <option value="Installation Problem">{{ __('frontend.vendor.tickets.installation_problem') }}</option>
                            <option value="Billing / Invoice">{{ __('frontend.vendor.tickets.billing_invoice') }}</option>
                            <option value="Delivery Issue">{{ __('frontend.vendor.tickets.delivery_issue') }}</option>
                            <option value="Documentation Request">{{ __('frontend.vendor.tickets.documentation_request') }}</option>
                            <option value="General Inquiry">{{ __('frontend.vendor.tickets.general_inquiry') }}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:var(--v-primary);">{{ __('frontend.vendor.tickets.priority') }}</label>
                        <select class="form-select form-custom" id="ntPriority" required>
                            <option value="low">{{ __('frontend.vendor.tickets.low') }}</option>
                            <option value="medium" selected>{{ __('frontend.vendor.tickets.medium') }}</option>
                            <option value="high">{{ __('frontend.vendor.tickets.high') }}</option>
                            <option value="urgent">{{ __('frontend.vendor.tickets.urgent') }}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:var(--v-primary);">{{ __('frontend.vendor.tickets.customer_name') }}</label>
                        <input type="text" class="form-control form-custom" id="ntCustomer" placeholder="{{ __('frontend.vendor.tickets.customer_name_placeholder') }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:var(--v-primary);">{{ __('frontend.vendor.tickets.order_reference') }}</label>
                        <input type="text" class="form-control form-custom" id="ntOrderRef" placeholder="{{ __('frontend.vendor.tickets.order_ref_placeholder') }}" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:var(--v-primary);">{{ __('frontend.vendor.tickets.message') }}</label>
                        <textarea class="form-control form-custom" id="ntMessage" rows="4" placeholder="{{ __('frontend.vendor.tickets.message_placeholder') }}" required></textarea>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-outline-secondary" style="border-radius:12px;font-weight:600;font-size:12px;padding:10px 20px;" data-bs-dismiss="modal">{{ __('frontend.vendor.tickets.cancel') }}</button>
                        <button type="submit" class="btn-emerald">{{ __('frontend.vendor.tickets.create_ticket') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
$colors = ['#1e40af', '#065f46', '#92400e', '#6b21a8', '#15803d', '#be185d', '#1d4ed8', '#a16207'];

$ticketsJson = $tickets->map(function($ticket) use ($colors) {
    $customerName = $ticket->customer->contact_name ?? $ticket->customer->company_name ?? 'Unknown';
    $words = explode(' ', trim($customerName));
    $initials = strtoupper(substr($words[0] ?? '', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? '', 1, 1)));
    $idx = abs(crc32($customerName)) % count($colors);
    $statusMap = ['open' => 'open', 'in_progress' => 'in-progress', 'resolved' => 'resolved', 'closed' => 'resolved'];
    $badgeMap = ['open' => __('frontend.portal.open'), 'in_progress' => __('frontend.portal.in_progress'), 'resolved' => __('frontend.portal.resolved'), 'closed' => __('frontend.portal.resolved')];
    $prioMap = ['low' => __('frontend.portal.low'), 'medium' => __('frontend.portal.medium'), 'high' => __('frontend.portal.high'), 'urgent' => __('frontend.portal.urgent')];
    $prioClsMap = ['low' => 'prio-low', 'medium' => 'prio-medium', 'high' => 'prio-high', 'urgent' => 'prio-urgent'];
    $st = $ticket->status;
    $statusKey = $statusMap[$st] ?? 'open';
    $messages = $ticket->messages->map(function($msg) {
        $isVendor = $msg->user_id !== null;
        return [
            'from' => $isVendor ? 'vendor' : 'customer',
            'name' => $isVendor ? ($msg->user->name ?? 'Support') : ($msg->ticket->customer->contact_name ?? $msg->ticket->customer->company_name ?? 'Customer'),
            'text' => $msg->message ?? $msg->text ?? '',
            'time' => $msg->created_at->format('d M Y, H:i'),
        ];
    })->values()->toArray();
    return [
        'ref' => 'TKT-' . str_pad($ticket->id, 4, '0', STR_PAD_LEFT),
        'customer' => $customerName,
        'subject' => $ticket->subject ?? $ticket->title ?? 'Support Ticket',
        'status' => $statusKey,
        'badge' => $badgeMap[$st] ?? 'Open',
        'badgeClass' => $statusKey,
        'priority' => $ticket->priority ?? 'medium',
        'priorityLabel' => $prioMap[$ticket->priority] ?? 'Medium',
        'prioClass' => $prioClsMap[$ticket->priority] ?? 'prio-medium',
        'date' => $ticket->created_at->format('d M Y'),
        'orderRef' => $ticket->order?->order_number ?? 'N/A',
        'messages' => $messages,
    ];
})->values()->toArray();
@endphp
<script>
  const tickets = @json($ticketsJson);

  let currentFilter = 'all';
  let currentTicketIndex = -1;

  function setFilter(el, filter) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    currentFilter = filter;
    renderTickets();
  }

  function renderTickets() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const filtered = tickets.filter((t, i) => {
      t._idx = i;
      if (currentFilter !== 'all' && t.status !== currentFilter) return false;
      if (q && !t.ref.toLowerCase().includes(q) && !t.customer.toLowerCase().includes(q) && !t.subject.toLowerCase().includes(q)) return false;
      return true;
    });
    const container = document.getElementById('ticketList');
    if (!filtered.length) {
      container.innerHTML = '<div class="text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-inbox" style="font-size:48px;display:block;margin-bottom:12px;"></i>{{ __('frontend.vendor.tickets.no_tickets') }}</div>';
      return;
    }
    container.innerHTML = filtered.map(t => {
      const lastMsg = t.messages[t.messages.length - 1];
      const preview = lastMsg ? (lastMsg.text.length > 60 ? lastMsg.text.slice(0, 60) + '...' : lastMsg.text) : '';
      return `<div class="ticket-card" onclick="openTicketDetail(${t._idx})">
        <div class="tc-top">
          <span class="tc-ref">${t.ref}</span>
          <span class="tc-date">${t.date}</span>
        </div>
        <div class="tc-subject">${t.subject}</div>
        <div class="tc-customer"><i class="fa-solid fa-user"></i>${t.customer} <span style="color:#94a3b8;">\u00b7 ${t.orderRef}</span></div>
        <div class="tc-bottom">
          <span class="prio-badge ${t.prioClass}">${t.priorityLabel}</span>
          <span class="status-badge ${t.badgeClass}">${t.badge}</span>
          <span class="tc-msgs"><i class="fa-solid fa-comment"></i>${t.messages.length}</span>
        </div>
        <div class="tc-preview">${preview}</div>
      </div>`;
    }).join('');
  }

  function openTicketDetail(idx) {
    const t = tickets[idx];
    currentTicketIndex = idx;
    document.getElementById('detailTitle').textContent = t.ref;
    document.getElementById('ticketMeta').innerHTML =
      `<span><i class="fa-solid fa-user"></i> Customer: <strong>${t.customer}</strong></span>
       <span><i class="fa-solid fa-file-lines"></i> Subject: <strong>${t.subject}</strong></span>
       <span><i class="fa-solid fa-box"></i> Order: <strong>${t.orderRef}</strong></span>
       <span><i class="fa-solid fa-calendar"></i> ${t.date}</span>`;
    const chat = document.getElementById('chatConversation');
    chat.innerHTML = t.messages.map(m => {
      const initials = m.name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
      const bg = m.from === 'vendor' ? 'var(--v-accent)' : '#64748b';
      return `<div class="chat-msg ${m.from}">
        <div class="msg-avatar" style="background:${bg};">${initials}</div>
        <div class="msg-body">
          <div class="msg-name">${m.name}</div>
          <div class="msg-text">${m.text}</div>
          <span class="msg-time">${m.time}</span>
        </div>
      </div>`;
    }).join('');
    document.getElementById('detailFooter').style.display = t.status === 'resolved' ? 'none' : '';
    const modal = new bootstrap.Modal(document.getElementById('ticketDetailModal'));
    modal.show();
    setTimeout(() => { chat.scrollTop = chat.scrollHeight; }, 100);
  }

  function sendReply() {
    const text = document.getElementById('replyText').value.trim();
    if (!text) { Swal.fire({ title: '{{ __('frontend.vendor.tickets.empty_reply') }}', text: '{{ __('frontend.vendor.tickets.empty_reply_text') }}', icon: 'warning', timer: 1500, showConfirmButton: false }); return; }
    const t = tickets[currentTicketIndex];
    if (!t) return;
    const refNum = parseInt(t.ref.replace('TKT-', ''));
    fetch('{{ route('vendor.tickets.reply', ['ticket' => '__ID__']) }}'.replace('__ID__', refNum), {
        method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ message: text })
    }).then(r => r.json()).then(d => {
        if (d.success) {
            t.messages.push({ from: 'vendor', name: 'Support', text, time: new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) + ', ' + new Date().toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }) });
            if (t.status === 'open') { t.status = 'in-progress'; t.badge = 'In Progress'; t.badgeClass = 'in-progress'; }
            document.getElementById('replyText').value = '';
            openTicketDetail(currentTicketIndex);
            renderTickets();
            Swal.fire({ title: '{{ __('frontend.vendor.tickets.reply_sent') }}', text: d.message, icon: 'success', timer: 1500, showConfirmButton: false });
        } else Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: d.message || '{{ __('frontend.vendor.tickets.failed_reply') }}' });
    }).catch(() => Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}' }));
  }

  function closeTicket() {
    Swal.fire({
      title: '{{ __('frontend.vendor.tickets.close_confirm_title') }}',
      text: tickets[currentTicketIndex].ref,
      icon: 'question', showCancelButton: true, confirmButtonColor: 'var(--v-accent)', cancelButtonColor: '#64748b',
      confirmButtonText: '{{ __('frontend.vendor.tickets.yes_close') }}', cancelButtonText: '{{ __('frontend.vendor.tickets.cancel') }}'
    }).then(r => {
      if (r.isConfirmed) {
        const t = tickets[currentTicketIndex];
        const refNum = parseInt(t.ref.replace('TKT-', ''));
        fetch('{{ route('vendor.tickets.close', ['ticket' => '__ID__']) }}'.replace('__ID__', refNum), {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: '{}'
        }).then(r => { if (!r.ok) throw new Error('failed'); }).then(() => {
            t.status = 'resolved'; t.badge = 'Resolved'; t.badgeClass = 'resolved';
            bootstrap.Modal.getInstance(document.getElementById('ticketDetailModal')).hide();
            renderTickets();
            Swal.fire({ title: '{{ __('frontend.vendor.tickets.ticket_closed') }}', text: t.ref, icon: 'success', timer: 1500, showConfirmButton: false });
        });
      }
    });
  }

  function openNewTicketModal() { new bootstrap.Modal(document.getElementById('newTicketModal')).show(); }

  function createNewTicket(e) {
    e.preventDefault();
    const subject = document.getElementById('ntSubject').value;
    const priority = document.getElementById('ntPriority').value;
    const customer = document.getElementById('ntCustomer').value.trim();
    const orderRef = document.getElementById('ntOrderRef').value.trim() || '';
    const message = document.getElementById('ntMessage').value.trim();
    if (!subject || !customer || !message) { Swal.fire({ title: '{{ __('frontend.vendor.tickets.missing_fields') }}', text: '{{ __('frontend.vendor.tickets.missing_fields_text') }}', icon: 'warning', timer: 1500, showConfirmButton: false }); return; }
    fetch('{{ route('vendor.tickets.create') }}', {
        method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ subject, priority, customer_name: customer, order_ref: orderRef, message })
    }).then(r => r.json()).then(d => {
        if (d.success) {
            bootstrap.Modal.getInstance(document.getElementById('newTicketModal')).hide();
            document.getElementById('newTicketForm').reset();
            location.reload();
        } else Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: d.message || '{{ __('frontend.vendor.tickets.failed_create') }}' });
    }).catch(() => Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}' }));
  }

  renderTickets();
</script>
@endpush
