@extends('layouts.vendor')

@section('title', __('frontend.vendor.dashboard.title'))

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
  .section-card .sc-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
  .section-card .sc-header h5 { font-weight: 600; color: var(--v-primary); margin: 0; font-size: 16px; }
  .section-card .sc-header a { font-size: 12px; font-weight: 600; color: var(--v-accent); text-decoration: none; cursor: pointer; }

  .qr-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 16px; border-radius: 12px; border: 1px solid #f1f5f9;
    transition: .25s; cursor: pointer; margin-bottom: 6px;
  }
  .qr-item:hover { border-color: #e2e8f0; background: #fafbfc; }
  .qr-item .qr-left { display: flex; align-items: center; gap: 14px; flex: 1; }
  .qr-item .qr-left .qr-avatar { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; color: #fff; }
  .qr-item .qr-left .qr-info p { margin: 0; font-size: 14px; font-weight: 600; color: var(--v-primary); }
  .qr-item .qr-left .qr-info span { font-size: 12px; color: #94a3b8; }
  .qr-item .qr-right { display: flex; align-items: center; gap: 12px; }
  .qr-item .qr-right .qr-status { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; }
  .qr-status.new { background: #dbeafe; color: #1e40af; }
  .qr-status.priced { background: #d1fae5; color: #065f46; }
  .qr-status.declined { background: #fee2e2; color: #991b1b; }
  .qr-item .qr-right .qr-action {
    padding: 6px 16px; border-radius: 8px; font-size: 11px; font-weight: 600;
    border: none; transition: .2s;
  }
  .qr-action.price { background: var(--v-accent); color: #fff; }
  .qr-action.price:hover { background: var(--v-accent-hover); }
  .qr-action.view { background: #eef2f7; color: var(--v-primary); }
  .qr-action.view:hover { background: #e2e8f0; }

  .order-mini {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 16px; border-radius: 12px; border: 1px solid #f1f5f9;
    transition: .25s; cursor: pointer; margin-bottom: 6px;
  }
  .order-mini:hover { border-color: #e2e8f0; }
  .order-mini .om-left p { margin: 0; font-size: 14px; font-weight: 600; color: var(--v-primary); }
  .order-mini .om-left span { font-size: 12px; color: #94a3b8; }
  .order-mini .om-right { display: flex; align-items: center; gap: 12px; }
  .order-mini .om-right .om-status { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; }
  .om-status.processing { background: #dbeafe; color: #1e40af; }
  .om-status.shipped { background: #fef3c7; color: #92400e; }
  .om-status.completed { background: #d1fae5; color: #065f46; }
  .om-status.pending { background: #f1f5f9; color: #475569; }

  @media (max-width: 576px) {
    .stat-card { padding: 20px; }
    .stat-card .sc-number { font-size: 26px; }
    .section-card { padding: 20px; }
    .qr-item { flex-wrap: wrap; gap: 8px; }
    .order-mini { flex-wrap: wrap; gap: 8px; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.vendor.dashboard.welcome', ['name' => $supplier->company_name]) }}</h2>
        <p>{{ __('frontend.vendor.dashboard.subtitle') }}</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-3">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-file-lines"></i></span>
                        <span class="sc-badge" style="background:#dbeafe;color:#1e40af;">NEW</span>
                    </div>
                    <div class="sc-number">{{ str_pad($pendingQuotes, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.dashboard.pending_quotes') }}</div>
                </div>
                <div class="sc-footer" style="color:var(--v-accent);">
                    {{ __('frontend.vendor.dashboard.price_now') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#fef3c7;color:#92400e;"><i class="fa-solid fa-truck"></i></span>
                        <span class="sc-badge" style="background:#fef3c7;color:#92400e;">{{ __('frontend.static.vendor_dashboard.active') }}</span>
                    </div>
                    <div class="sc-number">{{ str_pad($activeOrders, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.dashboard.active_orders') }}</div>
                </div>
                <div class="sc-footer" style="color:var(--v-primary);">
                    {{ __('frontend.vendor.dashboard.view_all') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-circle-check"></i></span>
                    </div>
                    <div class="sc-number">{{ str_pad($completedOrders, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="sc-label">{{ __('frontend.vendor.dashboard.completed_orders') }}</div>
                </div>
                <div class="sc-footer" style="color:var(--v-primary);">
                    {{ __('frontend.vendor.dashboard.this_month') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="stat-card">
                <div>
                    <div class="sc-top">
                        <span class="sc-icon" style="background:#f1f5f9;color:var(--v-primary);"><i class="fa-solid fa-euro-sign"></i></span>
                        <span class="sc-badge" style="background:#d1fae5;color:#065f46;">+18%</span>
                    </div>
                    <div class="sc-number">&euro;{{ number_format($totalQuotes * 1000, 1) }}K</div>
                    <div class="sc-label">{{ __('frontend.vendor.dashboard.total_revenue') }}</div>
                </div>
                <div class="sc-footer" style="color:var(--v-accent);">
                    {{ __('frontend.vendor.dashboard.view_reports') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="section-card">
                <div class="sc-header">
                    <h5><i class="fa-solid fa-file-lines me-2" style="color:var(--v-accent);"></i>{{ __('frontend.vendor.dashboard.recent_quotes') }}</h5>
                    <a href="{{ route('vendor.quotes') }}">{{ __('frontend.vendor.dashboard.view_all') }}</a>
                </div>
                <div id="recentQuotes"></div>
            </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="section-card">
                <div class="sc-header">
                    <h5><i class="fa-solid fa-truck me-2" style="color:var(--v-accent);"></i>{{ __('frontend.vendor.dashboard.recent_orders') }}</h5>
                    <a href="{{ route('vendor.orders') }}">{{ __('frontend.vendor.dashboard.view_all') }}</a>
                </div>
                <div id="recentOrders"></div>
            </div>
        </div>
    </div>
</div>

<footer class="v-footer">
    <span>&copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</span>
    <span>{{ __('frontend.layout.vendor_portal') }} <i class="fa-solid fa-circle" style="font-size:6px;color:var(--v-accent);margin:0 6px;"></i> Powered by AZ Platform</span>
</footer>
@endsection

@push('scripts')
@php
$colors = ['#1e40af', '#065f46', '#92400e', '#6b21a8', '#15803d', '#be185d', '#1d4ed8', '#a16207'];

$quoteRequestsJson = $recentQuotes->map(function($sq) use ($colors) {
    $name = $sq->quote->customer->contact_name ?? $sq->quote->customer->company_name ?? 'Unknown';
    $words = explode(' ', trim($name));
    $initials = strtoupper(substr($words[0] ?? '', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? '', 1, 1)));
    $idx = abs(crc32($name)) % count($colors);
    $statusMap = ['pending' => 'new', 'accepted' => 'priced', 'rejected' => 'declined'];
    $labelMap = ['pending' => __('frontend.vendor.dashboard.new'), 'accepted' => __('frontend.vendor.dashboard.quoted'), 'rejected' => __('frontend.vendor.dashboard.declined')];
    $product = $sq->quote->items->first()?->description ?? 'Quote Request';
    return [
        'customer' => $name,
        'company' => $sq->quote->customer->company_name ?? '',
        'initials' => $initials,
        'bg' => $colors[$idx],
        'product' => $product,
        'status' => $statusMap[$sq->status] ?? 'new',
        'statusLabel' => $labelMap[$sq->status] ?? 'New',
        'statusClass' => $statusMap[$sq->status] ?? 'new',
        'date' => $sq->created_at->diffForHumans(),
    ];
})->values()->toArray();

$statusMapOrder = ['pending' => 'pending', 'ordered' => 'processing', 'received' => 'completed', 'cancelled' => 'cancelled'];
    $labelMapOrder = ['pending' => __('frontend.vendor.dashboard.pending'), 'ordered' => __('frontend.vendor.dashboard.processing'), 'received' => __('frontend.vendor.dashboard.completed'), 'cancelled' => __('frontend.vendor.dashboard.cancelled')];

$ordersJson = $recentOrders->map(function($po) use ($statusMapOrder, $labelMapOrder) {
    $st = $statusMapOrder[$po->status] ?? 'pending';
    return [
        'ref' => $po->po_number,
        'product' => $po->order->items->first()?->description ?? 'Product',
        'customer' => $po->order->customer->contact_name ?? $po->order->customer->company_name ?? 'Unknown',
        'status' => $st,
        'statusLabel' => $labelMapOrder[$po->status] ?? 'Pending',
        'statusClass' => $st,
    ];
})->values()->toArray();
@endphp
<script>
    const quoteRequests = @json($quoteRequestsJson);
    const orders = @json($ordersJson);

    function renderQuoteRequests() {
        const container = document.getElementById('recentQuotes');
        if (!quoteRequests.length) {
            container.innerHTML = '<div style="text-align:center;padding:30px 0;color:#94a3b8;"><i class="fa-solid fa-inbox" style="font-size:32px;display:block;margin-bottom:8px;"></i><span>{{ __("frontend.vendor.dashboard.no_recent_quotes") }}</span></div>';
            return;
        }
        container.innerHTML = quoteRequests.map(q => `
            <div class="qr-item" onclick="location.href='{{ route('vendor.quotes') }}'">
                <div class="qr-left">
                    <div class="qr-avatar" style="background:${q.bg};">${q.initials}</div>
                    <div class="qr-info">
                        <p>${q.customer}</p>
                        <span>${q.product} &middot; ${q.date}</span>
                    </div>
                </div>
                <div class="qr-right">
                    <span class="qr-status ${q.statusClass}">${q.statusLabel}</span>
                    <button class="qr-action ${q.status === 'new' ? 'price' : 'view'}" onclick="event.stopPropagation();location.href='{{ route('vendor.quotes') }}'">${q.status === 'new' ? '{{ __("frontend.vendor.dashboard.price_now") }}' : '{{ __("frontend.vendor.dashboard.view") }}'}</button>
                </div>
            </div>
        `).join('');
    }

    function renderOrders() {
        const container = document.getElementById('recentOrders');
        if (!orders.length) {
            container.innerHTML = '<div style="text-align:center;padding:30px 0;color:#94a3b8;"><i class="fa-solid fa-truck" style="font-size:32px;display:block;margin-bottom:8px;"></i><span>{{ __("frontend.vendor.dashboard.no_recent_orders") }}</span></div>';
            return;
        }
        container.innerHTML = orders.map(o => `
            <div class="order-mini" onclick="location.href='{{ route('vendor.orders') }}'">
                <div class="om-left">
                    <p>${o.ref}</p>
                    <span>${o.product} &middot; ${o.customer}</span>
                </div>
                <div class="om-right">
                    <span class="om-status ${o.statusClass}">${o.statusLabel}</span>
                </div>
            </div>
        `).join('');
    }

    renderQuoteRequests();
    renderOrders();

    document.addEventListener('DOMContentLoaded', () => {
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        Toast.fire({ icon: 'success', title: 'Welcome back, {{ $supplier->company_name }}!' });
    });
</script>
@endpush
