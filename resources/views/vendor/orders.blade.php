@extends('layouts.vendor')

@section('title', __('frontend.vendor.orders.title'))

@push('styles')
<style>
  .stat-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 18px;
    padding: 26px 24px; transition: .3s; height: 100%;
    display: flex; flex-direction: column; justify-content: space-between;
  }
  .stat-card:hover { border-color: var(--v-accent); box-shadow: 0 8px 30px rgba(0,0,0,0.04); }
  .stat-card .sc-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
  .stat-card .sc-top .sc-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
  .stat-card .sc-top .sc-badge { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; }
  .stat-card .sc-number { font-size: 32px; font-weight: 700; color: var(--v-primary); line-height: 1.2; }
  .stat-card .sc-label { font-size: 13px; color: #64748b; font-weight: 500; }
  .stat-card .sc-footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; font-size: 12px; font-weight: 600; cursor: pointer; transition: .25s; }
  .stat-card .sc-footer:hover { gap: 4px; }

  .section-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 24px 28px; }

  .order-controls { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; margin-bottom: 24px; }
  .order-controls .search-box {
    flex: 1; min-width: 240px; position: relative;
  }
  .order-controls .search-box input {
    width: 100%; padding: 10px 16px 10px 42px; border-radius: 12px;
    border: 1px solid #e2e8f0; background: #fff; font-size: 13px;
    font-family: inherit; outline: none; transition: .25s;
  }
  .order-controls .search-box input:focus { border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
  .order-controls .search-box i {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: #94a3b8; font-size: 16px;
  }
  .filter-group { display: flex; flex-wrap: wrap; gap: 6px; }
  .filter-group .filter-btn {
    padding: 8px 18px; border-radius: 10px; border: 1px solid #e2e8f0;
    background: #fff; font-size: 12px; font-weight: 600; color: #64748b;
    cursor: pointer; transition: .25s; font-family: inherit;
  }
  .filter-group .filter-btn:hover { border-color: var(--v-accent); color: var(--v-accent); }
  .filter-group .filter-btn.active { background: var(--v-accent); border-color: var(--v-accent); color: #fff; }

  .order-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 18px;
    padding: 22px 24px; transition: .3s; cursor: pointer; height: 100%;
    display: flex; flex-direction: column;
  }
  .order-card:hover { border-color: var(--v-accent); box-shadow: 0 8px 30px rgba(0,0,0,0.04); transform: translateY(-2px); }
  .order-card .oc-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
  .order-card .oc-head .oc-ref { font-weight: 700; font-size: 15px; color: var(--v-primary); }
  .order-card .oc-head .oc-badge { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; }
  .oc-badge.processing { background: #dbeafe; color: #1e40af; }
  .oc-badge.shipped { background: #fef3c7; color: #92400e; }
  .oc-badge.completed { background: #d1fae5; color: #065f46; }
  .oc-badge.cancelled { background: #fee2e2; color: #991b1b; }

  .order-card .oc-customer { margin-bottom: 10px; }
  .order-card .oc-customer .oc-name { font-size: 13px; font-weight: 600; color: var(--v-primary); margin: 0; }
  .order-card .oc-customer .oc-company { font-size: 11px; color: #94a3b8; margin: 0; }

  .order-card .oc-items { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
  .order-card .oc-items .oc-tag {
    background: #f1f5f9; color: var(--v-primary); font-size: 10px; font-weight: 500;
    padding: 4px 10px; border-radius: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;
  }
  .order-card .oc-meta { display: flex; flex-wrap: wrap; gap: 16px; font-size: 12px; margin-bottom: 14px; color: #64748b; }
  .order-card .oc-meta span i { width: 16px; margin-right: 4px; color: #94a3b8; }
  .order-card .oc-total { font-size: 18px; font-weight: 700; color: var(--v-primary); margin-bottom: 14px; }

  .order-card .oc-progress { margin-bottom: 16px; }
  .order-card .oc-progress .oc-progress-label { display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; margin-bottom: 4px; }
  .order-card .oc-progress .oc-bar {
    height: 6px; background: #f1f5f9; border-radius: 10px; overflow: hidden;
  }
  .order-card .oc-progress .oc-bar .oc-fill {
    height: 100%; border-radius: 10px; transition: width .6s ease;
  }
  .oc-fill.processing { background: #3b82f6; }
  .oc-fill.shipped { background: #f59e0b; }
  .oc-fill.completed { background: var(--v-accent); }
  .oc-fill.cancelled { background: #ef4444; }

  .order-card .oc-actions { margin-top: auto; display: flex; gap: 8px; flex-wrap: wrap; }
  .order-card .oc-actions .oc-btn {
    padding: 8px 18px; border-radius: 10px; border: none; font-size: 12px;
    font-weight: 600; cursor: pointer; transition: .25s; font-family: inherit;
  }
  .oc-btn-primary { background: var(--v-accent); color: #fff; }
  .oc-btn-primary:hover { background: var(--v-accent-hover); }
  .oc-btn-secondary { background: #f1f5f9; color: var(--v-primary); }
  .oc-btn-secondary:hover { background: #e2e8f0; }
  .oc-btn-muted { background: #f1f5f9; color: #94a3b8; cursor: default; }

  .modal-content { border: none; border-radius: 18px; overflow: hidden; }
  .modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 28px; }
  .modal-header .modal-title { font-weight: 700; color: var(--v-primary); font-size: 18px; }
  .modal-body { padding: 24px 28px; }
  .modal-body .dm-section { margin-bottom: 24px; }
  .modal-body .dm-section h6 { font-size: 13px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
  .modal-body .dm-section .dm-label { font-size: 12px; color: #64748b; margin-bottom: 2px; }
  .modal-body .dm-section .dm-value { font-size: 14px; font-weight: 600; color: var(--v-primary); }
  .modal-body .dm-items-table { width: 100%; border-collapse: collapse; }
  .modal-body .dm-items-table th { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; padding: 8px 12px; border-bottom: 1px solid #f1f5f9; text-align: left; font-weight: 600; }
  .modal-body .dm-items-table td { font-size: 13px; color: var(--v-primary); padding: 10px 12px; border-bottom: 1px solid #f1f5f9; }
  .modal-body .dm-items-table tr:last-child td { border-bottom: none; }
  .modal-body .dm-total-row { display: flex; justify-content: flex-end; align-items: center; gap: 16px; padding-top: 12px; }
  .modal-body .dm-total-row span:first-child { font-size: 13px; color: #64748b; font-weight: 500; }
  .modal-body .dm-total-row span:last-child { font-size: 22px; font-weight: 700; color: var(--v-primary); }

  .timeline { display: flex; align-items: flex-start; justify-content: space-between; position: relative; padding: 8px 0; }
  .timeline::before { content: ''; position: absolute; top: 16px; left: 30px; right: 30px; height: 3px; background: #e2e8f0; z-index: 0; }
  .timeline .tl-step { position: relative; z-index: 1; text-align: center; flex: 1; }
  .timeline .tl-step .tl-dot {
    width: 32px; height: 32px; border-radius: 50%; margin: 0 auto 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; border: 3px solid #e2e8f0; background: #fff; color: #94a3b8;
    transition: .3s;
  }
  .timeline .tl-step.active .tl-dot { border-color: var(--v-accent); background: var(--v-accent); color: #fff; }
  .timeline .tl-step.done .tl-dot { border-color: var(--v-accent); background: var(--v-accent); color: #fff; }
  .timeline .tl-step .tl-label { font-size: 10px; font-weight: 500; color: #94a3b8; max-width: 80px; margin: 0 auto; line-height: 1.3; }
  .timeline .tl-step.active .tl-label { color: var(--v-accent); font-weight: 600; }
  .timeline .tl-step.done .tl-label { color: var(--v-accent); }

  .modal-footer { border-top: 1px solid #f1f5f9; padding: 16px 28px; }
  .modal-footer .btn {
    padding: 10px 24px; border-radius: 10px; font-size: 13px; font-weight: 600; font-family: inherit;
  }
  .modal-footer .btn-secondary { background: #f1f5f9; color: var(--v-primary); border: none; }
  .modal-footer .btn-secondary:hover { background: #e2e8f0; }

  .pagination-wrap { margin-top: 24px; display: flex; justify-content: center; }

  @media (max-width: 992px) {
    .timeline { flex-wrap: wrap; gap: 8px; justify-content: center; }
    .timeline::before { display: none; }
    .timeline .tl-step { flex: 0 0 calc(33.33% - 8px); }
  }
  @media (max-width: 576px) {
    .stat-card { padding: 20px; }
    .stat-card .sc-number { font-size: 26px; }
    .section-card { padding: 20px; }
    .order-card { padding: 18px; }
    .order-controls .search-box { min-width: 100%; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.vendor.orders.title') }}</h2>
        <p>{{ __('frontend.vendor.orders.subtitle') }}</p>
    </div>

    @php
    $totalOrdersCount = $orders->total();
    $processingCount = $orders->filter(fn($po) => $po->status === 'ordered')->count();
    $shippedCount = $orders->filter(fn($po) => $po->status === 'received')->count();
    $completedCount = $orders->filter(fn($po) => $po->status === 'completed')->count();
    $cancelledCount = $orders->filter(fn($po) => $po->status === 'cancelled')->count();
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-6 col-md">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-truck"></i></span>
                    </div>
                    <div class="sc-number">{{ str_pad($totalOrdersCount, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.orders.total_orders') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-gear"></i></span>
                    </div>
                    <div class="sc-number">{{ str_pad($processingCount, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.orders.processing') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#fef3c7;color:#92400e;"><i class="fa-solid fa-box"></i></span>
                    </div>
                    <div class="sc-number">{{ str_pad($shippedCount, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.orders.shipped') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-circle-check"></i></span>
                    </div>
                    <div class="sc-number">{{ str_pad($completedCount, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.orders.completed') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#fee2e2;color:#991b1b;"><i class="fa-solid fa-ban"></i></span>
                    </div>
                    <div class="sc-number">{{ str_pad($cancelledCount, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.orders.cancelled') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="order-controls">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="{{ __('frontend.vendor.orders.search_placeholder') }}" oninput="filterOrders()" />
        </div>
        <div class="filter-group" id="filterGroup">
            <button class="filter-btn active" data-filter="all" onclick="setFilter(this)">{{ __('frontend.vendor.orders.all') }}</button>
            <button class="filter-btn" data-filter="processing" onclick="setFilter(this)">{{ __('frontend.vendor.orders.processing') }}</button>
            <button class="filter-btn" data-filter="shipped" onclick="setFilter(this)">{{ __('frontend.vendor.orders.shipped') }}</button>
            <button class="filter-btn" data-filter="completed" onclick="setFilter(this)">{{ __('frontend.vendor.orders.completed') }}</button>
            <button class="filter-btn" data-filter="cancelled" onclick="setFilter(this)">{{ __('frontend.vendor.orders.cancelled') }}</button>
        </div>
    </div>

    <div class="row g-4" id="ordersContainer"></div>

    <div class="pagination-wrap">
        {{ $orders->links() }}
    </div>
</div>

<footer class="v-footer">
    <span>&copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</span>
    <span>{{ __('frontend.layout.vendor_portal') }} <i class="fa-solid fa-circle" style="font-size:6px;color:var(--v-accent);margin:0 6px;"></i> Powered by AZ Platform</span>
</footer>

<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dmRef">ORD-0000</h5>
                <span class="oc-badge" id="dmBadge">&mdash;</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row dm-section">
                    <div class="col-6">
                        <div class="dm-label">{{ __('frontend.vendor.orders.customer') }}</div>
                        <div class="dm-value" id="dmName">&mdash;</div>
                    </div>
                    <div class="col-6">
                        <div class="dm-label">{{ __('frontend.vendor.orders.company') }}</div>
                        <div class="dm-value" id="dmCompany">&mdash;</div>
                    </div>
                </div>
                <div class="dm-section">
                    <h6>{{ __('frontend.vendor.orders.items') }}</h6>
                    <table class="dm-items-table">
                        <thead><tr><th>{{ __('frontend.vendor.orders.item') }}</th><th>{{ __('frontend.vendor.orders.qty') }}</th><th>{{ __('frontend.vendor.orders.price') }}</th></tr></thead>
                        <tbody id="dmItemsBody"></tbody>
                    </table>
                    <div class="dm-total-row">
                        <span>{{ __('frontend.vendor.orders.total') }}</span>
                        <span id="dmTotal">&euro;0</span>
                    </div>
                </div>
                <div class="dm-section">
                    <h6>{{ __('frontend.vendor.orders.progress') }}</h6>
                    <div class="timeline" id="dmTimeline"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('frontend.vendor.orders.close') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
$statusMapOrder = ['pending' => 'pending', 'ordered' => 'processing', 'received' => 'shipped', 'completed' => 'completed', 'cancelled' => 'cancelled'];
$labelMapOrder = ['pending' => __('frontend.vendor.orders.pending'), 'ordered' => __('frontend.vendor.orders.processing'), 'received' => __('frontend.vendor.orders.shipped'), 'completed' => __('frontend.vendor.orders.completed'), 'cancelled' => __('frontend.vendor.orders.cancelled')];
$progressMap = ['pending' => 10, 'ordered' => 40, 'received' => 70, 'completed' => 100, 'cancelled' => 0];

$ordersJson = $orders->map(function($po) use ($statusMapOrder, $labelMapOrder, $progressMap) {
    $st = $statusMapOrder[$po->status] ?? 'pending';
    $items = $po->order->items->map(fn($item) => [
        'name' => $item->description ?? $item->name ?? 'Product',
        'qty' => $item->quantity ?? 1,
        'price' => '&euro;' . number_format($item->price ?? 0, 0),
    ])->values()->toArray();
    return [
        'id' => $po->id,
        'ref' => $po->po_number,
        'customer' => $po->order->customer->contact_name ?? $po->order->customer->company_name ?? 'Unknown',
        'company' => $po->order->customer->company_name ?? '',
        'date' => $po->created_at->format('d M Y'),
        'eta' => $po->expected_date ? $po->expected_date->format('d M Y') : ($po->status === 'completed' ? __('frontend.vendor.orders.completed') : '&mdash;'),
        'status' => $st,
        'badge' => $labelMapOrder[$po->status] ?? 'Pending',
        'badgeClass' => $st,
        'progress' => $progressMap[$po->status] ?? 10,
        'items' => $items,
        'total' => '&euro;' . number_format($po->total ?? 0, 0),
    ];
})->values()->toArray();
@endphp
<script>
    const orders = @json($ordersJson);

    const priceMap = {};

    let currentFilter = 'all';
    let currentSearch = '';

    function setFilter(btn) {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = btn.dataset.filter;
        renderOrders();
    }

    function filterOrders() {
        currentSearch = document.getElementById('searchInput').value.toLowerCase();
        renderOrders();
    }

    function renderOrders() {
        const container = document.getElementById('ordersContainer');
        const filtered = orders.filter(o => {
            const matchFilter = currentFilter === 'all' || o.status === currentFilter;
            const matchSearch = o.ref.toLowerCase().includes(currentSearch) || o.customer.toLowerCase().includes(currentSearch);
            return matchFilter && matchSearch;
        });

        if (!filtered.length) {
            container.innerHTML = '<div class="col-12"><div class="section-card text-center py-5"><i class="fa-solid fa-search" style="font-size:40px;color:#cbd5e1;margin-bottom:12px;"></i><p style="color:#94a3b8;margin:0;">{{ __("frontend.vendor.orders.no_orders") }}</p></div></div>';
            return;
        }

        container.innerHTML = filtered.map(o => {
            const tags = o.items.map(i => `${i.qty}x ${i.name}`).join('</span><span class="oc-tag">');
            const actionHtml = o.status === 'processing'
                ? `<button class="oc-btn oc-btn-primary" onclick="event.stopPropagation();markShipped(${o.id})"><i class="fa-solid fa-truck me-1"></i> {{ __("frontend.vendor.orders.mark_shipped") }}</button>`
                : o.status === 'shipped'
                ? `<button class="oc-btn oc-btn-primary" onclick="event.stopPropagation();markDelivered(${o.id})"><i class="fa-solid fa-circle-check me-1"></i> {{ __("frontend.vendor.orders.mark_delivered") }}</button>`
                : '<button class="oc-btn oc-btn-muted" disabled>{{ __("frontend.vendor.orders.no_action") }}</button>';

            return `
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="order-card" onclick="openDetail('${o.ref}')">
                        <div class="oc-head">
                            <span class="oc-ref">${o.ref}</span>
                            <span class="oc-badge ${o.badgeClass}">${o.badge}</span>
                        </div>
                        <div class="oc-customer">
                            <p class="oc-name">${o.customer}</p>
                            <p class="oc-company">${o.company}</p>
                        </div>
                        <div class="oc-items"><span class="oc-tag">${tags}</span></div>
                        <div class="oc-meta">
                            <span><i class="fa-solid fa-calendar"></i> ${o.date}</span>
                            <span><i class="fa-solid fa-clock"></i> ETA: ${o.eta}</span>
                        </div>
                        <div class="oc-total">${o.total}</div>
                        <div class="oc-progress">
                            <div class="oc-progress-label">
                                <span>{{ __('frontend.vendor.orders.progress') }}</span>
                                <span>${o.progress}%</span>
                            </div>
                            <div class="oc-bar">
                                <div class="oc-fill ${o.badgeClass}" style="width:${o.progress}%"></div>
                            </div>
                        </div>
                        <div class="oc-actions">${actionHtml}</div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function updateOrderStatus(id, status) {
        const order = orders.find(o => o.id === id);
        const labels = { ordered: 'Processing', received: 'Shipped', completed: 'Completed' };
        fetch('{{ route('vendor.orders.status', ['purchaseOrder' => '__ID__']) }}'.replace('__ID__', id), {
            method: 'PATCH', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ status })
        }).then(r => r.json()).then(d => {
            if (d.success) {
                order.status = status; order.badge = labels[status] || status; order.badgeClass = status;
                order.progress = status === 'ordered' ? 40 : status === 'received' ? 70 : 100;
                renderOrders();
                Swal.fire({ icon: 'success', title: '{{ __("frontend.vendor.orders.updated_title") }}', text: d.message, timer: 2000, showConfirmButton: false });
            } else Swal.fire({ icon: 'error', title: '{{ __("frontend.common.error") }}', text: d.message });
        }).catch(() => Swal.fire({ icon: 'error', title: '{{ __("frontend.common.error") }}', text: '{{ __("frontend.common.network_error") }}' }));
    }

    function markShipped(id) {
        Swal.fire({
            title: '{{ __("frontend.vendor.orders.mark_shipped_title") }}',
            icon: 'question', showCancelButton: true,
            confirmButtonColor: 'var(--v-accent)', cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-truck me-1"></i> {{ __("frontend.vendor.orders.mark_shipped_confirm") }}',
        }).then(r => { if (r.isConfirmed) updateOrderStatus(id, 'received'); });
    }

    function markDelivered(id) {
        Swal.fire({
            title: '{{ __("frontend.vendor.orders.mark_delivered_title") }}',
            icon: 'question', showCancelButton: true,
            confirmButtonColor: 'var(--v-accent)', cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-circle-check me-1"></i> {{ __("frontend.vendor.orders.mark_delivered_confirm") }}',
        }).then(r => { if (r.isConfirmed) updateOrderStatus(id, 'completed'); });
    }

    function openDetail(ref) {
        const order = orders.find(o => o.ref === ref);
        if (!order) return;
        document.getElementById('dmRef').textContent = order.ref;
        const badger = document.getElementById('dmBadge');
        badger.textContent = order.badge;
        badger.className = 'oc-badge ' + order.badgeClass;
        document.getElementById('dmName').textContent = order.customer;
        document.getElementById('dmCompany').textContent = order.company;

        document.getElementById('dmItemsBody').innerHTML = order.items.map(i => `
            <tr><td>${i.name}</td><td>${i.qty}</td><td>${i.price || priceMap[i.name] || '&mdash;'}</td></tr>
        `).join('');
        document.getElementById('dmTotal').textContent = order.total;

        const steps = [
            { key: 'placed', label: '{{ __("frontend.vendor.orders.order_placed") }}' },
            { key: 'production', label: '{{ __("frontend.vendor.orders.in_production") }}' },
            { key: 'shipped', label: '{{ __("frontend.vendor.orders.shipped") }}' },
            { key: 'transit', label: '{{ __("frontend.vendor.orders.in_transit") }}' },
            { key: 'delivered', label: '{{ __("frontend.vendor.orders.delivered") }}' },
        ];
        let activeStep = 0;
        if (order.status === 'processing') activeStep = 1;
        else if (order.status === 'shipped') activeStep = 3;
        else if (order.status === 'completed') activeStep = 4;

        document.getElementById('dmTimeline').innerHTML = steps.map((s, i) => `
            <div class="tl-step ${i < activeStep ? 'done' : ''} ${i === activeStep ? 'active' : ''}">
                <div class="tl-dot"><i class="fa-solid ${i < activeStep ? 'fa-check' : i === activeStep && activeStep === 4 ? 'fa-check' : 'fa-circle'}"></i></div>
                <div class="tl-label">${s.label}</div>
            </div>
        `).join('');

        const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
        modal.show();
    }

    renderOrders();
</script>
@endpush
