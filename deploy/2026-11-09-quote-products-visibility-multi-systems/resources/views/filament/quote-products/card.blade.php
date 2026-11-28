@php
    /** @var \App\Models\ConfiguratorGroup $record */
    $record = $getRecord();
    $variants = $record->options; // top-level variants (eager loaded)
    $unit = \App\Filament\Resources\ConfiguratorGroupResource::unitOptions()[$record->sale_unit] ?? $record->sale_unit;
    $type = \App\Models\ConfiguratorGroup::TYPES[$record->product_type] ?? null;
    $hasPriceList = ($record->price_tiers_count ?? 0) > 0;
    $prices = $variants->pluck('price_adjustment')->map(fn ($p) => (float) $p)->filter(fn ($p) => $p > 0);
@endphp
<div @class(['qp-card', 'is-inactive' => ! $record->is_active])>
    <div class="qp-cover">
        @if ($record->image_url)
            <img src="{{ $record->image_url }}" alt="" loading="lazy">
        @else
            <div class="qp-cover-empty"><x-filament::icon icon="heroicon-o-cube" class="h-10 w-10" /></div>
        @endif
        <div class="qp-cover-top">
            @if ($record->step_number)
                <span class="qp-chip qp-chip-dark">{{ admin_t('Step') }} {{ $record->step_number }}</span>
            @endif
            <button type="button" class="qp-star {{ $record->is_favorite ? 'is-on' : '' }}"
                wire:click.stop="toggleFavorite({{ $record->getKey() }})" title="{{ admin_t('Favourite') }}">
                <x-filament::icon :icon="$record->is_favorite ? 'heroicon-s-star' : 'heroicon-o-star'" class="h-5 w-5" />
            </button>
        </div>
        @unless ($record->is_active)
            <span class="qp-inactive">{{ admin_t('Inactive') }}</span>
        @endunless
    </div>

    <div class="qp-body">
        <div class="qp-title-row">
            <h3 class="qp-title">{{ $record->name }}</h3>
            @if ($record->reference)<span class="qp-ref">{{ $record->reference }}</span>@endif
        </div>

        <div class="qp-price">
            @if ((float) $record->sale_price > 0)
                <span class="qp-price-value">{{ \Illuminate\Support\Number::currency((float) $record->sale_price, 'EUR') }}</span>
                <span class="qp-price-unit">/ {{ $unit }}</span>
            @elseif ($prices->isNotEmpty())
                {{-- extra price of the variants (cheapest variant may be included in the base price) --}}
                @php $all = $variants->pluck('price_adjustment')->map(fn ($p) => (float) $p); @endphp
                <span class="qp-price-value">+{{ \Illuminate\Support\Number::currency($all->min(), 'EUR') }}@if ($all->max() > $all->min()) – {{ \Illuminate\Support\Number::currency($all->max(), 'EUR') }}@endif</span>
                <span class="qp-price-unit">{{ admin_t('per variant') }}</span>
            @else
                <span class="qp-price-unit">{{ admin_t('Price per variant') }}</span>
            @endif
        </div>

        @if ($variants->isNotEmpty())
            <div class="qp-variants" title="{{ $variants->pluck('name')->implode(' · ') }}">
                @foreach ($variants->take(6) as $variant)
                    @if ($variant->image_url)
                        <img src="{{ $variant->image_url }}" alt="{{ $variant->name }}" class="qp-variant">
                    @elseif ($variant->color_code)
                        <span class="qp-variant" style="background: {{ $variant->color_code }}"></span>
                    @else
                        <span class="qp-variant qp-variant-text">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($variant->name, 0, 2)) }}</span>
                    @endif
                @endforeach
                @if ($variants->count() > 6)
                    <span class="qp-variant qp-variant-text">+{{ $variants->count() - 6 }}</span>
                @endif
            </div>
        @endif

        <div class="qp-meta">
            <span class="qp-chip"><x-filament::icon icon="heroicon-m-squares-2x2" class="h-3.5 w-3.5" /> {{ $variants->count() }} {{ admin_t('Variants') }}</span>
            @if ($hasPriceList)
                <span class="qp-chip qp-chip-green"><x-filament::icon icon="heroicon-m-currency-euro" class="h-3.5 w-3.5" /> {{ admin_t('Price list') }}</span>
            @endif
            @if ($type)
                <span class="qp-chip">{{ admin_t($type) }}</span>
            @endif
            @forelse ($record->products as $system)
                <span class="qp-chip qp-chip-blue">{{ $system->name ?: $system->slug }}</span>
            @empty
                <span class="qp-chip qp-chip-blue">{{ admin_t('All systems') }}</span>
            @endforelse
            @unless ($record->show_in_customer_quote)
                <span class="qp-chip"><x-filament::icon icon="heroicon-m-eye-slash" class="h-3.5 w-3.5" /> {{ admin_t('Hidden from customers') }}</span>
            @endunless
        </div>
    </div>
