@php
    $record = $getRecord();
    $status = $record?->status ?? 'draft';
    $steps = [admin_t('Quotation'), admin_t('Quotation sent'), admin_t('Sales order')];
    $current = match (true) {
        in_array($status, ['sent', 'viewed'], true) => 1,
        in_array($status, ['accepted', 'completed', 'in_execution'], true) => 2,
        default => 0,
    };
    $closed = in_array($status, ['cancelled', 'rejected'], true);
@endphp

<style>
    /* ===== Odoo-style quotation page ===== */
    .quote-statusbar { display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
    .quote-steps { display: inline-flex; border: 1px solid rgba(15, 23, 42, .12); border-radius: 10px; overflow: hidden; }
    .quote-step { position: relative; padding: 6px 18px 6px 22px; font-size: 12px; font-weight: 600; color: #64748b; background: #fff; }
    .quote-step + .quote-step { border-inline-start: 1px solid rgba(15, 23, 42, .12); }
    .quote-step.is-done { color: #0f172a; }
    .quote-step.is-current { color: #fff; background: rgb(var(--primary-600)); }
    .dark .quote-steps { border-color: rgba(255, 255, 255, .12); }
    .dark .quote-step { background: rgba(255, 255, 255, .04); color: #94a3b8; }
    .dark .quote-step.is-done { color: #e2e8f0; }
    .dark .quote-step.is-current { color: #fff; background: rgb(var(--primary-600)); }
    .quote-closed { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; color: #b91c1c; background: #fee2e2; }
    .quote-title { font-size: 30px; font-weight: 800; letter-spacing: .5px; color: #0f172a; }
    .dark .quote-title { color: #f8fafc; }
    .quote-lines-head { display: grid; grid-template-columns: 2fr 2fr 2fr 2fr 2fr 1fr 1fr; gap: 12px; padding: 8px 16px;
        font-size: 12px; font-weight: 700; color: #475569; border-bottom: 2px solid rgba(15, 23, 42, .1); }
    .dark .quote-lines-head { color: #cbd5e1; border-bottom-color: rgba(255, 255, 255, .12); }
    .quote-lines-head span:last-child { text-align: end; }
    @media (max-width: 1023px) { .quote-lines-head { display: none; } }
    .quote-lines .fi-fo-repeater-item { border-radius: 10px; }
    .quote-line-amount { display: block; text-align: end; font-weight: 700; padding-top: 8px; white-space: nowrap; }
    .quote-section-input { font-weight: 800 !important; font-size: 15px !important; }
    .quote-line-actions { display: flex; gap: 18px; padding: 4px 4px 0; }
    .quote-totals { margin-inline-start: auto; min-width: 280px; font-size: 14px; border-collapse: collapse; }
    .quote-totals td { padding: 6px 10px; }
    .quote-totals td:last-child { text-align: end; font-weight: 600; white-space: nowrap; }
    .quote-totals .quote-total td { font-size: 18px; font-weight: 800; border-top: 2px solid rgba(15, 23, 42, .15); }
    .dark .quote-totals .quote-total td { border-top-color: rgba(255, 255, 255, .2); }
    .quote-totals .quote-margin td { font-size: 12px; color: #64748b; }
    .quote-terms { color: rgb(var(--primary-600)); text-decoration: underline; }
</style>

<div class="quote-statusbar">
    @if ($closed)
        <span class="quote-closed">{{ \App\Filament\Resources\QuoteResource::statusOptions()[$status] ?? $status }}</span>
    @endif
    <div class="quote-steps">
        @foreach ($steps as $i => $label)
            <span @class(['quote-step', 'is-current' => ! $closed && $i === $current, 'is-done' => $i < $current])>{{ $label }}</span>
        @endforeach
    </div>
</div>
