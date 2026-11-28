<!DOCTYPE html>
<html lang="{{ $order->language ?? 'en' }}" dir="{{ ($order->language ?? 'en') === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $order->order_number }} - AZ Aluminium</title>
    @php
        $workflow = \App\Filament\Resources\OrderResource::getStatusWorkflow();
        $statusLabel = $workflow[$order->status]['label'] ?? ucwords(str_replace('_', ' ', $order->status));
        $statusColor = $workflow[$order->status]['color'] ?? 'gray';
        $badgeColors = [
            'gray' => ['#f1f5f9', '#475569'],
            'info' => ['#dbeafe', '#2563eb'],
            'warning' => ['#fef3c7', '#b45309'],
            'success' => ['#dcfce7', '#15803d'],
            'danger' => ['#fee2e2', '#b91c1c'],
        ];
        [$badgeBg, $badgeText] = $badgeColors[$statusColor] ?? ['#f1f5f9', '#475569'];

        $items = $order->items;
        $taxTotal = (float) $items->sum('tax_amount');
        $taxRates = $items->filter(fn($i) => (float) $i->tax_rate > 0)->pluck('tax_rate')->unique()->values();
        $subtotal = (float) $order->subtotal;
        $discount = (float) ($order->discount ?? 0);
        $total = (float) $order->total;
        $currency = $order->customer?->currency ?? 'EUR';
        $currencySymbol = match (strtoupper($currency)) {
            'EUR' => '€',
            'USD' => '$',
            'GBP' => '£',
            default => '€',
        };

        $billing = $order->billing_address;
        if (empty($billing) || empty($billing['street'] ?? null)) {
            $c = $order->customer;
            $billing = $c
                ? [
                    'street' => $c->address ?? '',
                    'city' => $c->city ?? '',
                    'postal_code' => $c->postal_code ?? '',
                    'country' => $c->country ?? '',
                ]
                : [];
        }
    @endphp
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            color: #1e293b;
            line-height: 1.5;
            background: #f8fafc;
        }

        .print-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
            background: #fff;
            min-height: 100vh;
        }

        .no-print {
            text-align: right;
            margin-bottom: 1rem;
        }

        .print-btn {
            background: #1b405e;
            color: #fff;
            border: none;
            padding: 0.65rem 1.4rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .15);
        }

        .print-btn:hover {
            background: #153247;
        }

        .doc-header {
            border-bottom: 3px solid #1b405e;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .doc-header .top-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }

        .company-block .company-name {
            font-size: 26px;
            font-weight: 800;
            color: #1b405e;
            letter-spacing: -0.02em;
        }

        .company-block .company-tag {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .order-block {
            text-align: right;
        }

        .order-block .doc-title {
            font-size: 14px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .order-block .order-number {
            font-size: 22px;
            font-weight: 800;
            color: #1b405e;
            margin-top: 2px;
        }

        .status-badge {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.3rem 0.9rem;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
        }

        .doc-meta {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
            font-size: 12px;
            color: #64748b;
        }

        .doc-meta strong {
            color: #334155;
        }

        .section {
            margin-bottom: 1.75rem;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            margin-bottom: 0.75rem;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.75rem;
        }

        .info-block p {
            font-size: 13px;
            color: #334155;
            padding: 1px 0;
        }

        .info-block p strong {
            color: #1e293b;
        }

        .muted {
            color: #64748b !important;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        table.items thead th {
            background: #1b405e;
            color: #fff;
            padding: 0.65rem 0.75rem;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        table.items thead th:last-child,
        table.items tbody td:last-child {
            text-align: right;
        }

        table.items tbody td {
            padding: 0.65rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        table.items tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        table.items tbody td.text-right {
            text-align: right;
        }

        .no-items {
            padding: 1.5rem;
            text-align: center;
            color: #94a3b8;
            border: 1px dashed #cbd5e1;
            border-radius: 0.5rem;
            font-size: 13px;
        }

        .totals {
            display: flex;
            justify-content: flex-end;
        }

        .totals-box {
            width: 320px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 0.3rem 0;
            font-size: 13px;
            color: #334155;
        }

        .total-row.grand {
            border-top: 2px solid #1b405e;
            padding-top: 0.75rem;
            margin-top: 0.4rem;
            font-weight: 800;
            font-size: 17px;
            color: #1b405e;
        }

        .notes {
            margin-top: 1.75rem;
            padding: 1rem 1.25rem;
            background: #f8fafc;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
        }

        .notes h4 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            margin-bottom: 0.4rem;
        }

        .notes p {
            font-size: 13px;
            color: #475569;
            white-space: pre-line;
        }

        .doc-footer {
            margin-top: 2.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }

        .doc-footer .brand {
            font-weight: 700;
            color: #64748b;
        }

        @page {
            margin: 14mm;
            size: A4;

        }

        @media print {
            body {
                background: #fff;
            }

            .print-container {
                padding: 20px;
                margin: 0;
            }

            .no-print {
                display: none;
            }

            table.items tbody tr:nth-child(even) {
                background: #f8fafc;
            }

            table.items tbody tr:hover {
                background: inherit;
            }
        }
    </style>
</head>

<body>
    <div class="print-container">
        <div class="no-print">
            <button class="print-btn" onclick="window.print()">🖨 {{ __('admin.orders.print') }}</button>
        </div>

        {{-- Header --}}
        <div class="doc-header">
            <div class="top-row">
                <div class="company-block">
                    <div class="company-name">AZ Aluminium</div>
                    <div class="company-tag">Aluminium Solutions &amp; Installation</div>
                </div>
                <div class="order-block">
                    <div class="doc-title">{{ __('admin.orders.order_number') }}</div>
                    <div class="order-number">{{ $order->order_number }}</div>
                    <span class="status-badge"
                        style="background:{{ $badgeBg }};color:{{ $badgeText }};">{{ $statusLabel }}</span>
                </div>
            </div>
            <div class="doc-meta">
                <div><strong>{{ __('admin.orders.created_at') }}:</strong>
                    {{ $order->created_at->format('d/m/Y H:i') }}</div>
                @if ($order->quote_expiry_date)
                    <div><strong>{{ __('admin.orders.quote_expiry_date') }}:</strong>
                        {{ $order->quote_expiry_date->format('d/m/Y') }}</div>
                @endif
                @if ($order->installation_date)
                    <div><strong>{{ __('admin.orders.installation_date') }}:</strong>
                        {{ $order->installation_date->format('d/m/Y') }}</div>
                @endif
                <div><strong>{{ __('admin.orders.language') }}:</strong> {{ strtoupper($order->language ?? 'EN') }}
                </div>
            </div>
        </div>

        {{-- Parties --}}
        <div class="section">
            <div class="info-grid">
                <div class="info-block">
                    <div class="section-title">{{ __('admin.orders.billing_address') }}</div>
                    @if ($order->customer)
                        <p><strong>{{ $order->customer->company_name ?? $order->customer->contact_name }}</strong></p>
                        @if ($order->customer->contact_name && $order->customer->company_name)
                            <p>{{ $order->customer->contact_name }}</p>
                        @endif
                        <p>{{ $order->customer->email }}</p>
                        <p>{{ $order->customer->phone ?? ($order->customer->mobile ?? '') }}</p>
                        @if ($billing)
                            @if ($billing['street'] ?? null)
                                <p>{{ $billing['street'] }}</p>
                            @endif
                            @if (($billing['city'] ?? null) || ($billing['postal_code'] ?? null))
                                <p>{{ $billing['city'] ?? '' }}{{ $billing['city'] ? ', ' : '' }}{{ $billing['postal_code'] ?? '' }}
                                </p>
                            @endif
                            @if ($billing['country'] ?? null)
                                <p>{{ $billing['country'] }}</p>
                            @endif
                        @endif
                        @if ($order->customer->vat_number)
                            <p class="muted">{{ __('admin.orders.vat_number') }}: {{ $order->customer->vat_number }}
                            </p>
                        @endif
                    @else
                        <p class="muted">{{ __('admin.orders.no_customer') }}</p>
                    @endif
                </div>
                <div class="info-block">
                    <div class="section-title">{{ __('admin.orders.financial_timing') }}</div>
                    @if ($order->payment_terms)
                        <p><strong>{{ __('admin.orders.payment_terms') }}:</strong>
                            {{ str_replace('_', ' ', ucfirst($order->payment_terms)) }}</p>
                    @endif
                    @if ($order->price_list)
                        <p><strong>{{ __('admin.orders.price_list') }}:</strong> {{ $order->price_list }}</p>
                    @endif
                    <p><strong>{{ __('admin.orders.payment_status') }}:</strong>
                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</p>
                    @if ($order->payment_method)
                        <p><strong>{{ __('admin.orders.payment_method') }}:</strong>
                            {{ str_replace('_', ' ', ucfirst($order->payment_method)) }}</p>
                    @endif
                    <p><strong>{{ __('admin.orders.paid_amount') }}:</strong>
                        {{ $currencySymbol }}{{ number_format((float) $order->paid_amount, 2) }}</p>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="section">
            <div class="section-title">{{ __('admin.orders.products') }}</div>
            @if ($items->isEmpty())
                <div class="no-items">{{ __('admin.orders.no_items') }}</div>
            @else
                <table class="items">
                    <thead>
                        <tr>
                            <th style="width:30px;">#</th>
                            <th>{{ __('admin.orders.product') }}</th>
                            <th>{{ __('admin.orders.sku') }}</th>
                            <th style="text-align:right;">{{ __('admin.orders.quantity') }}</th>
                            <th style="text-align:right;">{{ __('admin.orders.unit_price') }}</th>
                            <th style="text-align:right;">{{ __('admin.orders.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->sku ?? '-' }}</td>
                                <td class="text-right">{{ $item->quantity }}</td>
                                <td class="text-right">
                                    {{ $currencySymbol }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="text-right">
                                    {{ $currencySymbol }}{{ number_format((float) $item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            @if (!$items->isEmpty() || $subtotal > 0 || $total > 0)
                <div class="totals">
                    <div class="totals-box">
                        <div class="total-row">
                            <span>{{ __('admin.orders.subtotal') }}</span>
                            <span>{{ $currencySymbol }}{{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if ($taxTotal > 0)
                            <div class="total-row">
                                <span>{{ __('admin.orders.tax') }}@if ($taxRates->count() === 1)
                                        ({{ number_format((float) $taxRates->first(), 2) }}%)
                                    @endif
                                </span>
                                <span>{{ $currencySymbol }}{{ number_format($taxTotal, 2) }}</span>
                            </div>
                        @endif
                        @if ($discount > 0)
                            <div class="total-row">
                                <span>{{ __('admin.orders.discount') }}</span>
                                <span>-{{ $currencySymbol }}{{ number_format($discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="total-row grand">
                            <span>{{ __('admin.orders.total') }}</span>
                            <span>{{ $currencySymbol }}{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Notes --}}
        @php
            $customerNotes = $order->customer_notes[$order->language] ?? ($order->customer_notes['en'] ?? null);
            $internalNotes = $order->getTranslation('internal_notes', $order->language ?: app()->getLocale()) ?: null;
        @endphp
        @if ($customerNotes)
            <div class="notes">
                <h4>{{ __('admin.orders.customer_notes') }}</h4>
                <p>{{ $customerNotes }}</p>
            </div>
        @endif
        @if ($internalNotes)
            <div class="notes">
                <h4>{{ __('admin.orders.internal_notes') }}</h4>
                <p>{{ $internalNotes }}</p>
            </div>
        @endif

        {{-- Footer --}}
        <div class="doc-footer">
            <span class="brand">AZ Aluminium</span>
            &nbsp;|&nbsp; {{ $order->order_number }}
        </div>
    </div>
</body>

</html>
