@extends('layouts.customer')

@section('title', __('frontend.customer.quotes.title'))

@push('styles')
    <style>
        .quotes-hero {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #15304a 100%);
            border-radius: 20px;
            padding: 32px 36px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .quotes-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -5%;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .04);
        }

        .quotes-hero .qh-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
        }

        .quotes-hero .qh-left {
            flex: 1;
            min-width: 200px;
        }

        .quotes-hero .qh-left h2 {
            color: #fff;
            font-weight: 700;
            font-size: 28px;
            margin: 0 0 4px;
        }

        .quotes-hero .qh-left p {
            color: rgba(255, 255, 255, .7);
            margin: 0 0 16px;
            font-size: 14px;
        }

        .quotes-hero .qh-stats {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .quotes-hero .qh-stats .qh-stat {
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(4px);
            padding: 7px 16px;
            border-radius: 50px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 7px;
            color: #fff;
            font-weight: 500;
        }

        .quotes-hero .qh-stats .qh-stat i {
            font-size: 12px;
            opacity: .8;
        }

        .quotes-hero .qh-stats .qh-stat strong {
            font-size: 15px;
        }

        .controls-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 24px;
        }

        .tab-group {
            display: flex;
            gap: 4px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 12px;
        }

        .dark .tab-group {
            background: #1e293b;
        }

        .tab-btn {
            padding: 10px 22px;
            border-radius: 10px;
            border: none;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: .25s;
            font-family: inherit;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-btn:hover {
            color: var(--primary-blue);
        }

        .tab-btn.active {
            background: #fff;
            color: var(--primary-blue);
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .dark .tab-btn.active {
            background: #1e293b;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .3);
        }

        .tab-btn .count {
            background: var(--primary-blue);
            color: #fff;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 10px;
            min-width: 22px;
            text-align: center;
        }

        .tab-btn.active .count {
            background: var(--cta-orange);
        }

        .quote-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px 26px;
            transition: .3s;
            cursor: pointer;
        }

        .dark .quote-card {
            background: #1e293b;
            border-color: #334155;
        }

        .quote-card:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 6px 24px rgba(0, 0, 0, .04);
        }

        .dark .quote-card:hover {
            box-shadow: 0 6px 24px rgba(0, 0, 0, .2);
        }

        .quote-card.expired {
            opacity: 0.7;
            background: #f8fafc;
        }

        .dark .quote-card.expired {
            background: #0f172a;
        }

        .quote-card .qc-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }

        .quote-card .qc-top .qc-ref {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 15px;
        }

        .quote-card .qc-top .qc-date {
            font-size: 12px;
            color: #94a3b8;
        }

        .dark .quote-card .qc-top .qc-date {
            color: #64748b;
        }

        .quote-card .qc-badge {
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }

        .qc-badge.pending {
            background: #fef3c7;
            color: #b45309;
        }

        .dark .qc-badge.pending {
            background: #92400e;
            color: #fde68a;
        }

        .qc-badge.sent {
            background: #dbeafe;
            color: #1e40af;
        }

        .dark .qc-badge.sent {
            background: #1e3a5f;
            color: #93c5fd;
        }

        .qc-badge.active {
            background: #cce5ff;
            color: #004085;
        }

        .dark .qc-badge.active {
            background: #003d66;
            color: #9ec5fe;
        }

        .qc-badge.viewed {
            background: #e0e7ff;
            color: #3730a3;
        }

        .dark .qc-badge.viewed {
            background: #312e81;
            color: #c7d2fe;
        }

        .qc-badge.under-review {
            background: #e0e7ff;
            color: #3730a3;
        }

        .dark .qc-badge.under-review {
            background: #312e81;
            color: #c7d2fe;
        }

        .qc-badge.in-execution {
            background: #fce7f3;
            color: #be185d;
        }

        .dark .qc-badge.in-execution {
            background: #9d174d;
            color: #fbcfe8;
        }

        .qc-badge.accepted {
            background: #d4edda;
            color: #155724;
        }

        .dark .qc-badge.accepted {
            background: #14532d;
            color: #86efac;
        }

        .qc-badge.completed {
            background: #d4edda;
            color: #155724;
        }

        .dark .qc-badge.completed {
            background: #14532d;
            color: #86efac;
        }

        .qc-badge.rejected {
            background: #fecaca;
            color: #991b1b;
        }

        .dark .qc-badge.rejected {
            background: #7f1d1d;
            color: #fca5a5;
        }

        .qc-badge.expired {
            background: #f1f5f9;
            color: #64748b;
        }

        .dark .qc-badge.expired {
            background: #1e293b;
            color: #94a3b8;
        }

        .quote-card .qc-items {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 12px;
        }

        .quote-card .qc-items .qi-tag {
            padding: 3px 12px;
            border-radius: 50px;
            background: #f1f5f9;
            font-size: 11px;
            color: var(--primary-blue);
            font-weight: 500;
        }

        .dark .quote-card .qc-items .qi-tag {
            background: #1e293b;
            color: #93c5fd;
        }

        .quote-card .qc-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .dark .quote-card .qc-bottom {
            border-top-color: #334155;
        }

        .quote-card .qc-bottom .qc-total {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .dark .quote-card .qc-bottom .qc-total {
            color: #93c5fd;
        }

        .quote-card .qc-bottom .qc-total small {
            font-size: 12px;
            font-weight: 400;
            color: #94a3b8;
        }

        .dark .quote-card .qc-bottom .qc-total small {
            color: #64748b;
        }

        .quote-card .qc-bottom .qc-total.hidden-price {
            color: #94a3b8;
        }

        .dark .quote-card .qc-bottom .qc-total.hidden-price {
            color: #64748b;
        }

        .quote-card .qc-bottom .qc-actions {
            display: flex;
            gap: 6px;
        }

        .quote-card .qc-bottom .qc-actions button,
        .quote-card .qc-bottom .qc-actions a {
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            transition: .2s;
            font-family: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .btn-view {
            background: #eef2f7;
            color: var(--primary-blue);
        }

        .dark .btn-view {
            background: #1e293b;
            color: #93c5fd;
        }

        .btn-view:hover {
            background: #e2e8f0;
        }

        .dark .btn-view:hover {
            background: #334155;
        }

        .btn-accept {
            background: #d4edda;
            color: #155724;
        }

        .btn-accept:hover {
            background: #c3e6cb;
        }

        .dark .btn-accept {
            background: #14532d;
            color: #86efac;
        }

        .dark .btn-accept:hover {
            background: #166534;
        }

        .btn-similar {
            background: #fef5ed;
            color: var(--cta-orange);
        }

        .btn-similar:hover {
            background: #fde8d0;
        }

        .dark .btn-similar {
            background: #7c2d12;
            color: #fdba74;
        }

        .dark .btn-similar:hover {
            background: #9a3412;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
        }

        .dark .empty-state {
            background: #1e293b;
            border-color: #334155;
        }

        .empty-state i {
            font-size: 44px;
            color: #e2e8f0;
            margin-bottom: 12px;
            display: block;
        }

        .dark .empty-state i {
            color: #334155;
        }

        .empty-state h6 {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .empty-state p {
            font-size: 13px;
            color: #94a3b8;
            margin: 0;
        }

        .dark .empty-state p {
            color: #64748b;
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            border-bottom: 1px solid #f1f5f9;
            padding: 20px 28px;
        }

        .dark .modal-header {
            border-color: #334155;
        }

        .modal-header .modal-title {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 17px;
        }

        .modal-body {
            padding: 28px;
        }

        .dark .modal-body {
            background: #0f172a;
        }

        .modal-footer {
            border-top: 1px solid #f1f5f9;
            padding: 16px 28px;
            gap: 8px;
        }

        .dark .modal-footer {
            border-color: #334155;
        }

        .modal-footer .btn-modal {
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            border: none;
            transition: .25s;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 16px;
        }

        .dark .terms-checkbox {
            background: #1e293b;
            border-color: #334155;
        }

        .terms-checkbox input {
            margin-top: 2px;
            width: 18px;
            height: 18px;
            accent-color: var(--cta-orange);
            flex-shrink: 0;
        }

        .terms-checkbox label {
            font-size: 13px;
            color: #475569;
            line-height: 1.5;
            cursor: pointer;
        }

        .dark .terms-checkbox label {
            color: #cbd5e1;
        }

        .terms-checkbox a {
            color: var(--primary-blue);
            text-decoration: underline;
        }

        .btn-confirm {
            background: var(--cta-orange);
            color: #fff;
        }

        .btn-confirm:hover {
            background: #e66b00;
        }

        .btn-confirm:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cancel {
            background: #eef2f7;
            color: var(--primary-blue);
        }

        .dark .btn-cancel {
            background: #1e293b;
            color: #93c5fd;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        .dark .btn-cancel:hover {
            background: #334155;
        }

        .price-hidden {
            color: #94a3b8;
            font-style: italic;
        }

        .dark .price-hidden {
            color: #64748b;
        }

        .q-hero-img {
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 18px;
            background: #f1f5f9;
            aspect-ratio: 16/9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dark .q-hero-img {
            background: #1e293b;
        }

        .q-hero-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .q-hero-img .q-hero-fallback {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
        }

        .q-hero-img .q-hero-fallback i {
            font-size: 42px;
            opacity: .5;
        }

        .q-product-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 18px;
        }

        .q-product {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
        }

        .dark .q-product {
            border-color: #334155;
            background: #1e293b;
        }

        .q-product .qp-thumb {
            width: 64px;
            height: 64px;
            min-width: 64px;
            border-radius: 10px;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dark .q-product .qp-thumb {
            background: #0f172a;
        }

        .q-product .qp-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .q-product .qp-thumb i {
            font-size: 24px;
            color: #cbd5e1;
        }

        .q-product .qp-body {
            flex: 1;
            min-width: 0;
        }

        .q-product .qp-name {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 14px;
        }

        .q-product .qp-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 4px 0 6px;
        }

        .q-product .qp-meta .pm-chip {
            font-size: 11px;
            padding: 2px 10px;
            border-radius: 50px;
            background: #f1f5f9;
            color: #64748b;
            font-weight: 600;
        }

        .dark .q-product .qp-meta .pm-chip {
            background: #0f172a;
            color: #94a3b8;
        }

        .q-product .qp-desc {
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }

        .dark .q-product .qp-desc {
            color: #94a3b8;
        }

        .q-product .qp-details {
            margin-top: 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .q-product .qp-sel {
            border-left: 3px solid var(--cta-orange);
            padding-left: 10px;
        }

        .q-product .qp-sel-name {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .dark .q-product .qp-sel-name {
            color: #cbd5e1;
        }

        .q-product .qp-spec-list {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            margin-top: 3px;
        }

        .q-product .qp-spec {
            font-size: 11px;
            color: #64748b;
        }

        .dark .q-product .qp-spec {
            color: #94a3b8;
        }

        .q-product .qp-spec b {
            color: var(--primary-blue);
        }

        .dark .q-product .qp-spec b {
            color: #cbd5e1;
        }

        .q-product .qp-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .q-product .qp-qty {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        .dark .q-product .qp-qty {
            color: #cbd5e1;
        }

        .q-product .qp-unit {
            font-size: 12px;
            color: #94a3b8;
        }

        .q-product .qp-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .price-row-sep {
            border-top: 1px dashed #e2e8f0;
            margin: 2px 0 8px;
        }

        .dark .price-row-sep {
            border-color: #334155;
        }

        .cfg-section {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }

        .dark .cfg-section {
            border-color: #334155;
            background: #1e293b;
        }

        .cfg-section-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 12px;
        }

        .cfg-section-head i {
            color: var(--cta-orange);
        }

        .cfg-dims {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .cfg-dim {
            flex: 1;
            min-width: 90px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            text-align: center;
        }

        .dark .cfg-dim {
            background: #0f172a;
            border-color: #334155;
        }

        .cfg-dim .cd-label {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 2px;
        }

        .cfg-dim .cd-val {
            font-size: 15px;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .cfg-sel {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #f1f5f9;
        }

        .dark .cfg-sel {
            border-color: #334155;
        }

        .cfg-sel:last-child {
            border-bottom: none;
        }

        .cfg-sel .cfg-thumb {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 8px;
            object-fit: cover;
            background: #f1f5f9;
        }

        .dark .cfg-sel .cfg-thumb {
            background: #0f172a;
        }

        .cfg-sel .cfg-color {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .cfg-sel .cs-name {
            font-size: 12px;
            color: #94a3b8;
        }

        .cfg-sel .cs-group {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .dark .cfg-sel .cs-group {
            color: #cbd5e1;
        }

        .cfg-sel .cs-sub {
            font-size: 12px;
            color: var(--cta-orange);
            font-weight: 600;
            margin-top: 2px;
        }

        .cfg-sel .cs-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            margin-top: 4px;
        }

        .cfg-sel .cs-spec {
            font-size: 11px;
            color: #64748b;
        }

        .dark .cfg-sel .cs-spec {
            color: #94a3b8;
        }

        .cfg-sel .cs-spec b {
            color: #334155;
            font-weight: 600;
        }

        .dark .cfg-sel .cs-spec b {
            color: #e2e8f0;
        }

        .cfg-price-rows {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cfg-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #64748b;
        }

        .dark .cfg-price-row {
            color: #94a3b8;
        }

        .cfg-price-row span:last-child {
            font-weight: 600;
            color: #334155;
        }

        .dark .cfg-price-row span:last-child {
            color: #e2e8f0;
        }

        .cfg-price-row.cfg-total {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .cfg-price-row.cfg-total span:last-child {
            color: var(--primary-blue);
            font-size: 18px;
        }
    </style>
@endpush

@section('content')
    <div class="quotes-hero">
        <div class="qh-content">
            <div class="qh-left">
                <h2>{{ __('frontend.customer.quotes.title') }}</h2>
                <p>{{ __('frontend.customer.quotes.subtitle') }}</p>
                <div class="qh-stats">
                    <span class="qh-stat">
                        <strong id="statActive">{{ count($quotesJson['active'] ?? []) }}</strong>
                        {{ __('frontend.customer.quotes.tab_active') }}
                    </span>
                    <span class="qh-stat">
                        <strong id="statExpired">{{ count($quotesJson['expired'] ?? []) }}</strong>
                        {{ __('frontend.customer.quotes.tab_expired') }}
                    </span>
                </div>
            </div>
            <div class="qh-right d-flex align-items-center">
                <a href="{{ route('quote') }}" class="btn"
                    style="background: var(--cta-orange); color: #fff; border-radius: 14px; padding: 14px 28px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(230,90,0,0.3); transition: 0.3s;">
                    <i class="fa-solid fa-calculator"></i> {{ __('frontend.customer.quotes.request_new') }}
                </a>
            </div>
        </div>
    </div>

    <div class="controls-bar">
        <div class="tab-group" role="tablist">
            <button class="tab-btn active" data-tab="active" role="tab" aria-selected="true"
                onclick="switchTab(this,'active')">
                {{ __('frontend.customer.quotes.tab_active') }}
                <span class="count">{{ count($quotesJson['active'] ?? []) }}</span>
            </button>
            <button class="tab-btn" data-tab="expired" role="tab" aria-selected="false"
                onclick="switchTab(this,'expired')">
                {{ __('frontend.customer.quotes.tab_expired') }}
                <span class="count">{{ count($quotesJson['expired'] ?? []) }}</span>
            </button>
        </div>
        <a href="{{ route('quote') }}" class="btn"
            style="background: var(--cta-orange); color: #fff; border-radius: 50px; padding: 9px 22px; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-plus"></i> {{ __('frontend.customer.quotes.request_new') }}
        </a>
    </div>

    <div id="quotesContainerActive" class="d-flex flex-column gap-3" role="tabpanel"
        aria-label="{{ __('frontend.customer.quotes.tab_active') }}"></div>
    <div id="quotesContainerExpired" class="d-flex flex-column gap-3" role="tabpanel"
        aria-label="{{ __('frontend.customer.quotes.tab_expired') }}" style="display:none;"></div>

    <footer class="c-footer">
        <span>&copy; {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
        <span>{!! __('frontend.customer.made_with_love', [
            'heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>',
        ]) !!}</span>
    </footer>

    {{-- Accept Quote Confirmation Modal --}}
    <div class="modal fade" id="acceptQuoteModal" tabindex="-1" aria-labelledby="acceptQuoteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="acceptQuoteModalLabel">
                        <i class="fa-solid fa-thumbs-up me-2"></i>{{ __('frontend.customer.quotes.accept_quote_title') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="{{ __('frontend.common.close') }}"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">{{ __('frontend.customer.quotes.accept_quote_text_confirm') }}</p>
                    <div class="terms-checkbox">
                        <input type="checkbox" id="acceptTerms" required>
                        <label for="acceptTerms">
                            {{ __('frontend.customer.quotes.terms_agree') }} <a href="{{ route('terms') }}"
                                target="_blank">{{ __('frontend.customer.quotes.terms_link') }}</a>
                        </label>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('frontend.customer.quotes.accept_note') }}
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-cancel"
                        data-bs-dismiss="modal">{{ __('frontend.common.cancel') }}</button>
                    <button type="button" class="btn-modal btn-confirm" id="btnConfirmAccept" disabled
                        onclick="confirmAcceptQuote()">
                        <i class="fa-solid fa-thumbs-up me-1"></i> {{ __('frontend.customer.quotes.yes_accept') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ إضافة: نافذة تفاصيل العرض المفقودة --}}
    <div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" id="quoteModalContent">
                <!-- سيتم حقن المحتوى هنا ديناميكياً بواسطة JavaScript -->
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // ✅ إضافة: حماية المتغير من أن يكون null لتجنب أخطاء الجافاسكربت
            const quotesData = @json($quotesJson ?? []);

            let currentTab = 'active';
            let pendingAcceptId = null;

            function switchTab(el, tab) {
                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('active');
                    b.setAttribute('aria-selected', 'false');
                });
                el.classList.add('active');
                el.setAttribute('aria-selected', 'true');
                currentTab = tab;
                document.getElementById('quotesContainerActive').style.display = tab === 'active' ? 'flex' : 'none';
                document.getElementById('quotesContainerExpired').style.display = tab === 'expired' ? 'flex' : 'none';
                renderQuotes(tab);
            }

            function renderQuotes(tab) {
                const data = quotesData[tab] || [];
                const container = document.getElementById('quotesContainer' + tab.charAt(0).toUpperCase() + tab.slice(1));
                if (!data.length) {
                    container.innerHTML =
                        `<div class="empty-state"><i class="fa-solid fa-file-lines"></i><h6>{{ __('frontend.customer.quotes.no_quotes') }}</h6><p>{{ __('frontend.customer.quotes.no_quotes_desc') }}</p></div>`;
                    return;
                }
                container.innerHTML = data.map(q => {
                    const tags = q.items.map(i => `<span class="qi-tag">${i.qty}x ${i.name}</span>`).join('');
                    let actions = '';

                    if (tab === 'active') {
                        actions =
                            `<button class="btn-view" onclick="event.stopPropagation();openQuoteDetail('active', ${q.id})"><i class="fa-solid fa-eye me-1"></i> {{ __('frontend.customer.quotes.view') }}</button>`;
                        if (q.showAcceptButton) {
                            actions =
                                `<button class="btn-accept" onclick="event.stopPropagation();openAcceptModal(${q.id})"><i class="fa-solid fa-thumbs-up me-1"></i> {{ __('frontend.customer.quotes.accept') }}</button>` +
                                actions;
                        }
                    } else {
                        actions =
                            `<a class="btn-similar" href="{{ route('quote') }}" onclick="event.stopPropagation();"><i class="fa-solid fa-rotate me-1"></i> {{ __('frontend.customer.quotes.request_similar') }}</a>`;
                    }

                    const cardClass = tab === 'expired' ? 'quote-card expired' : 'quote-card';
                    const badgeClass = 'qc-badge ' + q.badgeClass;
                    const totalDisplay = q.showPrice ? q.totalFormatted :
                        '<span class="price-hidden">{{ __('frontend.customer.quotes.price_hidden') }}</span>';

                    return `<div class="${cardClass}" onclick="${tab === 'active' ? `openQuoteDetail('active', ${q.id})` : ''}">
                        <div class="qc-top">
                            <div>
                                <div class="qc-ref">${q.ref}</div>
                                <div class="qc-date">{{ __('frontend.customer.quotes.issued') }}: ${q.date} &middot; {{ __('frontend.customer.quotes.valid_until') }}: ${q.validUntil}</div>
                            </div>
                            <span class="${badgeClass}">${q.badge}</span>
                        </div>
                        <div class="qc-items">${tags}</div>
                        <div class="qc-bottom">
                            <div>
                                <div class="qc-total ${!q.showPrice ? 'hidden-price' : ''}">${totalDisplay}</div>
                            </div>
                            <div class="qc-actions">${actions}</div>
                        </div>
                    </div>`;
                }).join('');
            }

            function openAcceptModal(quoteId) {
                pendingAcceptId = quoteId;
                document.getElementById('acceptTerms').checked = false;
                document.getElementById('btnConfirmAccept').disabled = true;
                new bootstrap.Modal(document.getElementById('acceptQuoteModal')).show();
            }

            document.getElementById('acceptTerms').addEventListener('change', function() {
                document.getElementById('btnConfirmAccept').disabled = !this.checked;
            });

            async function confirmAcceptQuote() {
                if (!pendingAcceptId) return;
                const btn = document.getElementById('btnConfirmAccept');
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> {{ __('frontend.common.loading') }}';
                try {
                    const r = await fetch(`/customer/quotes/${pendingAcceptId}/accept`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            terms_accepted: document.getElementById('acceptTerms').checked
                        }),
                    });
                    const j = await r.json();
                    if (j.success) {
                        bootstrap.Modal.getInstance(document.getElementById('acceptQuoteModal')).hide();
                        Swal.fire({
                            title: '{{ __('frontend.customer.quotes.quote_accepted') }}',
                            html: `<p style="margin:0 0 8px;">{{ __('frontend.customer.quotes.quote_accepted_text') }}</p><p style="margin:0;color:#94a3b8;font-size:13px;">{{ __('frontend.customer.quotes.order_created') }}: <strong>${j.order_number}</strong></p>`,
                            icon: 'success',
                            confirmButtonColor: 'var(--primary-blue)',
                        });
                        pendingAcceptId = null;
                        setTimeout(() => location.reload(), 800);
                    } else {
                        Swal.fire({
                            title: '{{ __('frontend.common.error') }}',
                            text: j.message,
                            icon: 'error'
                        });
                        btn.disabled = false;
                        btn.innerHTML =
                            '<i class="fa-solid fa-thumbs-up me-1"></i> {{ __('frontend.customer.quotes.yes_accept') }}';
                    }
                } catch (e) {
                    Swal.fire({
                        title: '{{ __('frontend.common.error') }}',
                        text: '{{ __('frontend.common.network_error') }}',
                        icon: 'error'
                    });
                    btn.disabled = false;
                    btn.innerHTML =
                        '<i class="fa-solid fa-thumbs-up me-1"></i> {{ __('frontend.customer.quotes.yes_accept') }}';
                }
            }

            function openQuoteDetail(tab, id) {
                const q = (quotesData[tab] || []).find(x => x.id === id);
                if (!q) return;

                let configHtml = '';
                if (q.config) {
                    const dims = [];
                    if (q.config.width) dims.push(
                        `<div class="cfg-dim"><div class="cd-label">{{ __('frontend.quote_builder.width') }}</div><div class="cd-val">${q.config.width}m</div></div>`
                    );
                    if (q.config.depth) dims.push(
                        `<div class="cfg-dim"><div class="cd-label">{{ __('frontend.quote_builder.depth') }}</div><div class="cd-val">${q.config.depth}m</div></div>`
                    );
                    if (q.config.area) dims.push(
                        `<div class="cfg-dim"><div class="cd-label">{{ __('frontend.quote_builder.area') }}</div><div class="cd-val">${q.config.area} m²</div></div>`
                    );
                    const dimsHtml = dims.length ? `<div class="cfg-dims">${dims.join('')}</div>` : '';

                    const selsHtml = (q.config.selections || []).map(s => {
                        const thumb = s.image ?
                            `<img class="cfg-thumb" src="${s.image}" alt="${s.option_name}">` :
                            (s.color_code ? `<div class="cfg-color" style="background-color:${s.color_code};"></div>` :
                                '');
                        let selHtml = `<div class="cs-name">${s.group_name}</div><div class="cs-group">${s.option_name}</div>`;
                        if (s.sub_option_name) {
                            selHtml += `<div class="cs-sub">» ${s.sub_option_name}${s.sub_option_price_adjustment > 0 ? ' (+€' + s.sub_option_price_adjustment.toFixed(2) + ')' : ''}</div>`;
                        }
                        const specs = [...(s.technical_specs || []), ...(s.sub_technical_specs || [])];
                        if (specs.length) {
                            selHtml += `<div class="cs-specs">${specs.map(sp => `<span class="cs-spec"><b>${sp.label}</b>: ${sp.value}</span>`).join('')}</div>`;
                        }
                        return `<div class="cfg-sel">${thumb}<div>${selHtml}</div></div>`;
                    }).join('');

                    if (dimsHtml || selsHtml) {
                        configHtml = `<div class="cfg-section">
                            <div class="cfg-section-head"><i class="fa-solid fa-sliders"></i> {{ __('frontend.quote_builder.overview_title') }}</div>
                            ${dimsHtml}
                            ${selsHtml}
                        </div>`;
                    }
                }

                const summaryRows = [];
                if (q.showPrice) {
                    const subTotal = q.config && q.config.subtotal > 0 ? q.config.subtotal : (q.subtotal || 0);
                    const vatAmount = q.config && q.config.vat > 0 ? q.config.vat : Math.max(0, q.total - subTotal);
                    const totalAmount = q.config && q.config.total > 0 ? q.config.total : q.total;
                    if (subTotal > 0) summaryRows.push(
                        `<div class="cfg-price-row"><span>{{ __('frontend.quote_builder.subtotal') }}</span><span>€${subTotal.toFixed(2)}</span></div>`
                    );
                    if (q.discount > 0) summaryRows.push(
                        `<div class="cfg-price-row"><span>{{ __('frontend.customer.quotes.discount') }}</span><span style="color:var(--cta-orange);">-€${q.discount.toFixed(2)}</span></div>`
                    );
                    if (vatAmount > 0) summaryRows.push(
                        `<div class="cfg-price-row"><span>{{ __('frontend.quote_builder.vat') }}</span><span>€${vatAmount.toFixed(2)}</span></div>`
                    );
                    if (totalAmount > 0) summaryRows.push(
                        `<div class="price-row-sep"></div><div class="cfg-price-row cfg-total"><span>{{ __('frontend.quote_builder.total') }}</span><span>€${totalAmount.toFixed(2)}</span></div>`
                    );
                }
                const summaryHtml = summaryRows.length ?
                    `<div class="cfg-section"><div class="cfg-section-head"><i class="fa-solid fa-file-invoice-dollar"></i> {{ __('frontend.customer.quotes.total') }}</div><div class="cfg-price-rows">${summaryRows.join('')}</div></div>` :
                    '';

                const productCards = q.items.map(i => {
                    const thumb = i.image ?
                        `<div class="qp-thumb"><img src="${i.image}" alt="${i.name}"></div>` :
                        `<div class="qp-thumb"><i class="fa-solid fa-box"></i></div>`;
                    const sku = i.sku ?
                        `<span class="pm-chip"><i class="fa-solid fa-barcode me-1"></i>${i.sku}</span>` : '';
                    const qty =
                        `<span class="pm-chip"><i class="fa-solid fa-layer-group me-1"></i>{{ __('frontend.customer.quotes.qty') }}: ${i.qty} {{ __('frontend.customer.quotes.pieces') }}</span>`;
                    const unit = q.showPrice ?
                        `<span class="pm-chip"><i class="fa-solid fa-tag me-1"></i>{{ __('frontend.customer.quotes.unit_price') }}: ${i.unit_price_formatted}</span>` :
                        '';
                    const details = (i.selections || []).map(s => {
                        const head = `${s.group_name || ''}${s.option_name ? ': ' + s.option_name : ''}${s.sub_option_name ? ' \u00bb ' + s.sub_option_name : ''}`;
                        const specs = (s.specs || []).map(sp => `<span class="qp-spec"><b>${sp.label || ''}</b>: ${sp.value || ''}</span>`).join('');
                        if (!head && !specs) return '';
                        return `<div class="qp-sel"><div class="qp-sel-name">${head}</div>${specs ? `<div class="qp-spec-list">${specs}</div>` : ''}</div>`;
                    }).join('');
                    const detailsHtml = details ? `<div class="qp-details">${details}</div>` : '';
                    return `<div class="q-product">
                        ${thumb}
                        <div class="qp-body">
                            <div class="qp-name">${i.name}</div>
                            <div class="qp-meta">${sku}${qty}${unit}</div>
                            ${i.description ? `<div class="qp-desc">${i.description}</div>` : ''}
                            ${detailsHtml}
                            <div class="qp-footer">
                                <span class="qp-unit">${i.sku ? `#${i.sku}` : '&nbsp;'}</span>
                                <span class="qp-price">${q.showPrice ? i.price : '<span class="price-hidden">{{ __('frontend.customer.quotes.price_hidden') }}</span>'}</span>
                            </div>
                        </div>
                    </div>`;
                }).join('');

                const heroImg = q.image ?
                    `<div class="q-hero-img"><img src="${q.image}" alt="${q.ref}"></div>` :
                    `<div class="q-hero-img"><div class="q-hero-fallback"><i class="fa-solid fa-shapes"></i>{{ __('frontend.customer.quotes.no_preview') }}</div></div>`;

                let footerBtns =
                    `<button class="btn-modal" style="background:#e2e8f0;color:var(--primary-blue);" data-bs-dismiss="modal">{{ __('frontend.customer.quotes.close') }}</button>`;

                if (tab === 'active') {
                    if (q.showAcceptButton) {
                        footerBtns +=
                            `<button class="btn-modal btn-confirm" onclick="openAcceptModal(${q.id});bootstrap.Modal.getInstance(document.getElementById('quoteModal')).hide();"><i class="fa-solid fa-thumbs-up me-1"></i> {{ __('frontend.customer.quotes.accept_quote_button') }}</button>`;
                    } else if (q.status === 'completed') {
                        footerBtns +=
                            `<a class="btn-modal" style="background:#eef2f7;color:var(--primary-blue);text-decoration:none;display:inline-flex;align-items:center;" href="{{ route('customer.projects') }}"><i class="fa-solid fa-hard-hat me-1"></i> {{ __('frontend.customer.quotes.view_project') }}</a>`;
                    }
                    // else {
                    //     footerBtns +=
                    //         `<button class="btn-view" onclick="event.stopPropagation();"><i class="fa-solid fa-eye me-1"></i> {{ __('frontend.customer.quotes.view') }}</button>`;
                    // }
                } else {
                    footerBtns +=
                        `<a class="btn-similar" style="text-decoration:none;display:inline-flex;align-items:center;" href="{{ route('quote') }}"><i class="fa-solid fa-rotate me-1"></i> {{ __('frontend.customer.quotes.request_similar') }}</a>`;
                }

                document.getElementById('quoteModalContent').innerHTML = `
                    <div class="modal-header"><h5 class="modal-title">${q.ref}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:20px;">
                            <span style="font-size:13px;color:#94a3b8;">{{ __('frontend.customer.quotes.issued') }}: ${q.date} &middot; {{ __('frontend.customer.quotes.valid_until') }}: ${q.validUntil}</span>
                            <span class="qc-badge ${q.badgeClass}" style="padding:5px 18px;">${q.badge}</span>
                        </div>
                        <div class="q-product-list">${productCards}</div>
                        ${summaryHtml}
                        ${configHtml}
                    </div>
                    <div class="modal-footer">${footerBtns}</div>`;
                new bootstrap.Modal(document.getElementById('quoteModal')).show();
            }

            // عرض التبويبات عند التحميل
            renderQuotes('active');
            renderQuotes('expired');
        </script>
    @endpush
@endsection
