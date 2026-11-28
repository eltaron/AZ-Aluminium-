@extends('layouts.customer')

@section('title', __('frontend.customer.invoices.title'))

@push('styles')
<style>
.summary-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 32px; }
.summary-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px 24px; transition: .3s;
}
.summary-card .sc-label { font-size: 12px; color: #64748b; font-weight: 500; text-transform: uppercase; letter-spacing: .3px; }
.summary-card .sc-value { font-size: 24px; font-weight: 700; color: var(--primary-blue); margin-top: 4px; }
.summary-card .sc-sub { font-size: 12px; color: #94a3b8; margin-top: 2px; }
.summary-card .sc-icon { float: right; font-size: 24px; color: #e2e8f0; }

.controls-bar {
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: 16px; margin-bottom: 24px;
}
.controls-bar .search-box { position: relative; max-width: 340px; width: 100%; }
.controls-bar .search-box input {
    width: 100%; padding: 12px 18px 12px 46px; border-radius: 14px;
    border: 2px solid #e2e8f0; font-size: 14px; background: #fff; transition: .3s;
}
.controls-bar .search-box input:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); outline: none; }
.controls-bar .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
.controls-bar .filter-group { display: flex; gap: 8px; flex-wrap: wrap; }
.controls-bar .filter-group .fil-btn {
    padding: 10px 20px; border-radius: 50px; border: 2px solid #e2e8f0;
    background: #fff; font-size: 13px; font-weight: 500; color: #64748b;
    cursor: pointer; transition: .25s;
}
.controls-bar .filter-group .fil-btn:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
.controls-bar .filter-group .fil-btn.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }

