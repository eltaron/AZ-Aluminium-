@extends('layouts.customer')

@section('title', __('frontend.customer.orders.title'))

@push('styles')
<style>
    .controls-bar {
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 16px; margin-bottom: 28px;
    }
    .controls-bar .search-box { position: relative; max-width: 340px; width: 100%; }
    .controls-bar .search-box input {
        width: 100%; padding: 12px 18px 12px 46px; border-radius: 14px;
        border: 2px solid #e2e8f0; font-size: 14px; background: #fff; transition: 0.3s;
    }
    .controls-bar .search-box input:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
    .controls-bar .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    .controls-bar .filter-group { display: flex; gap: 8px; flex-wrap: wrap; }
    .controls-bar .filter-group .fil-btn {
        padding: 10px 20px; border-radius: 50px; border: 2px solid #e2e8f0;
        background: #fff; font-size: 13px; font-weight: 500; color: #64748b;
        cursor: pointer; transition: 0.25s;
    }
    .controls-bar .filter-group .fil-btn:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
    .controls-bar .filter-group .fil-btn.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }
    .order-card {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 18px;
        padding: 24px 28px; transition: 0.3s; cursor: pointer;
    }
    .order-card:hover { border-color: var(--primary-blue); box-shadow: 0 6px 24px rgba(0,0,0,0.04); }
    .order-card .oc-top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
    .order-card .oc-top .oc-ref { font-weight: 700; color: var(--primary-blue); font-size: 16px; }
    .order-card .oc-top .oc-date { font-size: 13px; color: #94a3b8; }
    .order-card .oc-badge {
        padding: 5px 16px; border-radius: 50px; font-size: 12px; font-weight: 600;
    }
    .oc-badge.processing { background: #cce5ff; color: #004085; }
    .oc-badge.shipped { background: #e8daef; color: #6c3483; }
    .oc-badge.completed { background: #d4edda; color: #155724; }
    .oc-badge.cancelled { background: #f8d7da; color: #721c24; }
    .oc-badge.pending { background: #fff3cd; color: #856404; }
    .oc-badge.installing { background: #d1ecf1; color: #0c5460; }
    .order-card .oc-items { margin-bottom: 12px; }
    .order-card .oc-items .oi-tag {
        display: inline-block; padding: 4px 14px; border-radius: 50px; background: #f1f5f9;
        font-size: 12px; color: var(--primary-blue); font-weight: 500; margin: 2px 4px 2px 0;
    }
    .order-card .oc-progress { margin: 16px 0 14px; }
    .order-card .oc-progress .ocp-bar {
        height: 6px; border-radius: 50px; background: #e2e8f0; overflow: hidden; margin-bottom: 6px;
    }
    .order-card .oc-progress .ocp-bar .ocp-fill { height: 100%; border-radius: 50px; background: var(--primary-blue); transition: width 0.6s; }
    .order-card .oc-progress .ocp-label { font-size: 12px; color: #64748b; display: flex; justify-content: space-between; }
    .order-card .oc-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding-top: 14px; border-top: 1px solid #f1f5f9; }
    .order-card .oc-bottom .oc-total { font-size: 18px; font-weight: 700; color: var(--primary-blue); }
    .order-card .oc-bottom .oc-actions { display: flex; gap: 8px; }
    .order-card .oc-bottom .oc-actions button {
        padding: 8px 18px; border-radius: 10px; font-size: 12px; font-weight: 600;
        border: none; transition: 0.25s;
    }
    .order-card .oc-bottom .oc-actions .btn-track { background: #eef2f7; color: var(--primary-blue); }
    .order-card .oc-bottom .oc-actions .btn-track:hover { background: #e2e8f0; }
    .order-card .oc-bottom .oc-actions .btn-contact { background: var(--primary-blue); color: #fff; }
    .order-card .oc-bottom .oc-actions .btn-contact:hover { background: #15304a; }
    .modal-content { border-radius: 20px; border: none; padding: 8px; }
    .modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 24px 16px; }
    .modal-header .modal-title { font-weight: 700; color: var(--primary-blue); }
    .modal-body { padding: 24px; }
    .order-timeline { position: relative; padding-left: 0; }
    .order-timeline::before { content: ""; position: absolute; left: 20px; top: 10px; bottom: 10px; width: 2px; background: #e2e8f0; }
    .order-timeline .ot-item { display: flex; gap: 18px; padding: 16px 0; position: relative; }
    .order-timeline .ot-item .ot-dot {
        width: 42px; height: 42px; min-width: 42px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; z-index: 1; position: relative;
    }
    .order-timeline .ot-item .ot-dot.done { background: var(--primary-blue); }
    .order-timeline .ot-item .ot-dot.active { background: var(--cta-orange); box-shadow: 0 0 0 6px rgba(255,107,0,0.15); }
    .order-timeline .ot-item .ot-dot.pending { background: #e2e8f0; color: #94a3b8; }
    .order-timeline .ot-item .ot-c { flex: 1; padding-top: 4px; }
    .order-timeline .ot-item .ot-c h6 { font-size: 15px; font-weight: 600; color: var(--primary-blue); margin: 0 0 2px; }
    .order-timeline .ot-item .ot-c p { font-size: 13px; color: #64748b; margin: 0; }
    .order-timeline .ot-item .ot-c .ot-date { font-size: 12px; color: #94a3b8; margin-top: 4px; }
    .modal-footer { border-top: 1px solid #f1f5f9; padding: 16px 24px; }
    .modal-footer .btn-modal { padding: 12px 28px; border-radius: 12px; font-weight: 600; font-size: 14px; border: none; transition: 0.25s; }
    @media (max-width: 576px) {
        .order-card { padding: 20px; }
        .controls-bar { flex-direction: column; align-items: stretch; }
        .controls-bar .search-box { max-width: 100%; }
    }
</style>
@endpush

@php
    $ordersData = $orders->items();
    $ordersJson = $ordersData ? array_map(function($o) {
        $statusMap = [
            'pending' => ['badge' => __('frontend.customer.orders.badge_pending'), 'class' => 'pending'],
            'processing' => ['badge' => __('frontend.customer.orders.badge_processing'), 'class' => 'processing'],
            'shipped' => ['badge' => __('frontend.customer.orders.badge_shipped'), 'class' => 'shipped'],
            'installing' => ['badge' => __('frontend.customer.orders.badge_installation'), 'class' => 'installing'],
            'completed' => ['badge' => __('frontend.customer.orders.badge_completed'), 'class' => 'completed'],
            'cancelled' => ['badge' => __('frontend.customer.orders.badge_cancelled'), 'class' => 'cancelled'],
        ];
        $s = $statusMap[$o->status] ?? ['badge' => ucfirst($o->status), 'class' => $o->status];
        $items = $o->items->map(fn($i) => ['name' => $i->product_name, 'qty' => $i->quantity])->toArray();
        $progressMap = ['pending' => 10, 'processing' => 40, 'shipped' => 60, 'installing' => 70, 'completed' => 100, 'cancelled' => 0];
        $progress = $progressMap[$o->status] ?? 0;
        $progressLabel = __('frontend.customer.orders.percent_complete', ['percent' => $progress]);
        $eta = in_array($o->status, ['completed','cancelled'])
            ? '—'
            : ($o->installation_date?->format('d M Y') ?? ($o->end_date?->format('d M Y') ?? ($o->start_date?->format('d M Y') ?? $o->created_at->addDays(14)->format('d M Y'))));
        $timeline = [
            ['icon' => 'fa-solid fa-circle-check', 'dot' => in_array($o->status, ['processing','shipped','installing','completed']) ? 'done' : ($o->status === 'cancelled' ? 'done' : 'active'), 'title' => __('frontend.customer.orders.tl_order_placed'), 'desc' => __('frontend.customer.orders.tl_order_placed_desc'), 'date' => $o->created_at->format('d M Y')],
            ['icon' => 'fa-solid fa-cubes', 'dot' => in_array($o->status, ['shipped','installing','completed']) ? 'done' : ($o->status === 'cancelled' ? 'done' : 'pending'), 'title' => __('frontend.customer.orders.tl_materials'), 'desc' => __('frontend.customer.orders.tl_materials_desc'), 'date' => $o->start_date?->format('d M Y') ?? $o->created_at->addDays(4)->format('d M Y')],
            ['icon' => 'fa-solid fa-truck', 'dot' => in_array($o->status, ['installing','completed']) ? 'done' : ($o->status === 'shipped' ? 'active' : ($o->status === 'cancelled' ? 'active' : 'pending')), 'title' => $o->status === 'cancelled' ? __('frontend.customer.orders.tl_cancelled') : __('frontend.customer.orders.tl_production'), 'desc' => $o->status === 'cancelled' ? __('frontend.customer.orders.tl_cancelled_desc') : __('frontend.customer.orders.tl_production_desc'), 'date' => $o->status === 'cancelled' ? ($o->updated_at ? $o->updated_at->format('d M Y') : '') : 'Expected: ' . $eta],
            ['icon' => 'fa-solid fa-building', 'dot' => $o->status === 'completed' ? 'done' : ($o->status === 'installing' ? 'active' : 'pending'), 'title' => $o->status === 'completed' ? __('frontend.customer.orders.tl_installation_done') : __('frontend.customer.orders.tl_installation_ready'), 'desc' => $o->status === 'completed' ? __('frontend.customer.orders.tl_installation_done_desc') : __('frontend.customer.orders.tl_installation_ready_desc'), 'date' => $o->installation_date?->format('d M Y') ?? ($o->status === 'completed' ? ($o->updated_at ? $o->updated_at->format('d M Y') : '') : '')],
            ['icon' => 'fa-solid fa-circle-check', 'dot' => $o->status === 'completed' ? 'done' : 'pending', 'title' => __('frontend.customer.orders.tl_completed'), 'desc' => $o->status === 'completed' ? __('frontend.customer.orders.tl_completed_desc') : __('frontend.customer.orders.tl_awaiting_inspection'), 'date' => $o->status === 'completed' ? ($o->end_date?->format('d M Y') ?? ($o->updated_at?->format('d M Y') ?? '')) : ''],
        ];
        $statusLabel = $o->status === 'completed' ? __('frontend.customer.orders.label_delivered') : ($o->status === 'cancelled' ? __('frontend.customer.orders.label_cancelled') : ($o->status === 'installing' ? __('frontend.customer.orders.label_installation') : ($o->status === 'shipped' ? __('frontend.customer.orders.label_transit') : __('frontend.customer.orders.label_production'))));
        return [
            'id' => $o->id,
            'ref' => $o->order_number,
            'date' => $o->created_at->format('d M Y'),
            'status' => $o->status,
            'badge' => $s['badge'],
            'badgeClass' => $s['class'],
            'progress' => $progress,
            'progressLabel' => $progressLabel,
            'items' => $items,
            'total' => '€' . number_format($o->total, 2),
            'eta' => $eta,
            'timeline' => $timeline,
            'statusLabel' => $statusLabel,
        ];
    }, $ordersData) : [];
@endphp

@section('content')
<div class="page-header">
    <h2>{{ __('frontend.customer.orders.title') }}</h2>
    <p>{{ __('frontend.customer.orders.subtitle') }}</p>
</div>

<div class="controls-bar">
    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchInput" placeholder="{{ __('frontend.customer.orders.search_placeholder') }}" oninput="filterOrders()" />
    </div>
    <div class="filter-group">
        <span class="fil-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.customer.orders.all') }}</span>
        <span class="fil-btn" data-filter="processing" onclick="setFilter(this,'processing')">{{ __('frontend.customer.orders.processing') }}</span>
        <span class="fil-btn" data-filter="shipped" onclick="setFilter(this,'shipped')">{{ __('frontend.customer.orders.shipped') }}</span>
        <span class="fil-btn" data-filter="installing" onclick="setFilter(this,'installing')">{{ __('frontend.customer.orders.installing') }}</span>
        <span class="fil-btn" data-filter="completed" onclick="setFilter(this,'completed')">{{ __('frontend.customer.orders.completed') }}</span>
    </div>
</div>

<div id="ordersContainer" class="d-flex flex-column gap-3"></div>

@if($orders->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $orders->links() }}
</div>
@endif

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>

<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="orderModalContent"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // rating + text, saved as a product review that the team approves before it is shown
    function leaveReview(orderId) {
        bootstrap.Modal.getInstance(document.getElementById('orderModal'))?.hide();
        Swal.fire({
            title: @json(__('frontend.customer.orders.leave_review')),
            html: `<select id="reviewRating" class="swal2-select" style="display:flex;margin:0 auto 12px;">
                     ${[5, 4, 3, 2, 1].map(n => `<option value="${n}">${'★'.repeat(n)}${'☆'.repeat(5 - n)}</option>`).join('')}
                   </select>
                   <textarea id="reviewText" class="swal2-textarea" style="margin:0;width:100%;" placeholder="${@json(__('frontend.customer.orders.review_placeholder'))}"></textarea>`,
            showCancelButton: true,
            confirmButtonText: @json(__('frontend.customer.orders.send_review')),
            cancelButtonText: @json(__('frontend.customer.cancel')),
            confirmButtonColor: 'var(--primary-blue)',
            preConfirm: () => {
                const review = document.getElementById('reviewText').value.trim();
                if (review.length < 5) { Swal.showValidationMessage(@json(__('frontend.customer.orders.review_too_short'))); return false; }
                return fetch(@json(route('customer.orders.review', ['order' => '__ID__'])).replace('__ID__', orderId), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ rating: document.getElementById('reviewRating').value, review }),
                }).then(async r => { const d = await r.json().catch(() => ({})); if (!r.ok) throw new Error(d.message || ''); return d; })
                  .catch(e => Swal.showValidationMessage(e.message || @json(__('frontend.common.network_error'))));
            },
        }).then(r => { if (r.isConfirmed) Swal.fire({ title: @json(__('frontend.customer.orders.thank_you')), text: @json(__('frontend.customer.orders.thank_you_desc')), icon: 'success', confirmButtonColor: 'var(--primary-blue)' }); });
    }
    const orders = @json($ordersJson);

    let currentFilter = 'all', currentSearch = '';

    function renderOrders(data) {
        const container = document.getElementById('ordersContainer');
        if (data.length === 0) {
            container.innerHTML = `<div class="text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-truck" style="font-size:48px;margin-bottom:16px;display:block;"></i><h5 style="color:var(--primary-blue);">{{ __('frontend.customer.orders.no_orders') }}</h5><p>{{ __('frontend.customer.orders.no_orders_desc') }}</p></div>`;
            return;
        }
        container.innerHTML = data.map(o => {
            const tags = o.items.map(i => `<span class="oi-tag">${i.qty}× ${i.name}</span>`).join('');
            return `<div class="order-card" onclick="openOrderDetail('${o.ref}')">
                <div class="oc-top">
                    <div>
                        <div class="oc-ref">${o.ref}</div>
                        <div class="oc-date">Ordered: ${o.date} • ETA: ${o.eta}</div>
                    </div>
                    <span class="oc-badge ${o.badgeClass}">${o.badge}</span>
                </div>
                <div class="oc-items">${tags}</div>
                <div class="oc-progress">
                    <div class="ocp-bar"><div class="ocp-fill" style="width:${o.progress}%"></div></div>
                    <div class="ocp-label"><span>${o.progressLabel}</span><span style="color:var(--primary-blue);font-weight:600;">${o.total}</span></div>
                </div>
                <div class="oc-bottom">
                    <div style="font-size:13px;color:#64748b;">${o.statusLabel}</div>
                    <div class="oc-actions">
                        ${o.status !== 'cancelled' && o.status !== 'completed' ? `<button class="btn-contact" onclick="event.stopPropagation();contactOrder('${o.ref}')"><i class="fa-solid fa-message me-1"></i> {{ __('frontend.customer.orders.contact') }}</button>` : ''}
                        <button class="btn-track" onclick="event.stopPropagation();openOrderDetail('${o.ref}')"><i class="fa-solid fa-eye me-1"></i> {{ __('frontend.customer.orders.track') }}</button>
                    </div>
                </div>
            </div>`;
        }).join('');
    }

    function filterOrders() { currentSearch = document.getElementById('searchInput').value.toLowerCase().trim(); applyFilters(); }
    function setFilter(el, f) { document.querySelectorAll('.fil-btn').forEach(b => b.classList.remove('active')); el.classList.add('active'); currentFilter = f; applyFilters(); }
    function applyFilters() {
        let filtered = orders;
        if (currentFilter !== 'all') filtered = filtered.filter(o => o.status === currentFilter);
        if (currentSearch) filtered = filtered.filter(o => o.ref.toLowerCase().includes(currentSearch) || o.items.some(i => i.name.toLowerCase().includes(currentSearch)));
        renderOrders(filtered);
    }

    function contactOrder(ref) {
        location.href = '{{ route('customer.tickets') }}';
    }

    function openOrderDetail(ref) {
        const o = orders.find(x => x.ref === ref);
        if (!o) return;
        const tlHtml = o.timeline.map(t => `
            <div class="ot-item">
                <div class="ot-dot ${t.dot}"><i class="${t.icon}"></i></div>
                <div class="ot-c">
                    <h6>${t.title}</h6>
                    <p>${t.desc}</p>
                    ${t.date ? '<div class="ot-date">' + t.date + '</div>' : ''}
                </div>
            </div>`).join('');
        const itemsHtml = o.items.map(i => `<tr><td>${i.name}</td><td style="text-align:center;">${i.qty}</td></tr>`).join('');
        document.getElementById('orderModalContent').innerHTML = `
            <div class="modal-header">
                <h5 class="modal-title">${o.ref}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:20px;">
                    <span style="font-size:13px;color:#94a3b8;">Ordered: ${o.date} • ETA: ${o.eta}</span>
                    <span class="oc-badge ${o.badgeClass}" style="padding:5px 18px;">${o.badge}</span>
                </div>
                <div style="margin-bottom:24px;">
                    <div style="display:flex;justify-content:space-between;font-size:13px;color:#64748b;margin-bottom:6px;">
                        <span>${o.progressLabel}</span>
                        <span style="font-weight:700;color:var(--primary-blue);">${o.total}</span>
                    </div>
                    <div style="height:6px;border-radius:50px;background:#e2e8f0;overflow:hidden;">
                        <div style="height:100%;border-radius:50px;background:var(--primary-blue);width:${o.progress}%;transition:width 0.6s;"></div>
                    </div>
                </div>
                <table style="width:100%;border-collapse:collapse;margin-bottom:24px;">
                    <thead><tr><th style="font-size:12px;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;padding:8px 0;border-bottom:2px solid #f1f5f9;text-align:left;">{{ __('frontend.customer.orders.item') }}</th><th style="font-size:12px;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;padding:8px 0;border-bottom:2px solid #f1f5f9;text-align:center;">{{ __('frontend.customer.orders.qty') }}</th></tr></thead>
                    <tbody>${itemsHtml}</tbody>
                </table>
                <h6 style="font-weight:600;color:var(--primary-blue);margin-bottom:16px;font-size:14px;">{{ __('frontend.customer.orders.timeline') }}</h6>
                <div class="order-timeline">${tlHtml}</div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal" style="background:#e2e8f0;color:var(--primary-blue);" data-bs-dismiss="modal">{{ __('frontend.customer.common.close') }}</button>
                ${o.status !== 'cancelled' && o.status !== 'completed' ? `<button class="btn-modal" style="background:var(--primary-blue);color:#fff;" onclick="contactOrder('${o.ref}');bootstrap.Modal.getInstance(document.getElementById('orderModal')).hide();"><i class="fa-solid fa-message me-1"></i> {{ __('frontend.customer.orders.contact_support') }}</button>` : ''}
                ${o.status === 'completed' ? `<button class="btn-modal" style="background:var(--cta-orange);color:#fff;" onclick="leaveReview(${o.id})"><i class="fa-solid fa-star me-1"></i> {{ __('frontend.customer.orders.leave_review') }}</button>` : ''}
            </div>`;
        new bootstrap.Modal(document.getElementById('orderModal')).show();
    }

    renderOrders(orders);
</script>
@endpush
