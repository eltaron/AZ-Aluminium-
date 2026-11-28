@php
    $money = fn ($v) => \Illuminate\Support\Number::currency((float) $v, 'EUR');
@endphp
<div class="qls">
    <div class="qls-head">
        <x-filament::icon icon="heroicon-o-globe-alt" class="h-4 w-4" />
        {{ admin_t('Chosen by the customer on the website') }}
    </div>
    <div class="qls-grid">
        @foreach ($selections as $i => $selection)
            <div class="qls-item">
                <div class="qls-top">
                    <span class="qls-group">{{ $selection['group_name'] }}</span>
                    <span class="qls-price">{{ ($prices[$i] ?? 0) > 0 ? '+' . $money($prices[$i]) : admin_t('Included') }}</span>
                </div>
                <div class="qls-option">{{ $selection['option_name'] }}@if (! empty($selection['sub_option_name'])) <span>» {{ $selection['sub_option_name'] }}</span>@endif</div>
                @if (! empty($selection['specs']))
                    <dl class="qls-specs">
                        @foreach ($selection['specs'] as $spec)
                            <div><dt>{{ $spec['label'] ?? '' }}</dt><dd>{{ $spec['value'] ?? '' }}</dd></div>
                        @endforeach
                    </dl>
                @endif
            </div>
        @endforeach
    </div>
</div>
@once
<style>
    .qls { margin-top: 8px; padding: 12px; border-radius: 14px; background: rgba(var(--primary-500), .05); border: 1px solid rgba(var(--primary-500), .18); }
    .qls-head { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: rgb(var(--primary-600)); margin-bottom: 10px; }
    .qls-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 8px; }
    .qls-item { background: #fff; border: 1px solid rgba(15, 23, 42, .08); border-radius: 10px; padding: 9px 11px; }
    .dark .qls-item { background: rgba(255, 255, 255, .04); border-color: rgba(255, 255, 255, .1); }
    .qls-top { display: flex; justify-content: space-between; gap: 8px; font-size: 11px; color: #64748b; }
    .qls-group { text-transform: uppercase; letter-spacing: .03em; font-weight: 600; }
    .qls-price { font-weight: 700; color: #0f766e; white-space: nowrap; }
    .qls-option { font-weight: 700; font-size: 13px; margin-top: 2px; }
    .qls-option span { color: #a53d00; font-weight: 600; }
    .qls-specs { margin: 6px 0 0; display: grid; gap: 2px; font-size: 11.5px; }
    .qls-specs div { display: flex; justify-content: space-between; gap: 8px; }
    .qls-specs dt { color: #64748b; }
    .qls-specs dd { margin: 0; font-weight: 600; text-align: end; }
</style>
@endonce
