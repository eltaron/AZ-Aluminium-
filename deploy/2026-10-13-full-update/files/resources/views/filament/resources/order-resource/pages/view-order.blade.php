<x-filament::page>
    @php
        $workflows = $this->getWorkflows();
        $status = $this->currentStatus;
        $currentWorkflow = $workflows[$status] ?? null;
        $record = $this->record;
        $customer = $this->getCustomer();
        $items = $this->getItems();
        $subtotal = $this->getSubtotal();
        $taxTotal = $this->getTaxTotal();
        $grandTotal = $this->getGrandTotal();
        $shipping = $this->getShippingAddress();
        $billing = $this->getBillingAddress();
    @endphp

    <style>
        .order-view-dark { color: #e2e8f0; }
        .order-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 1.5rem; border-radius: 0.75rem; margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border: 1px solid #334155;
        }
        .order-header-bar .actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .order-header-bar .status-badge {
            padding: 0.375rem 1rem; border-radius: 9999px; font-weight: 600;
            font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .status-new { background: #374151; color: #d1d5db; }
        .status-quote_sent { background: #1e3a5f; color: #60a5fa; }
        .status-confirmed { background: #713f12; color: #fbbf24; }
        .status-invoiced { background: #14532d; color: #4ade80; }
        .status-cancelled { background: #7f1d1d; color: #fca5a5; }

        .order-info-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;
        }
        .order-card {
            background: #1e293b; border: 1px solid #334155; border-radius: 0.75rem;
            padding: 1.25rem; height: 100%;
        }
        .order-card h3 {
            font-size: 0.875rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 1rem;
            padding-bottom: 0.5rem; border-bottom: 1px solid #334155;
        }
        .order-card .info-row {
            display: flex; justify-content: space-between; padding: 0.375rem 0;
            font-size: 0.875rem;
        }
        .order-card .info-row .label { color: #94a3b8; }
        .order-card .info-row .value { color: #e2e8f0; font-weight: 500; text-align: right; }

        .order-table-section { margin-bottom: 1.5rem; }
        .order-table-section h3 {
            font-size: 0.875rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 0.75rem;
        }
        .order-table {
            width: 100%; border-collapse: collapse; background: #1e293b;
            border-radius: 0.75rem; overflow: hidden; border: 1px solid #334155;
        }
        .order-table thead th {
            background: #0f172a; padding: 0.75rem 1rem; text-align: left;
            font-size: 0.75rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.05em; color: #94a3b8; border-bottom: 1px solid #334155;
        }
        .order-table tbody td {
            padding: 0.75rem 1rem; font-size: 0.875rem; color: #e2e8f0;
            border-bottom: 1px solid #1e293b;
        }
        .order-table tbody tr:hover { background: #334155; }
        .order-table tbody tr:last-child td { border-bottom: none; }

        .order-totals {
            display: flex; justify-content: flex-end; margin-top: 1rem;
        }
        .order-totals-box {
            background: #1e293b; border: 1px solid #334155; border-radius: 0.75rem;
            padding: 1.25rem; min-width: 300px;
        }
        .order-totals-box .total-row {
            display: flex; justify-content: space-between; padding: 0.375rem 0;
            font-size: 0.875rem;
        }
        .order-totals-box .total-row .label { color: #94a3b8; }
        .order-totals-box .total-row .value { color: #e2e8f0; font-weight: 500; }
        .order-totals-box .total-row.grand {
            border-top: 1px solid #334155; padding-top: 0.75rem; margin-top: 0.375rem;
            font-size: 1rem; font-weight: 700;
        }
        .order-totals-box .total-row.grand .value { color: #22d3ee; }

        .btn {
            padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem;
            font-weight: 500; cursor: pointer; border: none; display: inline-flex;
            align-items: center; gap: 0.375rem; transition: all 0.15s ease;
            text-decoration: none;
        }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-success { background: #16a34a; color: white; }
        .btn-success:hover { background: #15803d; }
        .btn-warning { background: #d97706; color: white; }
        .btn-warning:hover { background: #b45309; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-info { background: #0891b2; color: white; }
        .btn-info:hover { background: #0e7490; }
        .btn-secondary { background: #475569; color: white; }
        .btn-secondary:hover { background: #334155; }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; }

        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.7);
            display: flex; align-items: center; justify-content: center;
            z-index: 9999;
        }
        .modal-content {
            background: #1e293b; border: 1px solid #334155; border-radius: 0.75rem;
            padding: 1.5rem; width: 100%; max-width: 600px; max-height: 90vh;
            overflow-y: auto;
        }
        .modal-content h3 {
            font-size: 1.125rem; font-weight: 600; color: #e2e8f0; margin-bottom: 1rem;
        }
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block; font-size: 0.875rem; font-weight: 500;
            color: #94a3b8; margin-bottom: 0.25rem;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; padding: 0.5rem 0.75rem; border-radius: 0.375rem;
            border: 1px solid #475569; background: #0f172a; color: #e2e8f0;
            font-size: 0.875rem;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none; border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37,99,235,0.2);
        }
        .modal-actions { display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem; }

        .workflow-steps {
            display: flex; align-items: center; gap: 0; margin-bottom: 1.5rem;
            padding: 1rem 1.5rem; background: #1e293b; border-radius: 0.75rem;
            border: 1px solid #334155; overflow-x: auto;
        }
        .workflow-step {
            display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem;
            border-radius: 0.5rem; font-size: 0.8125rem; font-weight: 500;
            white-space: nowrap; transition: all 0.15s ease;
        }
        .workflow-step.active { background: rgba(37,99,235,0.15); color: #60a5fa; }
        .workflow-step.completed { background: rgba(34,197,94,0.15); color: #4ade80; }
        .workflow-step.cancelled { background: rgba(220,38,38,0.15); color: #fca5a5; }
        .workflow-step.inactive { color: #64748b; }
        .workflow-arrow { color: #475569; margin: 0 0.25rem; font-size: 1.25rem; }

        @media (max-width: 768px) {
            .order-info-grid { grid-template-columns: 1fr; }
            .order-header-bar { flex-direction: column; gap: 1rem; }
            .order-header-bar .actions { justify-content: center; }
            .workflow-steps { overflow-x: auto; }
        }
    </style>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-print-window', ({ url }) => {
                window.open(url, '_blank');
            });
        });
    </script>

    <div class="order-view-dark">
        {{-- Workflow Steps --}}
        <div class="workflow-steps">
            @php
                $stepOrder = ['new', 'quote_sent', 'confirmed', 'invoiced'];
                $isCancelled = $status === 'cancelled';
                $currentIndex = array_search($status, $stepOrder);
            @endphp

            @foreach($stepOrder as $index => $stepKey)
                @php $step = $workflows[$stepKey]; @endphp
                @if($index > 0)
                    <span class="workflow-arrow">&rarr;</span>
                @endif
                <div class="workflow-step
                    {{ $isCancelled && $stepKey !== 'new' ? 'inactive' : '' }}
                    {{ !$isCancelled && $index < $currentIndex ? 'completed' : '' }}
                    {{ !$isCancelled && $index === $currentIndex ? 'active' : '' }}
                    {{ !$isCancelled && $index > $currentIndex ? 'inactive' : '' }}
                    {{ $isCancelled && $stepKey === 'new' ? 'completed' : '' }}
                ">
                    <x-heroicon-o-check-circle class="w-4 h-4" style="{{ $index > $currentIndex && !$isCancelled ? 'opacity:0.3' : '' }}" />
                    {{ $step['label'] }}
                </div>
            @endforeach

            @if($isCancelled)
                <span class="workflow-arrow">&rarr;</span>
                <div class="workflow-step cancelled">
                    <x-heroicon-o-x-circle class="w-4 h-4" />
                    {{ $workflows['cancelled']['label'] }}
                </div>
            @endif
        </div>

        {{-- Header Action Bar --}}
        <div class="order-header-bar">
            <div style="display:flex;align-items:center;gap:1rem;">
                <h2 style="font-size:1.25rem;font-weight:700;color:#f1f5f9;margin:0;">
                    {{ $record->order_number }}
                </h2>
                @if($currentWorkflow)
                    <span class="status-badge status-{{ $status }}">
                        {{ $currentWorkflow['label'] }}
                    </span>
                @endif
            </div>

            <div class="actions">
                @if($status === 'new')
                    <button type="button" wire:click="sendQuote" class="btn btn-info">
                        <x-heroicon-o-paper-airplane class="w-4 h-4" />
                        {{ __('admin.orders.send_quote') }}
                    </button>
                @endif

                @if($status === 'quote_sent')
                    <button type="button" wire:click="confirmOrder" class="btn btn-success">
                        <x-heroicon-o-check-circle class="w-4 h-4" />
                        {{ __('admin.orders.confirm_order') }}
                    </button>
                @endif

                @if($status === 'confirmed')
                    <button type="button" wire:click="createInvoice" class="btn btn-success">
                        <x-heroicon-o-receipt-percent class="w-4 h-4" />
                        {{ __('admin.orders.create_invoice') }}
                    </button>
                @endif

                <button type="button" wire:click="openEmailModal" class="btn btn-primary">
                    <x-heroicon-o-envelope class="w-4 h-4" />
                    {{ __('admin.orders.send') }}
                </button>

                <a href="{{ \App\Filament\Resources\OrderResource::getUrl('edit', ['record' => $record]) }}" class="btn btn-warning">
                    <x-heroicon-o-pencil class="w-4 h-4" />
                    {{ __('admin.orders.proforma') }}
                </a>

                <button type="button" wire:click="mountAction('print')" class="btn btn-secondary">
                    <x-heroicon-o-printer class="w-4 h-4" />
                    {{ __('admin.orders.print') }}
                </button>

                @if($status !== 'cancelled' && $status !== 'invoiced')
                    <button type="button" wire:click="cancelOrder" wire:confirm="{{ __('admin.orders.cancel_confirm') }}" class="btn btn-danger">
                        <x-heroicon-o-x-circle class="w-4 h-4" />
                        {{ __('admin.orders.cancel') }}
                    </button>
                @endif
            </div>
        </div>

        {{-- Info Grid: Customer + Financial --}}
        <div class="order-info-grid">
            {{-- Customer Info --}}
            <div class="order-card">
                <h3>
                    <x-heroicon-o-user-group class="w-4 h-4" style="display:inline;vertical-align:middle;" />
                    {{ __('admin.orders.customer_info') }}
                </h3>
                @if($customer)
                    <div class="info-row">
                        <span class="label">{{ __('admin.labels.customer') }}</span>
                        <span class="value">{{ $customer->company_name ?? $customer->contact_name }}</span>
                    </div>
                    @if($customer->contact_name && $customer->company_name)
                        <div class="info-row">
                            <span class="label">{{ __('admin.orders.contact_name') }}</span>
                            <span class="value">{{ $customer->contact_name }}</span>
                        </div>
                    @endif
                    <div class="info-row">
                        <span class="label">{{ __('admin.orders.email') }}</span>
                        <span class="value">{{ $customer->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">{{ __('admin.orders.phone') }}</span>
                        <span class="value">{{ $customer->phone ?? $customer->mobile ?? '-' }}</span>
                    </div>
                    @if($billing)
                        <div style="margin-top:0.75rem;padding-top:0.75rem;border-top:1px solid #334155;">
                            <span class="label" style="color:#94a3b8;font-size:0.75rem;text-transform:uppercase;">{{ __('admin.orders.billing_address') }}</span>
                            <div class="value" style="font-size:0.875rem;margin-top:0.25rem;">
                                {{ $billing['street'] ?? '' }}<br>
                                {{ collect([$billing['city'] ?? null, $billing['postal_code'] ?? null])->filter()->implode(', ') }}<br>
                                {{ $billing['country'] ?? '' }}
                            </div>
                        </div>
                    @endif
                    @if($shipping)
                        <div style="margin-top:0.75rem;padding-top:0.75rem;border-top:1px solid #334155;">
                            <span class="label" style="color:#94a3b8;font-size:0.75rem;text-transform:uppercase;">{{ __('admin.orders.shipping_address') }}</span>
                            <div class="value" style="font-size:0.875rem;margin-top:0.25rem;">
                                {{ $shipping['street'] ?? '' }}<br>
                                {{ collect([$shipping['city'] ?? null, $shipping['postal_code'] ?? null])->filter()->implode(', ') }}<br>
                                {{ $shipping['country'] ?? '' }}
                            </div>
                        </div>
                    @endif
                @else
                    <p style="color:#64748b;">{{ __('admin.orders.no_customer') }}</p>
                @endif
                <button type="button" wire:click="openNewCustomerModal" class="btn btn-primary" style="margin-top:0.75rem;">
                    <x-heroicon-o-plus class="w-4 h-4" />
                    {{ __('admin.orders.add_customer') }}
                </button>
            </div>

            {{-- Financial & Timing --}}
            <div class="order-card">
                <h3>
                    <x-heroicon-o-calendar-days class="w-4 h-4" style="display:inline;vertical-align:middle;" />
                    {{ __('admin.orders.financial_timing') }}
                </h3>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.language') }}</span>
                    <span class="value">{{ strtoupper($record->language ?? 'en') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.quote_expiry_date') }}</span>
                    <span class="value">{{ $record->quote_expiry_date?->format('d/m/Y') ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.price_list') }}</span>
                    <span class="value">{{ $record->price_list ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.payment_terms') }}</span>
                    <span class="value">{{ str_replace('_', ' ', ucfirst($record->payment_terms ?? '-')) }}</span>
                </div>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.installation_date') }}</span>
                    <span class="value">{{ $record->installation_date?->format('d/m/Y') ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.payment_status') }}</span>
                    <span class="value">{{ ucfirst($record->payment_status ?? 'unpaid') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">{{ __('admin.orders.payment_method') }}</span>
                    <span class="value">{{ str_replace('_', ' ', ucfirst($record->payment_method ?? '-')) }}</span>
                </div>
                <div style="margin-top:0.75rem;padding-top:0.75rem;border-top:1px solid #334155;">
                    <div class="info-row">
                        <span class="label">{{ __('admin.orders.paid_amount') }}</span>
                        <span class="value" style="color:#4ade80;">€{{ number_format($record->paid_amount ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Product Table --}}
        <div class="order-table-section">
            <h3>
                <x-heroicon-o-shopping-bag class="w-4 h-4" style="display:inline;vertical-align:middle;" />
                {{ __('admin.orders.products') }}
            </h3>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('admin.orders.product') }}</th>
                        <th>{{ __('admin.orders.sku') }}</th>
                        <th style="text-align:right;">{{ __('admin.orders.quantity') }}</th>
                        <th style="text-align:right;">{{ __('admin.orders.unit_price') }}</th>
                        <th style="text-align:right;">{{ __('admin.orders.tax') }}</th>
                        <th style="text-align:right;">{{ __('admin.orders.tax_amount') }}</th>
                        <th style="text-align:right;">{{ __('admin.orders.amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->sku ?? '-' }}</td>
                            <td style="text-align:right;">{{ $item->quantity }}</td>
                            <td style="text-align:right;">€{{ number_format($item->unit_price, 2) }}</td>
                            <td style="text-align:right;">{{ $item->tax_rate }}%</td>
                            <td style="text-align:right;">€{{ number_format($item->tax_amount ?? 0, 2) }}</td>
                            <td style="text-align:right;">€{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;color:#64748b;padding:2rem;">
                                {{ __('admin.orders.no_items') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Totals --}}
            <div class="order-totals">
                <div class="order-totals-box">
                    <div class="total-row">
                        <span class="label">{{ __('admin.orders.subtotal') }}</span>
                        <span class="value">€{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span class="label">{{ __('admin.orders.tax') }} (21%)</span>
                        <span class="value">€{{ number_format($taxTotal, 2) }}</span>
                    </div>
                    @if(($record->discount ?? 0) > 0)
                        <div class="total-row">
                            <span class="label">{{ __('admin.orders.discount') }}</span>
                            <span class="value" style="color:#f87171;">-€{{ number_format($record->discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="total-row grand">
                        <span class="label">{{ __('admin.orders.total') }}</span>
                        <span class="value">€{{ number_format($grandTotal, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- New Customer Modal --}}
    @if($showNewCustomerModal)
        <div class="modal-overlay" wire:click="closeNewCustomerModal">
            <div class="modal-content" wire:click.stop>
                <h3>{{ __('admin.orders.new_customer') }}</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label>{{ __('admin.orders.contact_name') }} *</label>
                        <input type="text" wire:model="newCustomerName" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.company_name') }}</label>
                        <input type="text" wire:model="newCustomerCompany" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.email') }} *</label>
                        <input type="email" wire:model="newCustomerEmail" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.phone') }} *</label>
                        <input type="tel" wire:model="newCustomerPhone" />
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label>{{ __('admin.orders.address') }}</label>
                        <input type="text" wire:model="newCustomerAddress" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.city') }}</label>
                        <input type="text" wire:model="newCustomerCity" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.postal_code') }}</label>
                        <input type="text" wire:model="newCustomerPostalCode" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.country') }}</label>
                        <input type="text" wire:model="newCustomerCountry" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('admin.orders.vat_number') }}</label>
                        <input type="text" wire:model="newCustomerVat" />
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" wire:click="closeNewCustomerModal" class="btn btn-secondary">
                        {{ __('admin.orders.close') }}
                    </button>
                    <button type="button" wire:click="createCustomer" class="btn btn-success">
                        <x-heroicon-o-check class="w-4 h-4" />
                        {{ __('admin.orders.create_customer') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Email Modal --}}
    @if($showEmailModal)
        <div class="modal-overlay" wire:click="closeEmailModal">
            <div class="modal-content" wire:click.stop>
                <h3>{{ __('admin.orders.send_email') }}</h3>
                <div class="form-group">
                    <label>{{ __('admin.orders.to') }}</label>
                    <input type="email" value="{{ $customer->email ?? '' }}" disabled style="opacity:0.6;" />
                </div>
                <div class="form-group">
                    <label>{{ __('admin.orders.subject') }}</label>
                    <input type="text" wire:model="emailSubject" />
                </div>
                <div class="form-group">
                    <label>{{ __('admin.orders.message') }}</label>
                    <textarea wire:model="emailMessage" rows="6"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" wire:click="closeEmailModal" class="btn btn-secondary">
                        {{ __('admin.orders.close') }}
                    </button>
                    <button type="button" wire:click="sendEmail" class="btn btn-primary">
                        <x-heroicon-o-paper-airplane class="w-4 h-4" />
                        {{ __('admin.orders.send') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-filament::page>
