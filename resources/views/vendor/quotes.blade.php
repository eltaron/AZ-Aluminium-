@extends('layouts.vendor')

@section('title', __('frontend.vendor.quotes.title'))

@push('styles')
<style>
  .section-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 24px 28px; }

  .controls-bar { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-bottom: 24px; }
  .controls-bar .search-wrap { position: relative; flex: 1; min-width: 200px; }
  .controls-bar .search-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 15px; }
  .controls-bar .search-wrap input {
    width: 100%; padding: 10px 16px 10px 40px; border: 1px solid #e2e8f0;
    border-radius: 12px; font-size: 13px; font-family: 'Poppins', sans-serif;
    background: #fff; transition: .25s;
  }
  .controls-bar .search-wrap input:focus { outline: none; border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
  .controls-bar .filter-group { display: flex; gap: 4px; }
  .controls-bar .filter-group button {
    padding: 8px 16px; border-radius: 10px; border: 1px solid #e2e8f0;
    background: #fff; font-size: 12px; font-weight: 600; color: #64748b;
    transition: .2s; font-family: 'Poppins', sans-serif; cursor: pointer;
  }
  .controls-bar .filter-group button:hover { border-color: var(--v-accent); color: var(--v-accent); }
  .controls-bar .filter-group button.active { background: var(--v-accent); border-color: var(--v-accent); color: #fff; }
  .controls-bar .sort-wrap select {
    padding: 8px 14px; border-radius: 10px; border: 1px solid #e2e8f0;
    background: #fff; font-size: 12px; font-weight: 600; color: #64748b;
    font-family: 'Poppins', sans-serif; cursor: pointer;
  }
  .controls-bar .sort-wrap select:focus { outline: none; border-color: var(--v-accent); }

  .summary-row { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 28px; }
  .summary-row .summary-item {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
    padding: 14px 22px; display: flex; align-items: center; gap: 14px; flex: 1; min-width: 120px;
  }
  .summary-row .summary-item .sum-icon {
    width: 42px; height: 42px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
  }
  .summary-row .summary-item .sum-info .sum-num { font-size: 22px; font-weight: 700; color: var(--v-primary); line-height: 1.2; }
  .summary-row .summary-item .sum-info .sum-label { font-size: 11px; color: #94a3b8; font-weight: 500; }

  .quote-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .quote-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
    padding: 20px; transition: .3s; display: flex; flex-direction: column;
  }
  .quote-card:hover { border-color: var(--v-accent); box-shadow: 0 8px 25px rgba(0,0,0,0.04); }
  .quote-card .qc-top { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
  .quote-card .qc-top .qc-avatar { width: 46px; height: 46px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 16px; color: #fff; flex-shrink: 0; }
  .quote-card .qc-top .qc-meta { flex: 1; }
  .quote-card .qc-top .qc-meta .qc-name { font-weight: 600; color: var(--v-primary); margin: 0; font-size: 15px; }
  .quote-card .qc-top .qc-meta .qc-company { font-size: 12px; color: #94a3b8; margin: 0; }
  .quote-card .qc-top .qc-badge { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; flex-shrink: 0; }

  .qc-product { margin-bottom: 12px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .qc-product .qc-prod-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
  .qc-product .qc-prod-name { font-size: 13px; font-weight: 500; color: var(--v-primary); margin: 0; }
  .qc-product .qc-prod-lang {
    font-size: 10px; font-weight: 600; padding: 2px 10px; border-radius: 50px;
    background: #f1f5f9; color: #64748b; margin-left: auto;
  }
  .qc-product .qc-prod-lang.lang-nl { background: #dbeafe; color: #1e40af; }
  .qc-product .qc-prod-lang.lang-tr { background: #fef3c7; color: #92400e; }

  .quote-card .qc-bottom { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 12px; border-top: 1px solid #f1f5f9; }
  .quote-card .qc-bottom .qc-date { font-size: 11px; color: #94a3b8; }
  .quote-card .qc-bottom .qc-action {
    padding: 8px 20px; border-radius: 10px; font-size: 12px; font-weight: 600;
    border: none; transition: .2s; font-family: 'Poppins', sans-serif; cursor: pointer;
  }
  .qc-action.price { background: var(--v-accent); color: #fff; }
  .qc-action.price:hover { background: var(--v-accent-hover); }
  .qc-action.view { background: #eef2f7; color: var(--v-primary); }
  .qc-action.view:hover { background: #e2e8f0; }

  .badge-new { background: #dbeafe; color: #1e40af; }
  .badge-priced { background: #d1fae5; color: #065f46; }
  .badge-declined { background: #fee2e2; color: #991b1b; }

  .form-modal .modal-content { border-radius: 18px; border: none; overflow: hidden; }
  .form-modal .modal-header { background: var(--v-sidebar-bg); color: #fff; border: none; padding: 20px 28px; }
  .form-modal .modal-header .btn-close { filter: brightness(0) invert(1); }
  .form-modal .modal-body { padding: 24px 28px; max-height: 70vh; overflow-y: auto; }

  .fm-cust-info { background: #f8fafc; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 16px; }
  .fm-cust-info .ci-avatar { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 15px; color: #fff; flex-shrink: 0; }
  .fm-cust-info .ci-meta p { margin: 0; font-weight: 600; color: var(--v-primary); }
  .fm-cust-info .ci-meta span { font-size: 12px; color: #94a3b8; }

  .fm-group { margin-bottom: 20px; border: 1px solid #f1f5f9; border-radius: 14px; overflow: hidden; }
  .fm-group-header {
    background: #fafbfc; padding: 12px 18px; font-weight: 600; font-size: 13px;
    color: var(--v-primary); border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; gap: 8px;
  }
  .fm-group-header i { font-size: 14px; color: var(--v-accent); }
  .fm-group-body { padding: 16px 18px; }

  .fm-row { display: flex; gap: 12px; margin-bottom: 12px; }
  .fm-row:last-child { margin-bottom: 0; }
  .fm-field { flex: 1; min-width: 0; }
  .fm-field .fm-label { display: block; font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 4px; text-transform: uppercase; letter-spacing: .3px; }
  .fm-field .fm-label .fm-lang { font-weight: 400; text-transform: none; color: #94a3b8; font-size: 10px; margin-left: 4px; }

  .fm-field input[type="text"], .fm-field input[type="number"], .fm-field input[type="tel"],
  .fm-field input[type="email"], .fm-field input[type="date"], .fm-field textarea, .fm-field select {
    width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px;
    font-size: 13px; font-family: 'Poppins', sans-serif; transition: .2s;
    background: #fff;
  }
  .fm-field textarea { resize: vertical; min-height: 60px; }
  .fm-field input:focus, .fm-field textarea:focus, .fm-field select:focus {
    outline: none; border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,0.08);
  }

  .fm-field .fm-price-wrap { display: flex; align-items: center; gap: 6px; margin-top: 6px; }
  .fm-field .fm-price-wrap .fm-price-sign { font-size: 12px; font-weight: 600; color: var(--v-accent); }
  .fm-field .fm-price-wrap input[type="number"] {
    width: 100px; padding: 6px 10px; border: 1px solid #e2e8f0; border-radius: 8px;
    font-size: 13px; text-align: right; font-family: 'Poppins', sans-serif; transition: .2s;
  }
  .fm-field .fm-price-wrap input[type="number"]:focus {
    outline: none; border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,0.08);
  }

  .fm-radio-group { display: flex; flex-wrap: wrap; gap: 6px; }
  .fm-radio-group label {
    display: flex; align-items: center; gap: 6px; padding: 6px 14px;
    border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer;
    font-size: 12px; font-weight: 500; color: var(--v-primary); transition: .2s;
  }
  .fm-radio-group label:hover { border-color: var(--v-accent); }
  .fm-radio-group input[type="radio"]:checked + span { color: var(--v-accent); font-weight: 600; }
  .fm-radio-group input[type="radio"]:checked ~ span { color: var(--v-accent); }
  .fm-radio-group label:has(input:checked) { border-color: var(--v-accent); background: #f0fdf4; }
  .fm-radio-group input[type="radio"] { display: none; }

  .fm-check-group { display: flex; flex-wrap: wrap; gap: 6px; }
  .fm-check-group label {
    display: flex; align-items: center; gap: 6px; padding: 6px 14px;
    border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer;
    font-size: 12px; font-weight: 500; color: var(--v-primary); transition: .2s;
  }
  .fm-check-group label:hover { border-color: var(--v-accent); }
  .fm-check-group label:has(input:checked) { border-color: var(--v-accent); background: #f0fdf4; }
  .fm-check-group input[type="checkbox"] { accent-color: var(--v-accent); }

  .fm-color-swatch { display: flex; gap: 8px; flex-wrap: wrap; }
  .fm-color-swatch .cs-item {
    width: 40px; height: 40px; border-radius: 50%; border: 2px solid #e2e8f0;
    cursor: pointer; transition: .2s; position: relative;
  }
  .fm-color-swatch .cs-item:hover { transform: scale(1.1); }
  .fm-color-swatch .cs-item.active { border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,0.2); }
  .fm-color-swatch .cs-item .cs-check { display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); color: #fff; font-size: 14px; text-shadow: 0 1px 3px rgba(0,0,0,0.3); }
  .fm-color-swatch .cs-item.active .cs-check { display: block; }

  .fm-table-wrap { overflow-x: auto; }
  .fm-table { width: 100%; border-collapse: collapse; font-size: 12px; }
  .fm-table th { background: #f8fafc; padding: 8px 10px; font-weight: 600; color: #64748b; text-align: left; border-bottom: 2px solid #e2e8f0; font-size: 11px; text-transform: uppercase; letter-spacing: .4px; }
  .fm-table td { padding: 6px 10px; border-bottom: 1px solid #f1f5f9; }
  .fm-table td input { width: 100%; padding: 6px 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; font-family: 'Poppins', sans-serif; }
  .fm-table td input:focus { outline: none; border-color: var(--v-accent); }

  .fm-table-extras { margin-top: 6px; }
  .fm-table-extras button { padding: 4px 12px; border-radius: 6px; border: 1px solid #e2e8f0; background: #fff; font-size: 11px; font-weight: 500; cursor: pointer; transition: .2s; font-family: 'Poppins', sans-serif; }
  .fm-table-extras button:hover { border-color: var(--v-accent); color: var(--v-accent); }

  .fm-structure { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .fm-structure .strut-item { flex: 1; min-width: 80px; }
  .fm-structure .strut-item input { width: 100%; padding: 6px 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; text-align: center; font-family: 'Poppins', sans-serif; }
  .fm-structure .strut-item input:focus { outline: none; border-color: var(--v-accent); }
  .fm-structure .strut-plus { font-size: 16px; font-weight: 600; color: #94a3b8; }

  .fm-pricing-summary {
    margin-top: 20px; padding: 16px 20px; background: #f8fafc;
    border-radius: 12px; border: 1px solid #e2e8f0;
  }
  .fm-pricing-summary .ps-row { display: flex; align-items: center; justify-content: space-between; padding: 4px 0; }
  .fm-pricing-summary .ps-row label { font-size: 13px; color: #64748b; font-weight: 500; margin: 0; }
  .fm-pricing-summary .ps-row .ps-value { font-weight: 600; color: var(--v-primary); font-size: 14px; }
  .fm-pricing-summary .ps-row .ps-input { width: 100px; padding: 6px 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; text-align: right; font-family: 'Poppins', sans-serif; }
  .fm-pricing-summary .ps-row .ps-input:focus { outline: none; border-color: var(--v-accent); box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
  .fm-pricing-summary .ps-divider { border-top: 1px solid #e2e8f0; margin: 8px 0; padding-top: 8px; }
  .fm-pricing-summary .ps-total { font-weight: 700; font-size: 20px; color: var(--v-primary); }

  .fm-footer { display: flex; gap: 8px; justify-content: flex-end; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
  .fm-footer button { padding: 10px 24px; border-radius: 10px; font-size: 12px; font-weight: 600; border: none; transition: .2s; font-family: 'Poppins', sans-serif; cursor: pointer; }

  .empty-state { text-align: center; padding: 60px 20px; color: #94a3b8; }
  .empty-state i { font-size: 48px; margin-bottom: 16px; display: block; }
  .empty-state p { font-size: 14px; margin: 0; }
  .pagination-wrap { margin-top: 24px; display: flex; justify-content: center; }

  @media (max-width: 992px) {
    .quote-grid { grid-template-columns: 1fr; }
    .form-modal .modal-body { padding: 16px; max-height: 60vh; }
  }
  @media (max-width: 576px) {
    .section-card { padding: 20px; }
    .controls-bar { flex-direction: column; align-items: stretch; }
    .controls-bar .filter-group { flex-wrap: wrap; }
    .controls-bar .filter-group button { flex: 1; text-align: center; }
    .summary-row { flex-direction: column; }
    .fm-row { flex-direction: column; }
    .fm-group-body { padding: 12px; }
  }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <h2>{{ __('frontend.vendor.quotes.title') }}</h2>
        <p>{{ __('frontend.vendor.quotes.subtitle') }}</p>
    </div>

    <div class="controls-bar">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="{{ __('frontend.vendor.quotes.search_placeholder') }}" oninput="renderQuotes()" />
        </div>
        <div class="filter-group" id="filterGroup">
            <button class="active" data-filter="all" onclick="setFilter(this)">{{ __('frontend.vendor.quotes.all') }}</button>
            <button data-filter="new" onclick="setFilter(this)">{{ __('frontend.vendor.quotes.new') }}</button>
            <button data-filter="priced" onclick="setFilter(this)">{{ __('frontend.vendor.quotes.quoted') }}</button>
            <button data-filter="declined" onclick="setFilter(this)">{{ __('frontend.vendor.quotes.declined') }}</button>
        </div>
        <div class="sort-wrap">
            <select id="sortSelect" onchange="renderQuotes()">
                <option value="newest">{{ __('frontend.vendor.quotes.newest') }}</option>
                <option value="oldest">{{ __('frontend.vendor.quotes.oldest') }}</option>
            </select>
        </div>
    </div>

    <div class="summary-row" id="summaryRow">
        <div class="summary-item">
            <span class="sum-icon" style="background:#f1f5f9;color:var(--v-primary);"><i class="fa-solid fa-file-lines"></i></span>
            <div class="sum-info">
                <div class="sum-num" id="sumTotal">{{ str_pad($quotes->total(), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sum-label">{{ __('frontend.vendor.quotes.total') }}</div>
            </div>
        </div>
        <div class="summary-item">
            <span class="sum-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-clock"></i></span>
            <div class="sum-info">
                <div class="sum-num" id="sumNew">{{ str_pad($quotes->where('status', 'pending')->count(), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sum-label">{{ __('frontend.vendor.quotes.new') }}</div>
            </div>
        </div>
        <div class="summary-item">
            <span class="sum-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-circle-check"></i></span>
            <div class="sum-info">
                <div class="sum-num" id="sumPriced">{{ str_pad($quotes->where('status', 'accepted')->count(), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sum-label">{{ __('frontend.vendor.quotes.quoted') }}</div>
            </div>
        </div>
        <div class="summary-item">
            <span class="sum-icon" style="background:#fee2e2;color:#991b1b;"><i class="fa-solid fa-circle-xmark"></i></span>
            <div class="sum-info">
                <div class="sum-num" id="sumDeclined">{{ str_pad($quotes->where('status', 'rejected')->count(), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sum-label">{{ __('frontend.vendor.quotes.declined') }}</div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="quote-grid" id="quoteGrid"></div>
    </div>

    <div class="pagination-wrap">
        {{ $quotes->links() }}
    </div>
</div>

<footer class="v-footer">
    <span>&copy; 2026 AZ Aluminium. {{ __('frontend.footer.rights') }}</span>
    <span>{{ __('frontend.layout.vendor_portal') }} <i class="fa-solid fa-circle" style="font-size:6px;color:var(--v-accent);margin:0 6px;"></i> Powered by AZ Platform</span>
</footer>

<div class="modal fade form-modal" id="formModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalTitle"><i class="fa-solid fa-file-lines me-2"></i>{{ __('frontend.vendor.quotes.price_quote') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="formModalBody"></div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;padding:16px 28px;">
                <div style="display:flex;gap:12px;align-items:center;width:100%;justify-content:flex-end;">
                    <button class="btn btn-sm" style="background:#f1f5f9;color:var(--v-primary);border-radius:10px;font-weight:600;padding:8px 20px;" data-bs-dismiss="modal">{{ __('frontend.vendor.quotes.cancel') }}</button>
                    <button class="btn btn-sm" style="background:#e2e8f0;color:var(--v-primary);border-radius:10px;font-weight:600;padding:8px 20px;" onclick="saveFormDraft()">{{ __('frontend.vendor.quotes.save_draft') }}</button>
                    <button class="btn btn-sm" style="background:var(--v-accent);color:#fff;border-radius:10px;font-weight:600;padding:8px 24px;" onclick="sendFormQuote()"><i class="fa-solid fa-paper-plane me-1"></i> {{ __('frontend.vendor.quotes.send_quote') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade form-modal" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-file-lines me-2"></i>{{ __('frontend.vendor.quotes.quote_details') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailModalBody"></div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;padding:16px 28px;">
                <div style="display:flex;gap:12px;width:100%;justify-content:flex-end;">
                    <button class="btn btn-sm" style="background:#f1f5f9;color:var(--v-primary);border-radius:10px;font-weight:600;padding:8px 20px;" data-bs-dismiss="modal">{{ __('frontend.vendor.quotes.close') }}</button>
                    <button class="btn btn-sm" id="reviseBtn" style="background:var(--v-accent);color:#fff;border-radius:10px;font-weight:600;padding:8px 24px;display:none;" onclick="reviseQuote()"><i class="fa-solid fa-pen-to-square me-1"></i> {{ __('frontend.vendor.quotes.revise_quote') }}</button>
                    <button class="btn btn-sm" id="reopenBtn" style="background:#dbeafe;color:#1e40af;border-radius:10px;font-weight:600;padding:8px 24px;display:none;" onclick="reopenQuote()"><i class="fa-solid fa-rotate-left me-1"></i> {{ __('frontend.vendor.quotes.reopen') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
$colors = ['#1e40af', '#065f46', '#92400e', '#6b21a8', '#15803d', '#be185d', '#1d4ed8', '#a16207'];

$quotesJson = $quotes->map(function($sq) use ($colors) {
    $name = $sq->quote->customer->contact_name ?? $sq->quote->customer->company_name ?? 'Unknown';
    $words = explode(' ', trim($name));
    $initials = strtoupper(substr($words[0] ?? '', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? '', 1, 1)));
    $idx = abs(crc32($name)) % count($colors);
    $statusMap = ['pending' => 'new', 'draft' => 'new', 'sent' => 'priced', 'accepted' => 'priced', 'rejected' => 'declined'];
    $labelMap = ['pending' => __('frontend.vendor.quotes.status_new'), 'draft' => __('frontend.vendor.quotes.status_draft'), 'sent' => __('frontend.vendor.quotes.status_quoted'), 'accepted' => __('frontend.vendor.quotes.status_accepted'), 'rejected' => __('frontend.vendor.quotes.status_declined')];
    $product = $sq->quote->items->first()?->description ?? 'Quote Request';
    $config = $sq->quote->configurator_data;
    $productType = is_array($config) && isset($config['type']) ? $config['type'] : 'overkapping';
    $lang = $sq->quote->customer->language ?? 'nl';
    return [
        'id' => $sq->id,
        'customer' => $name,
        'company' => $sq->quote->customer->company_name ?? '',
        'initials' => $initials,
        'bg' => $colors[$idx],
        'product' => $product,
        'productType' => $productType,
        'lang' => $lang,
        'date' => $sq->created_at->format('d M Y'),
        'status' => $statusMap[$sq->status] ?? 'new',
        'statusLabel' => $labelMap[$sq->status] ?? __('frontend.vendor.quotes.status_new'),
        'statusClass' => $statusMap[$sq->status] ?? 'new',
        'formData' => $sq->details['form_data'] ?? null,
        'notes' => $sq->notes,
        'pricing' => $sq->amount ? ['subtotal' => (float) ($sq->details['subtotal'] ?? $sq->amount), 'discount' => (float) ($sq->details['discount'] ?? 0), 'tax' => (float) ($sq->details['tax'] ?? 0), 'grandTotal' => (float) $sq->amount] : null,
    ];
})->values()->toArray();
@endphp
<script>
    const quotes = @json($quotesJson);

    let currentFilter = 'all';
    let activeQuoteId = null;

    function setFilter(btn) {
        document.querySelectorAll('#filterGroup button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = btn.dataset.filter;
        renderQuotes();
    }

    function getFilteredQuotes() {
        const search = document.getElementById('searchInput').value.toLowerCase().trim();
        const sort = document.getElementById('sortSelect').value;
        let filtered = quotes.filter(q => {
            if (currentFilter !== 'all' && q.status !== currentFilter) return false;
            if (search) {
                const match = q.customer.toLowerCase().includes(search) || q.product.toLowerCase().includes(search);
                if (!match) return false;
            }
            return true;
        });
        if (sort === 'newest') filtered.sort((a, b) => new Date(b.date) - new Date(a.date));
        else filtered.sort((a, b) => new Date(a.date) - new Date(b.date));
        return filtered;
    }

    function updateSummary() {
        document.getElementById('sumTotal').textContent = String(quotes.length).padStart(2, '0');
        document.getElementById('sumNew').textContent = String(quotes.filter(q => q.status === 'new').length).padStart(2, '0');
        document.getElementById('sumPriced').textContent = String(quotes.filter(q => q.status === 'priced').length).padStart(2, '0');
        document.getElementById('sumDeclined').textContent = String(quotes.filter(q => q.status === 'declined').length).padStart(2, '0');
    }

    const FORM_META = {
        overkapping: { icon: 'fa-solid fa-umbrella', color: '#10b981' },
        zipperde: { icon: 'fa-solid fa-arrows-up-down', color: '#f59e0b' },
        pvc: { icon: 'fa-solid fa-window-maximize', color: '#3b82f6' },
        plisse: { icon: 'fa-solid fa-bars-staggered', color: '#8b5cf6' },
        plisse_hor: { icon: 'fa-solid fa-grip', color: '#ec4899' },
        glas: { icon: 'fa-solid fa-cube', color: '#06b6d4' },
    };

    const LANG_META = { nl: { label: 'NL', cls: 'lang-nl' }, tr: { label: 'TR', cls: 'lang-tr' } };

    function renderQuotes() {
        const filtered = getFilteredQuotes();
        const grid = document.getElementById('quoteGrid');
        if (filtered.length === 0) {
            grid.innerHTML = '<div class="empty-state"><i class="fa-solid fa-face-frown"></i><p>{{ __('frontend.vendor.quotes.no_quotes') }}</p></div>';
            return;
        }
        grid.innerHTML = filtered.map(q => {
            const isNew = q.status === 'new';
            const meta = FORM_META[q.productType] || { icon: 'fa-file-lines', color: '#64748b' };
            const lang = LANG_META[q.lang] || { label: '', cls: '' };
            return `
                <div class="quote-card">
                    <div class="qc-top">
                        <div class="qc-avatar" style="background:${q.bg};">${q.initials}</div>
                        <div class="qc-meta">
                            <p class="qc-name">${q.customer}</p>
                            <p class="qc-company">${q.company}</p>
                        </div>
                        <span class="qc-badge badge-${q.statusClass}">${q.statusLabel}</span>
                    </div>
                    <div class="qc-product">
                        <span class="qc-prod-icon" style="background:${meta.color}20;color:${meta.color};"><i class="${meta.icon}"></i></span>
                        <p class="qc-prod-name">${q.product}</p>
                        <span class="qc-prod-lang ${lang.cls}">${lang.label}</span>
                    </div>
                    <div class="qc-bottom">
                        <span class="qc-date"><i class="fa-solid fa-calendar me-1"></i>${q.date}</span>
                        <button class="qc-action ${isNew ? 'price' : 'view'}" onclick="${isNew ? `openFormModal(${q.id})` : `openDetailModal(${q.id})`}">${isNew ? '{{ __('frontend.vendor.quotes.price_now') }}' : '{{ __('frontend.vendor.quotes.view') }}'}</button>
                    </div>
                </div>
            `;
        }).join('');
        updateSummary();
    }

    const FORM_DEFS = {
        overkapping: {
            title: 'Overkapping &mdash; Bestelformulier',
            lang: 'NL',
            groups: [
                { title: 'Contactgegevens', icon: 'fa-address-card', fields: [
                    { type: 'text', id: 'name_nl', label: 'Naam', col: 'half' },
                    { type: 'tel', id: 'phone_nl', label: 'Telefoon', col: 'half' },
                    { type: 'email', id: 'email_nl', label: 'E-mail', col: 'half' },
                    { type: 'date', id: 'datum', label: 'Datum', col: 'half' },
                    { type: 'textarea', id: 'adres', label: 'Adres & Postcode', col: 'full' },
                ]},
                { title: 'Afmetingen', icon: 'fa-ruler-combined', fields: [
                    { type: 'text', id: 'breedte', label: 'Breedte (Width)' },
                    { type: 'radios', id: 'diepte_type', label: 'Diepte (Depth)', options: [
                        { v: 'standard', l: 'Standard' }, { v: 'post', l: 'Including post' },
                    ]},
                    { type: 'text', id: 'diepte_val', label: 'Diepte &mdash; Value' },
                    { type: 'dimension', id: 'hoogte', label: 'Hoogte (Height)',
                        sub1: { label: 'Wall plate (Muurplaat)', id: 'muurplaat' },
                        sub2: { label: 'Passage height (Doorloophoogte)', id: 'doorloophoogte' } },
                ]},
                { title: 'Dak (Roof)', icon: 'fa-arrow-up-from-bracket', fields: [
                    { type: 'radios', id: 'dak', label: 'Dak Type', options: [
                        { v: 'poly_clear', l: 'Polycarbonate &mdash; Clear (Helder)' },
                        { v: 'poly_opal', l: 'Polycarbonate &mdash; Opal' },
                        { v: 'glas_clear', l: 'Glass &mdash; Clear (Helder)' },
                        { v: 'glas_opal', l: 'Glass &mdash; Opal' },
                        { v: 'glas_getint', l: 'Glass &mdash; Tinted (Getint)' },
                    ]},
                ]},
                { title: 'Goot & Profiel', icon: 'fa-paint-roller', fields: [
                    { type: 'radios', id: 'goot', label: 'Goot (Gutter)', options: [
                        { v: 'modern_strak', l: 'Modern Sleek (Modern Strak)', def: true },
                    ]},
                    { type: 'color_swatch', id: 'profiel_kleur', label: 'Profiel Kleur (Profile Color)', options: [
                        { v: 'ral7016', l: 'Anthracite RAL 7016', color: '#383e42' },
                        { v: 'ral9001', l: 'Cream RAL 9001', color: '#fdf4e3' },
                        { v: 'ral9005', l: 'Black RAL 9005 (Zwart)', color: '#0a0a0a' },
                    ]},
                ]},
                { title: 'LED Verlichting', icon: 'fa-lightbulb', fields: [
                    { type: 'select', id: 'led_qty', label: 'LED Quantity per beam (Ligger)', options: [
                        { v: '1', l: '1' }, { v: '2', l: '2' }, { v: '3', l: '3' }, { v: '4', l: '4' },
                    ]},
                    { type: 'radios', id: 'led_type', label: 'LED Type', options: [
                        { v: 'cold', l: 'Cold (Koud)' }, { v: 'warm', l: 'Warm' },
                    ]},
                ]},
                { title: 'Voorkant (Front Side)', icon: 'fa-door-open', fields: [
                    { type: 'radios', id: 'voorkant', label: 'Type', options: [
                        { v: 'glas_schuif', l: 'Glass Sliding Walls (Glazen Schuifwanden)' },
                        { v: 'schuifpui', l: 'Sliding Doors (Schuifpui)' },
                    ]},
                    { type: 'text', id: 'voorkant_hoogte', label: 'Height' },
                    { type: 'radios', id: 'voorkant_glas_type', label: 'Glass Type', options: [
                        { v: 'clear', l: 'Clear' }, { v: 'tinted', l: 'Tinted' },
                    ]},
                    { type: 'radios', id: 'voorkant_schuifpui', label: 'Sliding Door Glass', options: [
                        { v: '442', l: 'Glass 4.4.2' }, { v: '4155', l: 'Double glass 4.15.5' }, { v: 'without', l: 'Without glass' },
                    ]},
                ]},
                { title: 'Zijkanten (Left/Right Sides)', icon: 'fa-arrows-left-right', fields: [
                    { type: 'checkboxes', id: 'zijkant_links', label: 'Left Side (Links)', options: [
                        { v: 'poly_opal', l: 'Polycarbonate Opal' }, { v: 'poly_clear', l: 'Polycarbonate Clear' },
                        { v: 'sandwich', l: 'Sandwich Panels' }, { v: 'glas', l: 'Glass' },
                    ]},
                    { type: 'checkboxes', id: 'zijkant_rechts', label: 'Right Side (Rechts)', options: [
                        { v: 'poly_opal', l: 'Polycarbonate Opal' }, { v: 'poly_clear', l: 'Polycarbonate Clear' },
                        { v: 'sandwich', l: 'Sandwich Panels' }, { v: 'glas', l: 'Glass' },
                    ]},
                ]},
                { title: 'Extras', icon: 'fa-pen', fields: [
                    { type: 'textarea', id: 'extras', label: 'Opmerkingen / Notities' },
                ]},
            ]
        },
        zipperde: {
            title: 'Zip-perde &mdash; Fiyat Teklifi Formu',
            lang: 'TR',
            groups: [
                { title: 'Product Bilgileri', icon: 'fa-info-circle', fields: [
                    { type: 'radios', id: 'perde_turu', label: 'Blind Type (Perde t&uuml;r&uuml;)', options: [
                        { v: 'tavan', l: 'Ceiling blind (Tavan)' }, { v: 'yan', l: 'Side blind (Yan)' },
                    ]},
                    { type: 'text', id: 'genislik', label: 'Width (Geni&sect;lik)' },
                    { type: 'text', id: 'yukseklik', label: 'Height/Depth (Y&uuml;kseklik/Derinlik)' },
                    { type: 'number', id: 'adet', label: 'Quantity (Adet)' },
                ]},
                { title: 'Renk & Kuma&sect;', icon: 'fa-palette', fields: [
                    { type: 'color_swatch', id: 'aluminyum_rengi', label: 'Aluminum Color (Al&uuml;minyum rengi)', options: [
                        { v: 'antrasit', l: 'Anthracite (Antrasit)', color: '#383e42' },
                        { v: 'krem', l: 'Cream (Krem)', color: '#fdf4e3' },
                        { v: 'siyah', l: 'Black (Siyah)', color: '#0a0a0a' },
                    ]},
                    { type: 'radios', id: 'kumas_turu', label: 'Fabric Type (Kuma&sect; t&uuml;r&uuml;)', options: [
                        { v: 'copaco', l: 'Copaco' }, { v: 'ferrari', l: 'Serge Ferrari' },
                    ]},
                    { type: 'text', id: 'kumas_rengi', label: 'Fabric Color (Kuma&sect; rengi)' },
                ]},
                { title: 'Motor', icon: 'fa-gear', fields: [
                    { type: 'text', id: 'motor_tipi', label: 'Motor Type (Motor tipi)' },
                    { type: 'radios', id: 'motor_yonu', label: 'Motor Direction (Motor y&ouml;n&uuml;)', options: [
                        { v: 'sag', l: 'Right (Sa&gimel;)' }, { v: 'sol', l: 'Left (Sol)' },
                    ]},
                ]},
            ]
        },
        pvc: {
            title: 'PVC Pencere & Kap&imath; &mdash; Fiyat Teklifi Formu',
            lang: 'TR',
            groups: [
                { title: '&Uuml;r&uuml;n Detaylar&imath;', icon: 'fa-info-circle', fields: [
                    { type: 'text', id: 'poz', label: 'Position ID (Poz)' },
                    { type: 'text', id: 'genislik_pvc', label: 'Width (Geni&sect;lik)' },
                    { type: 'text', id: 'yukseklik_pvc', label: 'Height (Y&uuml;kseklik)' },
                    { type: 'number', id: 'adet_pvc', label: 'Quantity (Adet)' },
                    { type: 'select', id: 'seri', label: 'Series (Seri)', options: [
                        { v: '70', l: '70 Series' }, { v: 'excellence', l: 'Excellence' },
                        { v: 'zenia', l: 'Sliding series Zenia' }, { v: 'classic', l: 'Classic sliding' },
                    ]},
                ]},
                { title: 'Bak&imath;&sect; & A&ccedil;&imath;lma', icon: 'fa-eye', fields: [
                    { type: 'radios', id: 'bakis', label: 'View (Bak&imath;&sect;)', options: [
                        { v: 'icten', l: 'From inside (&Icedil;&ccedil;ten)' },
                    ]},
                    { type: 'radios', id: 'acilma_sekli', label: 'Opening Type (A&ccedil;&imath;lma &Sect;ekli)', options: [
                        { v: 'ice', l: 'Inward opening (&Icedil;&ccedil;e a&ccedil;&imath;l&imath;m)' },
                        { v: 'disa', l: 'Outward opening (D&imath;&sect;a a&ccedil;&imath;l&imath;m)' },
                    ]},
                ]},
                { title: 'Renk', icon: 'fa-palette', fields: [
                    { type: 'select', id: 'renk_ic', label: 'Interior (&Icedil;&ccedil; Renk)', options: [
                        { v: 'beyaz', l: 'White' }, { v: 'antrasit', l: 'Anthracite RAL 7016' }, { v: 'altinmese', l: 'Golden Oak (Alt&imath;nme&sect;e)' },
                    ]},
                    { type: 'select', id: 'renk_dis', label: 'Exterior (D&imath;&sect; Renk)', options: [
                        { v: 'beyaz', l: 'White' }, { v: 'antrasit', l: 'Anthracite RAL 7016' }, { v: 'altinmese', l: 'Golden Oak (Alt&imath;nme&sect;e)' },
                    ]},
                ]},
                { title: 'Cam (Glass)', icon: 'fa-cube', fields: [
                    { type: 'radios', id: 'cam_katmani', label: 'Glass Layer (Cam katman&imath;)', options: [
                        { v: 'ikili', l: 'Double (&Icedil;kili)' }, { v: 'uclu', l: 'Triple (&Uuml;&ccedil;l&uuml;)' },
                    ]},
                    { type: 'radios', id: 'cam_turu', label: 'Glass Type (Cam t&uuml;r&uuml;)', options: [
                        { v: 'classic_argon', l: 'Classic Argon insulated' }, { v: 'tempered_argon', l: 'Tempered Argon insulated' },
                    ]},
                ]},
            ]
        },
        plisse: {
            title: 'Pliss&eacute;gordijn &mdash; Bestelformulier',
            lang: 'NL',
            groups: [
                { title: 'Afmetingen', icon: 'fa-ruler', fields: [
                    { type: 'text', id: 'lengte', label: 'Length (Lengte)' },
                    { type: 'text', id: 'breedte_pl', label: 'Width (Breedte)' },
                ]},
                { title: 'Specificaties', icon: 'fa-sliders', fields: [
                    { type: 'radios', id: 'richting', label: 'Opening Direction', options: [
                        { v: 'horizontal', l: 'Horizontal' }, { v: 'vertical', l: 'Vertical' },
                    ]},
                    { type: 'color_swatch', id: 'profiel_kleur_pl', label: 'Profile Color', options: [
                        { v: 'antracite', l: 'Anthracite', color: '#383e42' },
                        { v: 'cream', l: 'Cream', color: '#fdf4e3' },
                        { v: 'black', l: 'Black', color: '#0a0a0a' },
                    ]},
                    { type: 'radios', id: 'profiel_breedte', label: 'Profile Width', options: [
                        { v: 'normal', l: 'Normal' }, { v: 'smal', l: 'Slim (Smal)' },
                    ]},
                    { type: 'color', id: 'gordijn_kleur', label: 'Curtain Color' },
                    { type: 'radios', id: 'verduistering', label: 'Blackout (Verduistering)', options: [
                        { v: 'half', l: 'Half darkening' }, { v: 'full', l: 'Full blackout' },
                    ]},
                ]},
                { title: 'Extras', icon: 'fa-pen', fields: [
                    { type: 'textarea', id: 'extras_pl', label: 'Extra opmerkingen' },
                ]},
            ]
        },
        plisse_hor: {
            title: 'Pliss&eacute; Hor (Insect Screen) &mdash; Bestelformulier',
            lang: 'NL',
            groups: [
                { title: 'Afmetingen', icon: 'fa-ruler', fields: [
                    { type: 'text', id: 'lengte_hor', label: 'Length (Lengte)' },
                    { type: 'text', id: 'breedte_hor', label: 'Width (Breedte)' },
                ]},
                { title: 'Specificaties', icon: 'fa-sliders', fields: [
                    { type: 'radios', id: 'kwaliteit', label: 'Quality (Kwaliteit)', options: [
                        { v: 'standard', l: 'Standard' }, { v: 'kedi', l: 'Pet-proof (Kedi &mdash; voor katten)' },
                    ]},
                    { type: 'radios', id: 'type_hor', label: 'Type', options: [
                        { v: 'enkel', l: 'Single (Enkel)' }, { v: 'dubbel', l: 'Double (Dubbel)' },
                    ]},
                    { type: 'radios', id: 'richting_hor', label: 'Opening Direction', options: [
                        { v: 'horizontal', l: 'Horizontal' }, { v: 'vertical', l: 'Vertical' },
                    ]},
                    { type: 'color_swatch', id: 'profiel_kleur_hor', label: 'Profile Color', options: [
                        { v: 'antracite', l: 'Anthracite', color: '#383e42' },
                        { v: 'cream', l: 'Cream', color: '#fdf4e3' },
                        { v: 'black', l: 'Black', color: '#0a0a0a' },
                    ]},
                    { type: 'radios', id: 'drempel', label: 'Threshold Type (Drempeltype)', options: [
                        { v: 'met', l: 'With threshold (Met)' }, { v: 'zonder', l: 'Without (Zonder)' },
                    ]},
                    { type: 'radios', id: 'drempel_kleur', label: 'Threshold Color', options: [
                        { v: 'cream', l: 'Cream' }, { v: 'black', l: 'Black' },
                    ]},
                    { type: 'radios', id: 'profiel_breedte_hor', label: 'Profile Width', options: [
                        { v: 'normal', l: 'Normal' }, { v: 'smal', l: 'Slim (Smal)' },
                    ]},
                ]},
                { title: 'Extras', icon: 'fa-pen', fields: [
                    { type: 'textarea', id: 'extras_hor', label: 'Extra opmerkingen' },
                ]},
            ]
        },
        glas: {
            title: 'Glas Bestelformulier',
            lang: 'NL',
            groups: [
                { title: 'Ruit Afmetingen (Pane Dimensions)', icon: 'fa-table', fields: [
                    { type: 'dim_table', id: 'glas_table', label: 'Afmetingen',
                        cols: [
                            { id: 'gw', label: 'Width (Breedte)' },
                            { id: 'gh', label: 'Height (Hoogte)' },
                            { id: 'gq', label: 'Quantity (Aantal)' },
                        ],
                        defaultRows: 3 },
                ]},
                { title: 'Glasstructuur (Glass Structure)', icon: 'fa-layer-group', fields: [
                    { type: 'structure', id: 'structuur', label: 'Dikte (Structure: Glass + Spouw + Glass)' },
                ]},
                { title: 'Configuratie', icon: 'fa-gear', fields: [
                    { type: 'radios', id: 'aantal_ruiten', label: 'Number of Panes (Aantal ruiten)', options: [
                        { v: 'single', l: 'Single (Enkel)' }, { v: 'double', l: 'Double (Dubbel)' }, { v: 'triple', l: 'Triple (Drievoudig)' },
                    ]},
                    { type: 'radios', id: 'soort_glas', label: 'Glass Type (Soort glas)', options: [
                        { v: 'ongehard', l: 'Unhardened (Ongehard)' }, { v: 'gehard', l: 'Tempered (Gehard)' }, { v: 'gelaagd', l: 'Laminated (Gelaagd)' },
                    ]},
                    { type: 'radios', id: 'glaskleur', label: 'Glass Color (Glaskleur)', options: [
                        { v: 'helder', l: 'Clear (Helder)' }, { v: 'opaal', l: 'Opal' }, { v: 'getint', l: 'Tinted (Getint)' },
                    ]},
                ]},
                { title: 'Extras', icon: 'fa-pen', fields: [
                    { type: 'textarea', id: 'extras_glas', label: 'Extra opmerkingen' },
                ]},
            ]
        },
    };

    function getFormRenderer() {
        return { renderForm: function(q, def) {
            let html = `<div class="fm-cust-info">
                <div class="ci-avatar" style="background:${q.bg};">${q.initials}</div>
                <div class="ci-meta"><p>${q.customer}</p><span>${q.product}</span></div>
            </div>`;
            def.groups.forEach(g => {
                html += `<div class="fm-group"><div class="fm-group-header"><i class="${g.icon}"></i>${g.title}</div><div class="fm-group-body">`;
                g.fields.forEach(f => {
                    if (f.type === 'dim_table') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><div class="fm-table-wrap"><table class="fm-table"><thead><tr>${f.cols.map(c => `<th>${c.label}</th>`).join('')}</tr></thead><tbody id="dimTbody">`;
                        for (let i = 0; i < (f.defaultRows || 3); i++) {
                            html += `<tr>${f.cols.map(c => `<td><input type="text" id="${c.id}_${i}" /></td>`).join('')}</tr>`;
                        }
                        html += `</tbody></table></div><div class="fm-table-extras"><button onclick="addDimRow()">+ Add Row</button></div></div>`;
                    } else if (f.type === 'structure') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><div class="fm-structure">
                            <div class="strut-item"><input type="text" id="dikte1" placeholder="Glass mm" /></div>
                            <span class="strut-plus">+</span>
                            <div class="strut-item"><input type="text" id="spouw1" placeholder="Spouw mm" /></div>
                            <span class="strut-plus">+</span>
                            <div class="strut-item"><input type="text" id="dikte2" placeholder="Glass mm" /></div>
                        </div></div>`;
                    } else if (f.type === 'dimension') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div>
                            <div style="display:flex;gap:8px;"><input type="text" id="${f.sub1.id}" placeholder="${f.sub1.label}" style="flex:1;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;" />
                            <input type="text" id="${f.sub2.id}" placeholder="${f.sub2.label}" style="flex:1;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;" /></div></div>`;
                    } else if (f.type === 'radios') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><div class="fm-radio-group">${f.options.map(o => `<label><input type="radio" name="${f.id}" value="${o.v}" ${o.def?'checked':''} /><span>${o.l}</span></label>`).join('')}</div></div>`;
                    } else if (f.type === 'checkboxes') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><div class="fm-check-group">${f.options.map(o => `<label><input type="checkbox" value="${o.v}" /><span>${o.l}</span></label>`).join('')}</div></div>`;
                    } else if (f.type === 'color_swatch') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><div class="fm-color-swatch">${f.options.map(o => `<div class="cs-item" style="background:${o.color}" title="${o.l}" onclick="document.querySelectorAll('.cs-item').forEach(c=>c.classList.remove('active'));this.classList.add('active');"><span class="cs-check"><i class="fa-solid fa-check"></i></span></div>`).join('')}</div></div>`;
                    } else if (f.type === 'select') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><select id="${f.id}" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;background:#fff;">${f.options.map(o => `<option value="${o.v}">${o.l}</option>`).join('')}</select></div>`;
                    } else if (f.type === 'color') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><input type="color" id="${f.id}" value="#D4C5A9" style="width:60px;height:40px;border:none;cursor:pointer;padding:0;border-radius:8px;" /></div>`;
                    } else if (f.type === 'textarea') {
                        html += `<div class="fm-field" style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><textarea id="${f.id}" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;resize:vertical;min-height:60px;"></textarea></div>`;
                    } else {
                        const colCls = f.col === 'half' ? ' style="flex:1;min-width:0;"' : ' style="flex:1;min-width:0;"';
                        html += `<div class="fm-field"${colCls} style="margin-bottom:12px;"><div class="fm-label">${f.label}</div><input type="${f.type}" id="${f.id}" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-family:'Poppins',sans-serif;" /></div>`;
                    }
                });
                html += `</div></div>`;
            });
            html += `<div class="fm-pricing-summary">
                <div class="ps-row"><label>{{ __('frontend.vendor.quotes.subtotal') }}</label><input class="ps-input" id="psSubtotal" type="number" value="0" oninput="calcPricing()" /></div>
                <div class="ps-row"><label>{{ __('frontend.vendor.quotes.discount') }}</label><input class="ps-input" id="psDiscount" type="number" value="0" oninput="calcPricing()" /></div>
                <div class="ps-row"><label>{{ __('frontend.vendor.quotes.tax') }}</label><input class="ps-input" id="psTax" type="number" value="21" oninput="calcPricing()" /></div>
                <div class="ps-divider"></div>
                <div class="ps-row"><label>{{ __('frontend.vendor.quotes.grand_total') }}</label><span class="ps-value ps-total" id="psGrandTotal">&euro;0</span></div>
            </div>`;
            document.getElementById('formModalBody').innerHTML = html;
            document.getElementById('formModalTitle').innerHTML = '<i class="fa-solid fa-file-lines me-2"></i>' + def.title + ' &mdash; <span style="font-size:12px;font-weight:400;">' + def.lang + '</span>';
        }};
    }

    function openFormModal(id) {
        activeQuoteId = id;
        const q = quotes.find(x => x.id === id);
        const def = FORM_DEFS[q.productType];
        if (def) getFormRenderer().renderForm(q, def);
        else document.getElementById('formModalBody').innerHTML = '<p>{{ __('frontend.vendor.quotes.form_not_found') }}</p>';
        // put back what was saved as draft / sent before
        const saved = q.formData || {};
        Object.entries(saved).forEach(([key, value]) => {
            const el = document.getElementById(key);
            if (!el || key === 'dimensions') return;
            if (el.type === 'checkbox' || el.type === 'radio') el.checked = !!value; else el.value = value;
        });
        (saved.dimensions || []).forEach((cells, i) => {
            const tbody = document.getElementById('dimTbody');
            if (!tbody) return;
            if (!tbody.rows[i]) addDimRow();
            [...tbody.rows[i].querySelectorAll('input')].forEach((input, c) => input.value = cells[c] ?? '');
        });
        if (q.pricing) {
            ['Subtotal', 'Discount', 'Tax'].forEach(k => { const el = document.getElementById('ps' + k); if (el) el.value = q.pricing[k.toLowerCase()]; });
            calcPricing();
        }
        new bootstrap.Modal(document.getElementById('formModal')).show();
    }

    function openDetailModal(id) {
        const q = quotes.find(x => x.id === id);
        document.getElementById('detailModalBody').innerHTML = `<div class="fm-cust-info">
            <div class="ci-avatar" style="background:${q.bg};">${q.initials}</div>
            <div class="ci-meta"><p>${q.customer}</p><span>${q.product}</span></div>
        </div><p style="text-align:center;color:#64748b;padding:20px 0;">Quote details view (pricing, dimensions, etc.) would be rendered here.</p>`;
        document.getElementById('reviseBtn').style.display = q.status === 'priced' ? 'inline-block' : 'none';
        document.getElementById('reopenBtn').style.display = q.status === 'declined' ? 'inline-block' : 'none';
        new bootstrap.Modal(document.getElementById('detailModal')).show();
    }

    // everything filled in on the order form + the pricing block
    function collectQuoteForm() {
        const modal = document.getElementById('formModal');
        const form = {};
        modal.querySelectorAll('input[id], textarea[id], select[id]').forEach(el => {
            if (['psSubtotal', 'psDiscount', 'psTax'].includes(el.id)) return;
            form[el.id] = el.type === 'checkbox' || el.type === 'radio' ? el.checked : el.value;
        });
        const dims = [];
        modal.querySelectorAll('#dimTbody tr').forEach(tr => {
            const cells = [...tr.querySelectorAll('input')].map(i => i.value);
            if (cells.some(v => v !== '')) dims.push(cells);
        });
        if (dims.length) form.dimensions = dims;
        return {
            subtotal: parseFloat(document.getElementById('psSubtotal').value) || 0,
            discount: parseFloat(document.getElementById('psDiscount').value) || 0,
            tax: parseFloat(document.getElementById('psTax').value) || 0,
            notes: form.opmerkingen || form.notes || form.remarks || '',
            form_data: form,
        };
    }
    function postQuote(route, data) {
        return fetch(route.replace('__ID__', activeQuoteId), {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify(data)
        }).then(async r => ({ ok: r.ok, d: await r.json().catch(() => ({})) }));
    }
    function saveFormDraft() {
        postQuote('{{ route('vendor.quotes.draft', ['supplierQuote' => '__ID__']) }}', collectQuoteForm()).then(({ ok, d }) => {
            Swal.fire(ok ? { icon: 'success', title: '{{ __('frontend.vendor.quotes.draft_saved') }}', text: d.message, timer: 1500, showConfirmButton: false }
                         : { icon: 'error', title: '{{ __('frontend.common.error') }}', text: d.message || '' });
        }).catch(() => Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}' }));
    }
    function sendFormQuote() {
        const sub = parseFloat(document.getElementById('psSubtotal').value) || 0;
        if (sub <= 0) { Swal.fire({ icon: 'warning', title: '{{ __('frontend.vendor.quotes.missing_amount') }}', text: '{{ __('frontend.vendor.quotes.missing_amount_text') }}' }); return; }
        const disc = parseFloat(document.getElementById('psDiscount').value) || 0;
        const tax = parseFloat(document.getElementById('psTax').value) || 0;
        const afterDisc = sub - (sub * disc / 100);
        const total = afterDisc + (afterDisc * tax / 100);
        postQuote('{{ route('vendor.quotes.price', ['supplierQuote' => '__ID__']) }}', Object.assign(collectQuoteForm(), { amount: Math.round(total * 100) / 100 })).then(({ d }) => {
            if (d.success) { Swal.fire({ icon: 'success', title: '{{ __('frontend.vendor.quotes.quote_sent') }}', text: d.message, timer: 2000, showConfirmButton: false });
            document.getElementById('formModal').querySelector('.btn-close').click(); setTimeout(() => window.location.reload(), 1200); }
            else Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: d.message || '{{ __('frontend.vendor.quotes.failed_send') }}' });
        }).catch(() => Swal.fire({ icon: 'error', title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}' }));
    }
    function reviseQuote() { document.getElementById('detailModal').querySelector('.btn-close').click(); openFormModal(activeQuoteId); }
    function reopenQuote() {
        postQuote('{{ route('vendor.quotes.reopen', ['supplierQuote' => '__ID__']) }}', {}).then(({ ok, d }) => {
            Swal.fire({ icon: ok ? 'info' : 'error', title: ok ? '{{ __('frontend.vendor.quotes.reopened') }}' : '{{ __('frontend.common.error') }}', text: d.message || '', timer: 1500, showConfirmButton: false });
            document.getElementById('detailModal').querySelector('.btn-close').click();
            if (ok) setTimeout(() => window.location.reload(), 1200);
        });
    }
    function calcPricing() {
        const sub = parseFloat(document.getElementById('psSubtotal').value) || 0;
        const disc = parseFloat(document.getElementById('psDiscount').value) || 0;
        const tax = parseFloat(document.getElementById('psTax').value) || 0;
        const afterDisc = sub - (sub * disc / 100);
        const total = afterDisc + (afterDisc * tax / 100);
        document.getElementById('psGrandTotal').textContent = '€ ' + total.toFixed(2);
    }
    function addDimRow() {
        const tbody = document.getElementById('dimTbody');
        const row = document.createElement('tr');
        row.innerHTML = '<td><input type="text" /></td><td><input type="text" /></td><td><input type="text" /></td>';
        tbody.appendChild(row);
    }

    renderQuotes();
</script>
@endpush