.inv-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 18px;
    padding: 24px 28px; transition: .3s; cursor: pointer;
}
.inv-card:hover { border-color: var(--primary-blue); box-shadow: 0 6px 24px rgba(0,0,0,0.04); }
.inv-card .ic-top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
.inv-card .ic-top .ic-ref { font-weight: 700; color: var(--primary-blue); font-size: 16px; }
.inv-card .ic-top .ic-date { font-size: 13px; color: #94a3b8; }
.inv-card .ic-badge {
    padding: 5px 16px; border-radius: 50px; font-size: 12px; font-weight: 600;
}
.ic-badge.paid { background: #d4edda; color: #155724; }
.ic-badge.pending { background: #fff3cd; color: #856404; }
.ic-badge.overdue { background: #f8d7da; color: #721c24; }
.ic-badge.cancelled { background: #e2e8f0; color: #64748b; }
.ic-badge.partial { background: #cce5ff; color: #004085; }

.inv-card .ic-meta { display: flex; gap: 24px; flex-wrap: wrap; margin-bottom: 14px; }
.inv-card .ic-meta span { font-size: 13px; color: #64748b; }
.inv-card .ic-meta strong { color: var(--primary-blue); }
.inv-card .ic-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding-top: 14px; border-top: 1px solid #f1f5f9; }
.inv-card .ic-bottom .ic-total { font-size: 20px; font-weight: 700; color: var(--primary-blue); }
.inv-card .ic-bottom .ic-actions { display: flex; gap: 8px; }
.inv-card .ic-bottom .ic-actions button, .inv-card .ic-bottom .ic-actions a {
    padding: 8px 18px; border-radius: 10px; font-size: 12px; font-weight: 600;
    border: none; transition: .25s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
}
.inv-card .ic-bottom .ic-actions .btn-dl { background: #eef2f7; color: var(--primary-blue); }
.inv-card .ic-bottom .ic-actions .btn-dl:hover { background: #e2e8f0; }
.inv-card .ic-bottom .ic-actions .btn-pay { background: #d4edda; color: #155724; }
.inv-card .ic-bottom .ic-actions .btn-pay:hover { background: #c3e6cb; }

.modal-content { border-radius: 20px; border: none; padding: 8px; }
.modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 24px 16px; }
.modal-header .modal-title { font-weight: 700; color: var(--primary-blue); }
.modal-body { padding: 24px; }
.inv-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
.inv-detail-grid .idg-item label { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; display: block; }
.inv-detail-grid .idg-item p { font-size: 15px; color: var(--primary-blue); font-weight: 500; margin: 4px 0 0; }
.inv-detail-table { width: 100%; border-collapse: collapse; }
.inv-detail-table th { font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; padding: 10px 0; border-bottom: 2px solid #f1f5f9; text-align: left; }
.inv-detail-table td { padding: 12px 0; font-size: 14px; color: var(--primary-blue); border-bottom: 1px solid #f8fafc; }
.inv-detail-table .idt-sub td { font-weight: 500; color: #64748b; font-size: 13px; border-bottom: none; }
.inv-detail-table .idt-total td { font-weight: 700; font-size: 18px; border-bottom: none; padding-top: 16px; }
.modal-footer { border-top: 1px solid #f1f5f9; padding: 16px 24px; }
.modal-footer .btn-modal { padding: 12px 28px; border-radius: 12px; font-weight: 600; font-size: 14px; border: none; transition: .25s; }

@media (max-width: 576px) {
    .inv-card { padding: 20px; }
    .inv-detail-grid { grid-template-columns: 1fr; }
    .controls-bar { flex-direction: column; align-items: stretch; }
    .controls-bar .search-box { max-width: 100%; }
}
</style>
@endpush

@php
    $invoicesData = $invoices->items();
    $totalCount = count($invoicesData);
    $viewableCount = 0;
    $paidTotal = 0; $paidCount = 0;
    $pendingTotal = 0; $pendingCount = 0;
    $overdueTotal = 0; $overdueCount = 0;
    $invoicesJson = array_map(function($inv) use (&$paidTotal, &$paidCount, &$pendingTotal, &$pendingCount, &$overdueTotal, &$overdueCount, &$viewableCount) {
        $viewable = (bool) ($inv->customer_can_view_details ?? true);
        if ($viewable) {
            if ($inv->status === 'paid') { $paidTotal += $inv->total; $paidCount++; }
            if ($inv->status === 'pending') { $pendingTotal += $inv->total; $pendingCount++; }
            if ($inv->status === 'overdue') { $overdueTotal += $inv->total; $overdueCount++; }
            $viewableCount++;
        }
        $statusMap = [
            'paid' => ['badge' => __('frontend.customer.invoices.paid'), 'class' => 'paid'],
            'pending' => ['badge' => __('frontend.customer.invoices.pending'), 'class' => 'pending'],
            'overdue' => ['badge' => __('frontend.customer.invoices.overdue'), 'class' => 'overdue'],
            'cancelled' => ['badge' => __('frontend.customer.invoices.cancelled'), 'class' => 'cancelled'],
            'partial' => ['badge' => __('frontend.customer.invoices.partial'), 'class' => 'partial'],
        ];
        $s = $statusMap[$inv->status] ?? ['badge' => ucfirst($inv->status), 'class' => $inv->status];
        $items = $viewable ? $inv->items->map(fn($i) => [
            'name' => $i->description,
            'qty' => $i->quantity,
            'price' => '€' . number_format($i->total ?? 0, 2),
        ])->toArray() : [];
        return [
            'id' => $inv->id,
            'ref' => $inv->invoice_number,
            'orderRef' => $inv->order?->order_number ?? '—',
            'date' => $inv->issue_date?->format('d M Y') ?? $inv->created_at->format('d M Y'),
            'dueDate' => $inv->due_date?->format('d M Y') ?? '—',
            'status' => $inv->status,
            'badge' => $s['badge'],
            'badgeClass' => $s['class'],
            'items' => $items,
            'subtotal' => $viewable ? '€' . number_format($inv->subtotal, 2) : '—',
            'taxRate' => number_format($inv->tax_rate ?? 0, 1) . '%',
            'tax' => $viewable ? '€' . number_format($inv->tax_amount, 2) : '—',
            'total' => $viewable ? '€' . number_format($inv->total, 2) : '—',
            'paidDate' => $inv->paid_at ?? null,
            'note' => $viewable ? ($inv->notes ?? ($inv->status === 'paid' ? 'Paid via bank transfer.' : ($inv->status === 'overdue' ? 'Overdue — late fee may apply.' : 'Payment due within 30 days.'))) : null,
            'detailsVisible' => $viewable,
            'pdfUrl' => route('customer.invoices.pdf', $inv),
        ];
    }, $invoicesData);
@endphp

@section('content')
<div class="page-header">
    <h2>{{ __('frontend.customer.invoices.title') }}</h2>
    <p>{{ __('frontend.customer.invoices.subtitle') }}</p>
</div>

<div class="summary-row">
    <div class="summary-card">
        <i class="fa-solid fa-file-invoice sc-icon"></i>
        <div class="sc-label">{{ __('frontend.customer.invoices.total_invoices') }}</div>
        <div class="sc-value">{{ str_pad($viewableCount, 2, '0', STR_PAD_LEFT) }}</div>
    </div>
    <div class="summary-card">
        <i class="fa-solid fa-circle-check sc-icon" style="color:#d4edda;"></i>
        <div class="sc-label">{{ __('frontend.customer.invoices.paid') }}</div>
        <div class="sc-value">€{{ number_format($paidTotal, 0) }}</div>
        <div class="sc-sub">{{ __('frontend.customer.invoices.invoices_count', ['count' => $paidCount]) }}</div>
    </div>
    <div class="summary-card">
        <i class="fa-solid fa-clock sc-icon" style="color:#fff3cd;"></i>
        <div class="sc-label">{{ __('frontend.customer.invoices.pending') }}</div>
        <div class="sc-value">€{{ number_format($pendingTotal, 0) }}</div>
        <div class="sc-sub">{{ __('frontend.customer.invoices.invoices_count', ['count' => $pendingCount]) }}</div>
    </div>
    <div class="summary-card">
        <i class="fa-solid fa-exclamation-circle sc-icon" style="color:#f8d7da;"></i>
        <div class="sc-label">{{ __('frontend.customer.invoices.overdue') }}</div>
        <div class="sc-value">€{{ number_format($overdueTotal, 0) }}</div>
        <div class="sc-sub">{{ __('frontend.customer.invoices.invoices_count', ['count' => $overdueCount]) }}</div>
    </div>
</div>

<div class="controls-bar">
    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchInput" placeholder="{{ __('frontend.customer.invoices.search_placeholder') }}" oninput="filterInvoices()" />
    </div>
    <div class="filter-group">
        <span class="fil-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.customer.invoices.all') }}</span>
        <span class="fil-btn" data-filter="paid" onclick="setFilter(this,'paid')">{{ __('frontend.customer.invoices.paid') }}</span>
        <span class="fil-btn" data-filter="pending" onclick="setFilter(this,'pending')">{{ __('frontend.customer.invoices.pending') }}</span>
        <span class="fil-btn" data-filter="overdue" onclick="setFilter(this,'overdue')">{{ __('frontend.customer.invoices.overdue') }}</span>
    </div>
</div>

<div id="invoicesContainer" class="d-flex flex-column gap-3"></div>

@if($invoices->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $invoices->links() }}
</div>
@endif

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>

<div class="modal fade" id="invModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="invModalContent"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const invoices = @json($invoicesJson);

    let currentFilter = 'all', currentSearch = '';

    function renderInvoices(data) {
        const container = document.getElementById('invoicesContainer');
        if (!data.length) {
            container.innerHTML = `<div class="text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-file-invoice" style="font-size:48px;margin-bottom:16px;display:block;"></i><h5 style="color:var(--primary-blue);">{{ __('frontend.customer.invoices.no_invoices') }}</h5><p>{{ __('frontend.customer.invoices.no_invoices_desc') }}</p></div>`;
            return;
        }
        container.innerHTML = data.map(inv => {
            if (!inv.detailsVisible) {
                return `<div class="inv-card" style="cursor:default;">
                <div class="ic-top">
                    <div>
                        <div class="ic-ref">${inv.ref}</div>
                        <div class="ic-date">${inv.date}</div>
                    </div>
                    <span class="ic-badge ${inv.badgeClass}">${inv.badge}</span>
                </div>
                <div class="ic-meta">
                    <span>{{ __('frontend.customer.invoices.tax') }}: <strong>${inv.taxRate}</strong></span>
                </div>
                <div class="ic-bottom" style="border-top:1px solid #f1f5f9;">
                    <span class="ic-meta" style="margin:0;font-size:12px;color:#94a3b8;">{{ __('frontend.customer.invoices.details_hidden') }}</span>
                    <div class="ic-actions"><a class="btn-dl" onclick="event.stopPropagation();downloadInv(inv)"><i class="fa-solid fa-download me-1"></i> {{ __('frontend.customer.invoices.pdf') }}</a></div>
                </div>
            </div>`;
            }
            const taxInfo = inv.status === 'paid'
                ? `<span>{{ __('frontend.customer.invoices.paid') }} <strong>${inv.paidDate || inv.dueDate}</strong></span>`
                : `<span>{{ __('frontend.customer.invoices.due') }} <strong>${inv.dueDate}</strong></span>`;
            // unpaid invoices can be paid online; every invoice can be downloaded
            const payBtn = `<button type="button" class="btn btn-sm btn-success" onclick="event.stopPropagation(); payInvoice('${inv.ref}', ${inv.id})"><i class="fa-solid fa-credit-card me-1"></i>{{ __('frontend.customer.invoices.pay_now') }}</button>`;
            const pdfBtn = inv.pdfUrl ? `<a class="btn btn-sm btn-outline-secondary" href="${inv.pdfUrl}" onclick="event.stopPropagation()"><i class="fa-solid fa-file-pdf me-1"></i>{{ __('frontend.customer.invoices.pdf') }}</a>` : '';
            const actions = (inv.status === 'pending' || inv.status === 'overdue') ? payBtn + ' ' + pdfBtn : pdfBtn;
            return `<div class="inv-card" onclick="openInvDetail('${inv.ref}')">
                <div class="ic-top">
                    <div>
                        <div class="ic-ref">${inv.ref}</div>
                        <div class="ic-date">{{ __('frontend.customer.invoices.issued') }}: ${inv.date}</div>
                    </div>
                    <span class="ic-badge ${inv.badgeClass}">${inv.badge}</span>
                </div>
                <div class="ic-meta">
                    <span>{{ __('frontend.customer.invoices.order') }}: <strong>${inv.orderRef}</strong></span>
                    ${taxInfo}
                    
                </div>
                <div class="ic-bottom">
                    <div class="ic-total">${inv.total}</div>
                    <div class="ic-actions">${actions}</div>
                </div>
            </div>`;
        }).join('');
    }

    function filterInvoices() { currentSearch = document.getElementById('searchInput').value.toLowerCase().trim(); applyFilters(); }
    function setFilter(el, f) { document.querySelectorAll('.fil-btn').forEach(b => b.classList.remove('active')); el.classList.add('active'); currentFilter = f; applyFilters(); }
    function applyFilters() {
        let filtered = invoices;
        if (currentFilter !== 'all') filtered = filtered.filter(i => i.status === currentFilter);
        if (currentSearch) filtered = filtered.filter(i => i.ref.toLowerCase().includes(currentSearch) || i.orderRef.toLowerCase().includes(currentSearch));
        renderInvoices(filtered);
    }

    function downloadInv(inv) {
        if (inv && inv.pdfUrl) window.location.href = inv.pdfUrl;
    }

    function payInvoice(ref, id) {
        Swal.fire({
            title: '{{ __('frontend.customer.invoices.pay_invoice_title') }}',
            text: `{{ __('frontend.customer.invoices.pay_invoice_text') }}`.replace(':ref', ref),
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#155724',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-credit-card me-1"></i> {{ __('frontend.customer.invoices.proceed_payment') }}',
            cancelButtonText: '{{ __('frontend.customer.cancel') }}',
        }).then(r => { if (r.isConfirmed) window.location.href = '{{ route('customer.invoices') }}' + '/' + id + '/pay'; });
    }

    function openInvDetail(ref) {
        const inv = invoices.find(x => x.ref === ref);
        if (!inv) return;
        const itemsHtml = inv.items.map(i => `<tr><td>${i.name}</td><td style="text-align:center;">${i.qty}</td><td style="text-align:right;">${i.price}</td></tr>`).join('');
        const taxLabel = inv.status === 'paid' ? `<div class="idg-item"><label>{{ __('frontend.customer.invoices.paid_on') }}</label><p style="color:#155724;">${inv.paidDate || inv.dueDate}</p></div>` : `<div class="idg-item"><label>{{ __('frontend.customer.invoices.due_date') }}</label><p>${inv.dueDate}</p></div>`;
        const statusIcon = inv.status === 'paid' ? 'fa-solid fa-circle-check' : inv.status === 'overdue' ? 'fa-solid fa-exclamation-triangle' : 'fa-solid fa-clock';

        document.getElementById('invModalContent').innerHTML = `
            <div class="modal-header">
                <h5 class="modal-title">${inv.ref}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:24px;">
                    <span style="font-size:13px;color:#94a3b8;">{{ __('frontend.customer.invoices.order') }}: <strong>${inv.orderRef}</strong> • {{ __('frontend.customer.invoices.issued') }}: ${inv.date}</span>
                    <span class="ic-badge ${inv.badgeClass}" style="padding:5px 18px;">${inv.badge}</span>
                </div>
                <div class="inv-detail-grid">
                    <div class="idg-item"><label>{{ __('frontend.customer.invoices.order_reference') }}</label><p>${inv.orderRef}</p></div>
                    <div class="idg-item"><label>{{ __('frontend.customer.invoices.status') }}</label><p><i class="${statusIcon}" style="color:${inv.status === 'paid' ? '#155724' : inv.status === 'overdue' ? '#e53e3e' : '#856404'};margin-right:6px;"></i>${inv.badge}</p></div>
                    <div class="idg-item"><label>{{ __('frontend.customer.invoices.issue_date') }}</label><p>${inv.date}</p></div>
                   
                    <div class="idg-item"><label>{{ __('frontend.customer.invoices.payment_method') }}</label><p>${inv.paidDate ? '{{ __('frontend.customer.invoices.bank_transfer') }}' : '—'}</p></div>
                </div>
                <table class="inv-detail-table">
                    <thead><tr><th>{{ __('frontend.customer.invoices.item') }}</th><th style="text-align:center;">{{ __('frontend.customer.invoices.qty') }}</th><th style="text-align:right;">{{ __('frontend.customer.invoices.price') }}</th></tr></thead>
                    <tbody>
                        ${itemsHtml}
                        <tr class="idt-sub"><td colspan="2">{{ __('frontend.customer.invoices.subtotal') }}</td><td style="text-align:right;">${inv.subtotal}</td></tr>
                        <tr class="idt-sub"><td colspan="2">{{ __('frontend.customer.invoices.tax') }} (${inv.taxRate})</td><td style="text-align:right;">${inv.tax}</td></tr>
                        <tr class="idt-total"><td colspan="2">{{ __('frontend.customer.invoices.total') }}</td><td style="text-align:right;">${inv.total}</td></tr>
                    </tbody>
                </table>
                <div style="margin-top:16px;padding:14px 18px;background:#f8fafc;border-radius:12px;font-size:13px;color:#64748b;">
                    <strong style="color:var(--primary-blue);">{{ __('frontend.customer.invoices.note') }}:</strong> ${inv.note}
                </div>
            </div>
            `;
        new bootstrap.Modal(document.getElementById('invModal')).show();
    }

    renderInvoices(invoices);
</script>
@endpush