</div>

@once
<style>
    .qp-card { position: relative; display: flex; flex-direction: column; height: 100%; border-radius: 16px; overflow: hidden;
        background: #fff; border: 1px solid rgba(15, 23, 42, .08); transition: transform .18s, box-shadow .18s, border-color .18s; }
    .qp-card:hover { transform: translateY(-3px); box-shadow: 0 18px 36px -18px rgba(15, 23, 42, .45); border-color: rgb(var(--primary-400)); }
    .dark .qp-card { background: rgba(255, 255, 255, .03); border-color: rgba(255, 255, 255, .08); }
    .qp-card.is-inactive { opacity: .6; }
    .qp-cover { position: relative; height: 150px; background: linear-gradient(135deg, #e0e7ff, #f1f5f9); }
    .dark .qp-cover { background: linear-gradient(135deg, rgba(99, 102, 241, .18), rgba(255, 255, 255, .03)); }
    .qp-cover img { width: 100%; height: 100%; object-fit: contain; padding: 14px; }
    .qp-cover-empty { height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; }
    .qp-cover-top { position: absolute; inset: 10px 10px auto 10px; display: flex; justify-content: space-between; align-items: center; }
    .qp-star { display: inline-flex; padding: 6px; border-radius: 999px; background: rgba(255, 255, 255, .9); color: #94a3b8;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .15); margin-inline-start: auto; transition: color .15s, transform .15s; }
    .qp-star:hover { transform: scale(1.1); color: #f59e0b; }
    .qp-star.is-on { color: #f59e0b; }
    .qp-inactive { position: absolute; inset-inline-start: 10px; bottom: 10px; font-size: 11px; font-weight: 700; padding: 2px 10px;
        border-radius: 999px; background: #fee2e2; color: #b91c1c; }
    .qp-body { display: flex; flex-direction: column; gap: 10px; padding: 14px 16px 16px; flex: 1; }
    .qp-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .qp-title { font-size: 15px; font-weight: 800; color: #0f172a; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .dark .qp-title { color: #f1f5f9; }
    .qp-ref { flex-shrink: 0; font-size: 11px; font-family: ui-monospace, monospace; color: #64748b; background: #f1f5f9; padding: 2px 6px; border-radius: 6px; }
    .dark .qp-ref { background: rgba(255, 255, 255, .06); color: #94a3b8; }
    .qp-price { display: flex; flex-wrap: wrap; align-items: baseline; column-gap: 6px; }
    .qp-price-value { font-size: 17px; font-weight: 800; color: rgb(var(--primary-600)); white-space: nowrap; }
    .dark .qp-price-value { color: rgb(var(--primary-400)); }
    .qp-price-unit { font-size: 12px; color: #64748b; }
    .qp-variants { display: flex; flex-wrap: wrap; gap: 6px; }
    .qp-variant { width: 30px; height: 30px; border-radius: 8px; object-fit: cover; border: 1px solid rgba(15, 23, 42, .1); background: #f8fafc; }
    .qp-variant-text { display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; color: #475569; }
    .dark .qp-variant { border-color: rgba(255, 255, 255, .12); background: rgba(255, 255, 255, .05); }
    .dark .qp-variant-text { color: #cbd5e1; }
    .qp-meta { display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; padding-top: 10px; border-top: 1px dashed rgba(15, 23, 42, .1); }
    .dark .qp-meta { border-top-color: rgba(255, 255, 255, .1); }
    .qp-chip { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 999px;
        color: #475569; background: #f1f5f9; }
    .dark .qp-chip { color: #cbd5e1; background: rgba(255, 255, 255, .06); }
    .qp-chip-dark { color: #fff; background: rgba(15, 23, 42, .75); }
    .qp-chip-green { color: #047857; background: #d1fae5; }
    .qp-chip-blue { color: #1d4ed8; background: #dbeafe; }
    .dark .qp-chip-green { color: #6ee7b7; background: rgba(16, 185, 129, .15); }
    .dark .qp-chip-blue { color: #93c5fd; background: rgba(59, 130, 246, .15); }
    /* the card fills the whole Filament grid cell */
    .fi-ta-content-grid .fi-ta-record:has(.qp-card) { padding: 0; background: transparent; box-shadow: none; ring: 0; }
    .fi-ta-record:has(.qp-card) > div { height: 100%; }
</style>
@endonce
