@extends('layouts.customer')

@section('title', __('frontend.customer.tickets.title'))

@push('styles')
<style>
.controls-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
.controls-bar .search-box { position: relative; max-width: 340px; width: 100%; }
.controls-bar .search-box input { width: 100%; padding: 12px 18px 12px 46px; border-radius: 14px; border: 2px solid #e2e8f0; font-size: 14px; background: #fff; transition: .3s; }
.controls-bar .search-box input:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
.controls-bar .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
.controls-bar .filter-group { display: flex; gap: 8px; flex-wrap: wrap; }
.controls-bar .filter-group .fil-btn { padding: 10px 20px; border-radius: 50px; border: 2px solid #e2e8f0; background: #fff; font-size: 13px; font-weight: 500; color: #64748b; cursor: pointer; transition: .25s; }
.controls-bar .filter-group .fil-btn:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
.controls-bar .filter-group .fil-btn.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }
.controls-bar .btn-new { padding: 12px 28px; border-radius: 14px; background: var(--cta-orange); color: #fff; font-weight: 600; font-size: 14px; border: none; transition: .3s; display: flex; align-items: center; gap: 8px; }
.controls-bar .btn-new:hover { background: #e65a00; transform: translateY(-2px); }

.ticket-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 24px 28px; transition: .3s; cursor: pointer; }
.ticket-card:hover { border-color: var(--primary-blue); box-shadow: 0 6px 24px rgba(0,0,0,0.04); }
.ticket-card .tc-top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 12px; }
.ticket-card .tc-top .tc-ref { font-weight: 700; color: var(--primary-blue); font-size: 15px; }
.ticket-card .tc-top .tc-date { font-size: 12px; color: #94a3b8; }
.ticket-card .tc-subject { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 10px; }
.ticket-card .tc-meta { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
.ticket-card .tc-meta .tc-badge { padding: 4px 14px; border-radius: 50px; font-size: 11px; font-weight: 600; }
.tc-badge.open { background: #cce5ff; color: #004085; }
.tc-badge.in-progress { background: #fff3cd; color: #856404; }
.tc-badge.resolved { background: #d4edda; color: #155724; }
.tc-badge.closed { background: #e2e8f0; color: #64748b; }
.prio-badge { padding: 3px 12px; border-radius: 50px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
.prio-low { background: #d4edda; color: #155724; }
.prio-medium { background: #fff3cd; color: #856404; }
.prio-high { background: #f8d7da; color: #721c24; }
.prio-urgent { background: #721c24; color: #fff; }
.ticket-card .tc-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding-top: 14px; border-top: 1px solid #f1f5f9; margin-top: 14px; }
.ticket-card .tc-bottom .tc-assignee { font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px; }
.ticket-card .tc-bottom .tc-assignee .tc-avatar { width: 28px; height: 28px; border-radius: 50%; background: var(--primary-blue); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; }

.modal-content { border-radius: 20px; border: none; padding: 8px; }
.modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 24px 16px; }
.modal-header .modal-title { font-weight: 700; color: var(--primary-blue); }
.modal-body { padding: 24px; }
.ticket-conversation { display: flex; flex-direction: column; gap: 16px; max-height: 400px; overflow-y: auto; padding-right: 4px; }
.ticket-conversation .msg { display: flex; gap: 14px; }
.ticket-conversation .msg .msg-avatar { width: 36px; height: 36px; min-width: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; color: #fff; }
.ticket-conversation .msg .msg-bubble { background: #f8fafc; border-radius: 14px; padding: 14px 18px; flex: 1; }
.ticket-conversation .msg .msg-bubble .msg-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.ticket-conversation .msg .msg-bubble .msg-header strong { font-size: 13px; color: var(--primary-blue); }
.ticket-conversation .msg .msg-bubble .msg-header span { font-size: 11px; color: #94a3b8; }
.ticket-conversation .msg .msg-bubble p { font-size: 14px; color: #1e293b; margin: 0; line-height: 1.6; }
.ticket-conversation .msg.my-msg { flex-direction: row-reverse; }
.ticket-conversation .msg.my-msg .msg-avatar { background: var(--primary-blue); }
.ticket-conversation .msg.my-msg .msg-bubble { background: #eef2f7; }
.ticket-conversation .msg .msg-bubble .msg-attachment { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 8px; background: #fff; border: 1px solid #e2e8f0; font-size: 12px; color: var(--primary-blue); margin-top: 8px; text-decoration: none; }
.reply-box { border-top: 1px solid #f1f5f9; padding: 16px 0 0; margin-top: 16px; }
.reply-box textarea { width: 100%; padding: 14px 18px; border: 2px solid #e2e8f0; border-radius: 14px; font-size: 14px; resize: vertical; min-height: 80px; font-family: inherit; transition: .3s; }
.reply-box textarea:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
.reply-box .reply-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 12px; }
.reply-box .reply-actions button { padding: 10px 24px; border-radius: 12px; font-weight: 600; font-size: 13px; border: none; transition: .25s; }
.reply-box .reply-actions .btn-send { background: var(--primary-blue); color: #fff; }
.reply-box .reply-actions .btn-send:hover { background: #15304a; }
.reply-box .reply-actions .btn-close-ticket { background: #e2e8f0; color: #64748b; }
.modal-footer { border-top: 1px solid #f1f5f9; padding: 16px 24px; }
.modal-footer .btn-modal { padding: 12px 28px; border-radius: 12px; font-weight: 600; font-size: 14px; border: none; transition: .25s; }

.new-ticket-form .form-label { font-weight: 600; color: var(--primary-blue); font-size: 14px; }
.new-ticket-form .form-control, .new-ticket-form .form-select { border-radius: 12px; padding: 12px 16px; border: 2px solid #e2e8f0; font-size: 14px; transition: .3s; }
.new-ticket-form .form-control:focus, .new-ticket-form .form-select:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
.new-ticket-form textarea.form-control { min-height: 120px; resize: vertical; }
.prio-select { display: flex; gap: 8px; flex-wrap: wrap; }
.prio-select .prio-opt { padding: 8px 18px; border-radius: 50px; border: 2px solid #e2e8f0; background: #fff; font-size: 12px; font-weight: 500; cursor: pointer; transition: .25s; display: flex; align-items: center; gap: 6px; }
.prio-select .prio-opt:hover { border-color: var(--primary-blue); }
.prio-select .prio-opt.selected { border-color: var(--primary-blue); background: var(--primary-blue); color: #fff; }
.prio-select .prio-opt input { display: none; }
.upload-zone { border: 2px dashed #cbd5e1; border-radius: 14px; padding: 26px 16px; text-align: center; cursor: pointer; transition: .3s; }
.upload-zone:hover { border-color: var(--primary-blue); background: #f8fafc; }
.file-chip { display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 10px; background: #f1f5f9; border: 1px solid #e2e8f0; font-size: 12px; color: #334155; max-width: 220px; }
.file-chip i { color: var(--cta-orange); }
.file-chip .fc-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.msg-attachments .att-preview { margin-top: 8px; }
.msg-attachments .att-preview img, .msg-attachments .att-preview video { max-width: 220px; max-height: 160px; border-radius: 10px; border: 1px solid #e2e8f0; cursor: pointer; }

@media (max-width: 576px) {
    .ticket-card { padding: 20px; }
    .controls-bar { flex-direction: column; align-items: stretch; }
    .controls-bar .search-box { max-width: 100%; }
    .ticket-card .tc-meta { gap: 8px; }
}
</style>
@endpush

@php
    $ticketsData = $tickets->items();
    $customerName = $customer->contact_name;
    $customerInitials = collect(explode(' ', $customerName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $ticketsJson = array_map(function($t) use ($customerName, $customerInitials) {
        $statusMap = [
            'open' => ['badge' => __('frontend.customer.tickets.open'), 'class' => 'open'],
            'in_progress' => ['badge' => __('frontend.customer.tickets.in_progress'), 'class' => 'in-progress'],
            'resolved' => ['badge' => __('frontend.customer.tickets.resolved'), 'class' => 'resolved'],
            'closed' => ['badge' => __('frontend.customer.tickets.closed'), 'class' => 'closed'],
        ];
        $s = $statusMap[$t->status] ?? ['badge' => ucfirst($t->status), 'class' => $t->status];
        $prioMap = [
            'low' => ['class' => 'prio-low', 'label' => __('frontend.customer.tickets.priority_low')],
            'medium' => ['class' => 'prio-medium', 'label' => __('frontend.customer.tickets.priority_medium')],
            'high' => ['class' => 'prio-high', 'label' => __('frontend.customer.tickets.priority_high')],
            'urgent' => ['class' => 'prio-urgent', 'label' => __('frontend.customer.tickets.priority_urgent')],
        ];
        $p = $prioMap[$t->priority] ?? ['class' => 'prio-medium', 'label' => __('frontend.customer.tickets.priority_medium')];
        $assigneeName = $t->assignedTo?->name ?? __('frontend.customer.tickets.unassigned');
        $assigneeInitials = $t->assignedTo ? collect(explode(' ', $t->assignedTo->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') : '?';
        $messages = $t->messages->map(function($m) use ($customerName, $customerInitials) {
            $isCustomer = is_null($m->user_id);
            $attachments = collect($m->attachments ?? [])->map(fn($a) => [
                'name' => $a['name'] ?? basename($a['path'] ?? ''),
                'url' => $a['url'] ?? asset('storage/' . ($a['path'] ?? '')),
                'type' => $a['type'] ?? '',
            ])->values()->all();
            return [
                'from' => $isCustomer ? 'customer' : 'agent',
                'name' => $isCustomer ? $customerName : ($m->user?->name ?? 'Support Agent'),
                'avatar' => $isCustomer ? $customerInitials : collect(explode(' ', $m->user?->name ?? 'AZ'))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join(''),
                'text' => $m->message,
                'time' => $m->created_at->format('d M Y, H:i'),
                'attachments' => $attachments,
            ];
        })->toArray();
        $lastMsg = count($messages) > 0 ? $messages[count($messages) - 1]['text'] : __('frontend.customer.tickets.no_messages');
        return [
            'id' => $t->id,
            'ref' => $t->ticket_number,
            'subject' => $t->subject,
            'status' => $t->status,
            'badge' => $s['badge'],
            'badgeClass' => $s['class'],
            'priority' => $t->priority,
            'priorityLabel' => $p['label'],
            'prioClass' => $p['class'],
            'date' => $t->created_at->format('d M Y'),
            'assignee' => ['name' => $assigneeName, 'initials' => $assigneeInitials],
            'orderRef' => $t->order?->order_number ?? '—',
            'messages' => $messages,
            'lastMsg' => $lastMsg,
        ];
    }, $ticketsData);
@endphp

@section('content')
<div class="page-header">
    <h2>{{ __('frontend.customer.tickets.title') }}</h2>
    <p>{{ __('frontend.customer.tickets.subtitle') }}</p>
</div>

<div class="controls-bar">
    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchInput" placeholder="{{ __('frontend.customer.tickets.search_placeholder') }}" oninput="filterTickets()" />
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
        <div class="filter-group">
            <span class="fil-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.customer.tickets.all') }}</span>
            <span class="fil-btn" data-filter="open" onclick="setFilter(this,'open')">{{ __('frontend.customer.tickets.open') }}</span>
            <span class="fil-btn" data-filter="in-progress" onclick="setFilter(this,'in-progress')">{{ __('frontend.customer.tickets.in_progress') }}</span>
            <span class="fil-btn" data-filter="resolved" onclick="setFilter(this,'resolved')">{{ __('frontend.customer.tickets.resolved') }}</span>
        </div>
        <button class="btn-new" onclick="openNewTicket()"><i class="fa-solid fa-plus"></i> {{ __('frontend.customer.tickets.new_ticket') }}</button>
    </div>
</div>

<div id="ticketsContainer" class="d-flex flex-column gap-3"></div>

@if($tickets->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $tickets->links() }}
</div>
@endif

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>

<div class="modal fade" id="ticketModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="ticketModalContent"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const tickets = @json($ticketsJson);

    let currentFilter = 'all', currentSearch = '';

    function renderTickets(data) {
        const container = document.getElementById('ticketsContainer');
        if (!data.length) {
            container.innerHTML = `<div class="text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-message" style="font-size:48px;margin-bottom:16px;display:block;"></i><h5 style="color:var(--primary-blue);">{{ __('frontend.customer.tickets.no_tickets') }}</h5><p>{{ __('frontend.customer.tickets.no_tickets_desc') }}</p></div>`;
            return;
        }
        container.innerHTML = data.map(t => {
            const lastMsg = t.messages[t.messages.length - 1];
            const preview = lastMsg ? (lastMsg.text.length > 80 ? lastMsg.text.slice(0, 80) + '...' : lastMsg.text) : '';
            return `<div class="ticket-card" onclick="openTicket('${t.ref}')">
                <div class="tc-top">
                    <div>
                        <div class="tc-ref">${t.ref}</div>
                        <div class="tc-date">${t.date}</div>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <span class="prio-badge ${t.prioClass}">${t.priorityLabel}</span>
                        <span class="tc-badge ${t.badgeClass}">${t.badge}</span>
                    </div>
                </div>
                <div class="tc-subject">${t.subject}</div>
                <div style="font-size:13px;color:#64748b;margin-bottom:8px;">${preview}</div>
                <div class="tc-bottom">
                    <div class="tc-assignee">
                        <div class="tc-avatar">${t.assignee.initials}</div>
                        ${t.assignee.name}
                    </div>
                    <div class="tc-assignee">
                        <i class="fa-solid fa-message" style="font-size:12px;"></i>
                        ${t.messages.length} message${t.messages.length > 1 ? 's' : ''}
                    </div>
                </div>
            </div>`;
        }).join('');
    }

    function filterTickets() { currentSearch = document.getElementById('searchInput').value.toLowerCase().trim(); applyFilters(); }
    function setFilter(el, f) { document.querySelectorAll('.fil-btn').forEach(b => b.classList.remove('active')); el.classList.add('active'); currentFilter = f; applyFilters(); }
    function applyFilters() {
        let filtered = tickets;
        if (currentFilter !== 'all') filtered = filtered.filter(t => t.status === currentFilter);
        if (currentSearch) filtered = filtered.filter(t => t.ref.toLowerCase().includes(currentSearch) || t.subject.toLowerCase().includes(currentSearch) || t.orderRef.toLowerCase().includes(currentSearch));
        renderTickets(filtered);
    }

    function openTicket(ref) {
        const t = tickets.find(x => x.ref === ref);
        if (!t) return;
        const msgsHtml = t.messages.map(m => {
            const isMe = m.from === 'customer';
            const avatar = isMe ? '{{ $customerInitials }}' : (m.avatar || 'AZ');
            const name = isMe ? '{{ str_replace("'", "\\'", $customerName) }}' : m.name;
            const atts = (m.attachments && m.attachments.length) ? `<div class="msg-attachments">${m.attachments.map(a => {
                const isVideo = (a.type || '').startsWith('video');
                return isVideo
                    ? `<div class="att-preview"><video controls src="${a.url}"></video></div>`
                    : `<div class="att-preview"><img src="${a.url}" alt="${a.name}" onclick="window.open('${a.url}','_blank')" /></div>`;
            }).join('')}</div>` : '';
            return `<div class="msg ${isMe ? 'my-msg' : ''}">
                <div class="msg-avatar" style="background:${isMe ? 'var(--primary-blue)' : 'var(--cta-orange)'};">${avatar}</div>
                <div class="msg-bubble">
                    <div class="msg-header"><strong>${name}</strong><span>${m.time}</span></div>
                    <p>${m.text}</p>
                    ${atts}
                </div>
            </div>`;
        }).join('');

        const isResolvedOrClosed = t.status === 'resolved' || t.status === 'closed';

        document.getElementById('ticketModalContent').innerHTML = `
            <div class="modal-header">
                <h5 class="modal-title">${t.ref}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                    <div>
                        <div style="font-size:16px;font-weight:600;color:var(--primary-blue);margin-bottom:4px;">${t.subject}</div>
                        <span style="font-size:12px;color:#94a3b8;">Created: ${t.date} • Order: ${t.orderRef} • Assignee: ${t.assignee.name}</span>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <span class="prio-badge ${t.prioClass}">${t.priorityLabel}</span>
                        <span class="tc-badge ${t.badgeClass}">${t.badge}</span>
                    </div>
                </div>
                <div class="ticket-conversation">${msgsHtml}</div>
                ${!isResolvedOrClosed ? `
                <div class="reply-box">
                    <textarea id="replyText" placeholder="{{ __('frontend.customer.tickets.type_reply') }}"></textarea>
                    <div class="reply-actions">
                        <button class="btn-close-ticket" onclick="closeTicket('${t.ref}')"><i class="fa-solid fa-circle-check me-1"></i> {{ __('frontend.customer.tickets.close_ticket') }}</button>
                        <button class="btn-send" onclick="sendReply('${t.ref}')"><i class="fa-solid fa-paper-plane me-1"></i> {{ __('frontend.customer.tickets.send_reply') }}</button>
                    </div>
                </div>` : `
                <div style="margin-top:16px;padding:14px 18px;background:#f8fafc;border-radius:12px;font-size:13px;color:#64748b;text-align:center;">
                    <i class="fa-solid fa-circle-check" style="color:#155724;margin-right:6px;"></i>
                    ${t.status === 'resolved' ? '{{ __("frontend.customer.tickets.ticket_closed_text_resolved") }}' : '{{ __("frontend.customer.tickets.ticket_closed_text_closed") }}'}
                </div>`}
            </div>
            <div class="modal-footer">
                <button class="btn-modal" style="background:#e2e8f0;color:var(--primary-blue);" data-bs-dismiss="modal">{{ __('frontend.customer.common.close') }}</button>
                ${!isResolvedOrClosed ? `<button class="btn-modal" style="background:var(--primary-blue);color:#fff;" onclick="sendReply('${t.ref}')"><i class="fa-solid fa-paper-plane me-1"></i> {{ __('frontend.customer.tickets.reply') }}</button>` : ''}
            </div>`;
        new bootstrap.Modal(document.getElementById('ticketModal')).show();
    }

    function ticketRoute(name, t) { const routes={'tickets.reply':'{{ route("customer.tickets.reply", "__ID__") }}','tickets.close':'{{ route("customer.tickets.close", "__ID__") }}'}; return routes[name].replace('__ID__', t.id); }

    async function sendReply(ref) {
        const textarea = document.getElementById('replyText');
        if (!textarea) return;
        const text = textarea.value.trim();
        if (!text) { Swal.fire({ title: '{{ __('frontend.customer.tickets.empty_reply_title') }}', text: '{{ __('frontend.customer.tickets.empty_reply_desc') }}', icon: 'warning', confirmButtonColor: 'var(--primary-blue)' }); return; }
        const t = tickets.find(x => x.ref === ref);
        if (!t) return;
        try {
            const r = await fetch(ticketRoute('tickets.reply', t), { method:'POST', headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json' }, body: JSON.stringify({ message: text }) });
            const j = await r.json();
            if (j.success) {
                t.messages.push({ from:'customer', name:'{{ $customerName }}', avatar:'{{ $customerInitials }}', text, time: new Date().toLocaleDateString('en-GB',{day:'2-digit',mon:'short',year:'numeric',hour:'2-digit',minute:'2-digit'}) });
                textarea.value = '';
                renderTickets(tickets);
                openTicket(ref);
                Swal.fire({ title: '{{ __('frontend.customer.tickets.reply_sent') }}', text: j.message, icon: 'success', timer: 1800, showConfirmButton: false });
            } else { Swal.fire({ title: '{{ __('frontend.common.error') }}', text: j.message || '{{ __('frontend.common.error') }}', icon: 'error' }); }
        } catch(e) { Swal.fire({ title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}', icon: 'error' }); }
    }

    async function closeTicket(ref) {
        const t = tickets.find(x => x.ref === ref);
        if (!t) return;
        Swal.fire({
            title: '{{ __('frontend.customer.tickets.close_confirm_title') }}',
            text: '{{ __('frontend.customer.tickets.close_confirm_text', ['ref' => 'REF_PLACEHOLDER']) }}'.replace('REF_PLACEHOLDER', ref),
            icon: 'question', showCancelButton: true,
            confirmButtonColor: '#155724', cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-circle-check me-1"></i> {{ __('frontend.customer.tickets.yes_close') }}',
            cancelButtonText: '{{ __('frontend.customer.cancel') }}',
        }).then(async r => {
            if (r.isConfirmed) {
                try {
                    const res = await fetch(ticketRoute('tickets.close', t), { method:'POST', headers:{ 'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json' } });
                    const j = await res.json();
                    if (j.success) {
                        t.status = 'closed'; t.badge = '{{ __("frontend.customer.tickets.closed") }}'; t.badgeClass = 'closed';
                        renderTickets(tickets);
                        bootstrap.Modal.getInstance(document.getElementById('ticketModal')).hide();
                        Swal.fire({ title: '{{ __('frontend.customer.tickets.ticket_closed') }}', text: '{{ __('frontend.customer.tickets.ticket_closed_success', ['ref' => 'REF_PLACEHOLDER']) }}'.replace('REF_PLACEHOLDER', ref), icon: 'success', confirmButtonColor: 'var(--primary-blue)' });
                    }
                } catch(e) { Swal.fire({ title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}', icon: 'error' }); }
            }
        });
    }

    function openNewTicket() {
        const modal = document.createElement('div');
        modal.className = 'modal fade'; modal.id = 'newTicketModal'; modal.tabIndex = '-1';
        modal.innerHTML = `<div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:20px;border:none;padding:8px;">
                <div class="modal-header"><h5 class="modal-title">{{ __('frontend.customer.tickets.new_ticket_title') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form class="new-ticket-form" id="newTicketForm">
                        <div class="mb-3">
                            <label class="form-label">{{ __('frontend.customer.tickets.subject') }} <span style="color:#e53e3e;">*</span></label>
                            <input type="text" class="form-control" id="ntSubject" maxlength="255" placeholder="{{ __('frontend.customer.tickets.subject_placeholder') }}" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('frontend.customer.tickets.priority') }} <span style="color:#e53e3e;">*</span></label>
                            <div class="prio-select" id="ntPrio">
                                <label class="prio-opt" data-value="low"><input type="radio" name="ntPrio" value="low" /> {{ __('frontend.customer.tickets.priority_low') }}</label>
                                <label class="prio-opt selected" data-value="medium"><input type="radio" name="ntPrio" value="medium" checked /> {{ __('frontend.customer.tickets.priority_medium') }}</label>
                                <label class="prio-opt" data-value="high"><input type="radio" name="ntPrio" value="high" /> {{ __('frontend.customer.tickets.priority_high') }}</label>
                                <label class="prio-opt" data-value="urgent"><input type="radio" name="ntPrio" value="urgent" /> {{ __('frontend.customer.tickets.priority_urgent') }}</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('frontend.customer.tickets.order_ref_optional') }}</label>
                            <input type="text" class="form-control" id="ntOrder" placeholder="{{ __('frontend.customer.tickets.order_ref_placeholder') }}" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('frontend.customer.tickets.message') }} <span style="color:#e53e3e;">*</span></label>
                            <textarea class="form-control" id="ntMessage" required placeholder="{{ __('frontend.customer.tickets.message_placeholder') }}"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('frontend.customer.tickets.attachments') }}</label>
                            <div class="upload-zone" id="ntUploadZone" onclick="document.getElementById('ntFiles').click()">
                                <i class="fa-solid fa-cloud-arrow-up" style="font-size:26px;color:var(--primary-blue);"></i>
                                <div style="margin-top:8px;font-size:13px;color:#64748b;">{{ __('frontend.customer.tickets.upload_hint') }}</div>
                            </div>
                            <input type="file" id="ntFiles" accept="image/*,video/*" multiple style="display:none;" onchange="handleTicketFiles(event)" />
                            <div id="ntFileList" class="d-flex flex-wrap gap-2 mt-2"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn-modal" style="background:#e2e8f0;color:var(--primary-blue);" data-bs-dismiss="modal">{{ __('frontend.customer.common.close') }}</button>
                    <button class="btn-modal" style="background:var(--primary-blue);color:#fff;" onclick="submitNewTicket()"><i class="fa-solid fa-paper-plane me-1"></i> {{ __('frontend.customer.tickets.submit_ticket') }}</button>
                </div>
            </div>
        </div>`;
        document.body.appendChild(modal);

        modal.querySelectorAll('.prio-opt').forEach(el => {
            el.addEventListener('click', function() {
                modal.querySelectorAll('.prio-opt').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input').checked = true;
            });
        });

        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        modal.addEventListener('hidden.bs.modal', () => modal.remove());
        window.__newTicketModal = bsModal;
    }

    async function submitNewTicket() {
        const subject = document.getElementById('ntSubject')?.value.trim();
        const message = document.getElementById('ntMessage')?.value.trim();
        const priority = document.querySelector('input[name="ntPrio"]:checked')?.value || 'medium';
        const orderRef = document.getElementById('ntOrder')?.value.trim() || '';
        if (!subject || !message) {
            Swal.fire({ title: '{{ __('frontend.customer.tickets.missing_fields_title') }}', text: '{{ __('frontend.customer.tickets.missing_fields_desc') }}', icon: 'warning', confirmButtonColor: 'var(--primary-blue)' });
            return;
        }
        const fd = new FormData();
        fd.append('subject', subject);
        fd.append('priority', priority);
        fd.append('message', message);
        if (orderRef) fd.append('order_ref', orderRef);
        const files = document.getElementById('ntFiles')?.files;
        if (files) {
            for (const f of files) fd.append('attachments[]', f);
        }
        try {
            const r = await fetch('{{ route('customer.tickets.create') }}', { method:'POST', headers:{ 'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json' }, body: fd });
            const j = await r.json();
            if (j.success) {
                Swal.fire({ title: '{{ __('frontend.customer.tickets.ticket_created') }}', text: '{{ __('frontend.customer.tickets.ticket_created_desc', ['ref' => 'REF_PLACEHOLDER']) }}'.replace('REF_PLACEHOLDER', j.ref), icon: 'success', confirmButtonColor: 'var(--primary-blue)' });
                if (window.__newTicketModal) window.__newTicketModal.hide();
                setTimeout(() => window.location.reload(), 1200);
            } else { Swal.fire({ title: '{{ __('frontend.common.error') }}', text: j.message || '{{ __('frontend.common.error') }}', icon: 'error' }); }
        } catch(e) { Swal.fire({ title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}', icon: 'error' }); }
    }

    function handleTicketFiles(e) {
        const files = Array.from(e.target.files || []);
        const list = document.getElementById('ntFileList');
        list.innerHTML = files.map(f => `<span class="file-chip"><i class="fa-solid fa-paperclip"></i><span class="fc-name">${f.name}</span></span>`).join('');
    }

    renderTickets(tickets);
</script>
@endpush
