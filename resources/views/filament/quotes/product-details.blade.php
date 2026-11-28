@php
    /** @var \App\Models\ConfiguratorGroup $group */
    $pick = fn ($model, string $field) => \App\Models\ConfiguratorGroup::pickLocale($model->getTranslations($field), app()->getLocale());
    $visual = ($sub && $sub->image_url) ? $sub : (($variant && $variant->image_url) ? $variant : null);
    $image = $visual?->image_url ?? $group->image_url;
    $attributes = $variant
        ? collect($variant->attributeList())->keyBy('label')->merge(collect($sub?->attributeList() ?? [])->keyBy('label'))->values()
        : collect();
    $specs = collect($variant?->getVisibleTechnicalSpecsAttribute() ?? [])->merge($sub?->getVisibleTechnicalSpecsAttribute() ?? []);
    $variantPrice = $variant ? \App\Models\ConfiguratorPricing::optionPrice($variant, $width, $depth, null, $height ?? null) : 0;
    $subPrice = $sub ? \App\Models\ConfiguratorPricing::optionPrice($sub, $width, $depth, null, $height ?? null) : 0;
    $money = fn ($v) => \Illuminate\Support\Number::currency((float) $v, 'EUR');
    $unit = \App\Filament\Resources\ConfiguratorGroupResource::unitOptions()[$group->sale_unit] ?? $group->sale_unit;
@endphp
<div class="qpd">
    <div class="qpd-media">
        @if ($image)
            <img src="{{ $image }}" alt="">
        @elseif ($variant?->color_code)
            <span class="qpd-swatch" style="background: {{ $variant->color_code }}"></span>
        @else
            <x-filament::icon icon="heroicon-o-cube" class="h-8 w-8 text-gray-400" />
        @endif
    </div>
    <div class="qpd-info">
        <div class="qpd-name">{{ $pick($group, 'name') }}</div>
        @if ($variant)
            <div class="qpd-variant">{{ $pick($variant, 'name') }}@if ($sub) <span>» {{ $pick($sub, 'name') }}</span>@endif</div>
        @endif
        @if ($desc = trim((string) $pick($group, 'description')))
            <p class="qpd-desc">{{ \Illuminate\Support\Str::limit($desc, 180) }}</p>
        @endif

        @if ($attributes->isNotEmpty() || $specs->isNotEmpty())
            <dl class="qpd-specs">
                @foreach ($attributes as $attribute)
                    <div><dt>{{ $attribute['label'] }}</dt><dd>{{ $attribute['value'] }}</dd></div>
                @endforeach
                @foreach ($specs as $spec)
                    <div><dt>{{ $spec['label'] }}</dt><dd>{{ $spec['value'] }}</dd></div>
                @endforeach
            </dl>
        @endif

        <div class="qpd-price">
            <div><span>{{ admin_t('Product') }}</span><span>{{ $money($group->sale_price) }} / {{ $unit }}</span></div>
            @if ($variant)
                <div><span>{{ $pick($variant, 'name') }}</span><span>{{ $variantPrice > 0 ? '+' . $money($variantPrice) : admin_t('Included') }}</span></div>
            @endif
            @if ($sub)
                <div><span>{{ $pick($sub, 'name') }}</span><span>{{ $subPrice > 0 ? '+' . $money($subPrice) : admin_t('Included') }}</span></div>
            @endif
        </div>
    </div>
</div>
@once
<style>
    .qpd { display: flex; gap: 14px; padding: 12px; border-radius: 14px; background: rgba(var(--primary-500), .06); border: 1px solid rgba(var(--primary-500), .18); }
    .qpd-media { flex-shrink: 0; width: 96px; height: 96px; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid rgba(15, 23, 42, .08); }
    .qpd-media img { width: 100%; height: 100%; object-fit: contain; padding: 6px; }
    .qpd-swatch { width: 70%; height: 70%; border-radius: 10px; }
    .qpd-info { min-width: 0; flex: 1; display: flex; flex-direction: column; gap: 6px; }
    .qpd-name { font-weight: 800; font-size: 15px; }
    .qpd-variant { font-size: 13px; font-weight: 600; color: rgb(var(--primary-600)); }
    .qpd-variant span { color: #a53d00; }
    .dark .qpd-variant { color: rgb(var(--primary-400)); }
    .qpd-desc { font-size: 12px; color: #64748b; margin: 0; }
    .qpd-specs { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 4px 12px; margin: 0; font-size: 12px; }
    .qpd-specs dt { color: #64748b; }
    .qpd-specs dd { margin: 0; font-weight: 600; }
    .qpd-price { margin-top: 4px; padding-top: 6px; border-top: 1px dashed rgba(15, 23, 42, .15); font-size: 12px; display: grid; gap: 2px; }
    .qpd-price div { display: flex; justify-content: space-between; gap: 8px; }
    .qpd-price div span:last-child { font-weight: 700; white-space: nowrap; }
    .dark .qpd-media { background: rgba(255, 255, 255, .06); border-color: rgba(255, 255, 255, .1); }
    .quote-line-config { margin-top: 8px; padding-top: 10px; border-top: 1px solid rgba(15, 23, 42, .06); }
</style>
@endonce
