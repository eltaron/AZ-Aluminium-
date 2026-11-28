{{-- Odoo-style product catalog: quantity steppers per quote product with a running total. --}}
@php
    $prices = $products->mapWithKeys(fn ($p) => [$p->id => (float) $p->sale_price])->all();
@endphp
<div x-data="{
        state: $wire.$entangle('{{ $getStatePath() }}'),
        prices: @js($prices),
        qty(id) { return Number((this.state ?? {})[id] ?? 0); },
        set(id, value) { this.state = { ...(this.state ?? {}), [id]: Math.max(0, Number(value) || 0) }; },
        total() { return Object.entries(this.state ?? {}).reduce((sum, [id, q]) => sum + (this.prices[id] ?? 0) * Number(q || 0), 0); },
    }" class="space-y-3">
    @forelse ($products as $product)
        <div style="display:flex; gap:14px; align-items:center; padding:10px; border-radius:12px; border:1px solid rgba(148,163,184,.25);">
            @if ($product->image)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}" alt="" style="width:88px; height:66px; object-fit:cover; border-radius:8px; flex-shrink:0;">
            @else
                <div style="width:88px; height:66px; border-radius:8px; background:rgba(148,163,184,.15); flex-shrink:0; display:flex; align-items:center; justify-content:center;">
                    <x-filament::icon icon="heroicon-o-cube" class="h-6 w-6 text-gray-400" />
                </div>
            @endif
            <div style="flex:1; min-width:0;">
                <div style="font-weight:700;">@if ($product->reference)<span style="color:#64748b; font-weight:600;">[{{ $product->reference }}]</span> @endif{{ $product->name ?: $product->slug }}</div>
                @if ($product->description)
                    <div style="font-size:12px; color:#64748b; overflow:hidden; text-overflow:ellipsis; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical;">{{ $product->description }}</div>
                @endif
                @if ($product->product)
                    <span style="display:inline-block; margin-top:4px; font-size:11px; padding:1px 8px; border-radius:999px; background:rgba(59,130,246,.12); color:#2563eb;">{{ $product->product->name }}</span>
                @endif
            </div>
            <div style="text-align:end; flex-shrink:0;">
                <div style="font-weight:800;">{{ \Illuminate\Support\Number::currency((float) $product->sale_price, 'EUR') }}</div>
                <div style="font-size:11px; color:#64748b;">/ {{ $units[$product->sale_unit] ?? $product->sale_unit }}</div>
                <div style="display:inline-flex; align-items:center; gap:4px; margin-top:6px;">
                    <x-filament::icon-button icon="heroicon-m-minus" size="sm" color="gray" x-on:click="set({{ $product->id }}, qty({{ $product->id }}) - 1)" :label="admin_t('Less')" />
                    <input type="number" min="0" step="any" :value="qty({{ $product->id }})" x-on:input="set({{ $product->id }}, $event.target.value)"
                        style="width:64px; text-align:center; border-radius:8px; border:1px solid rgba(148,163,184,.4); background:transparent; padding:4px;">
                    <x-filament::icon-button icon="heroicon-m-plus" size="sm" color="primary" x-on:click="set({{ $product->id }}, qty({{ $product->id }}) + 1)" :label="admin_t('More')" />
                </div>
            </div>
        </div>
    @empty
        <div style="padding:24px; text-align:center; color:#64748b;">{{ admin_t('No quote products yet. Add them under Products → Quote products.') }}</div>
    @endforelse

    <div style="display:flex; justify-content:flex-end; font-size:15px; font-weight:800; padding-top:6px;">
        {{ admin_t('Total') }}:&nbsp;<span x-text="new Intl.NumberFormat('{{ str_replace('_', '-', app()->getLocale()) }}', { style: 'currency', currency: 'EUR' }).format(total())"></span>
    </div>
</div>
