<x-filament-panels::page
    @class([
        'fi-resource-list-records-page',
        'fi-resource-' . str_replace('/', '-', $this->getResource()::getSlug()),
    ])
>
    <style>
        .qs-switch { display: inline-flex; padding: 3px; border-radius: 10px; background: rgba(15, 23, 42, .05); gap: 2px; }
        .dark .qs-switch { background: rgba(255, 255, 255, .06); }
        .qs-switch button { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; color: rgb(100 116 139); }
        .qs-switch button.is-on { background: #fff; color: rgb(15 23 42); box-shadow: 0 1px 2px rgba(0, 0, 0, .08); }
        .dark .qs-switch button.is-on { background: rgba(255, 255, 255, .1); color: #fff; }

        .qs-row { border-radius: 14px; background: #fff; box-shadow: 0 0 0 1px rgba(15, 23, 42, .07); overflow: hidden; }
        .dark .qs-row { background: rgba(255, 255, 255, .03); box-shadow: 0 0 0 1px rgba(255, 255, 255, .08); }
        .qs-row-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 16px; border-bottom: 1px solid rgba(15, 23, 42, .06); }
        .dark .qs-row-head { border-color: rgba(255, 255, 255, .06); }
        .qs-row-title { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .qs-row-title h3 { font-size: 15px; font-weight: 700; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .qs-row-sub { font-size: 12px; color: rgb(100 116 139); white-space: nowrap; }
        .qs-row-actions { display: flex; gap: 8px; flex-shrink: 0; }
        .qs-link { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 600; padding: 5px 10px; border-radius: 8px; color: rgb(71 85 105); box-shadow: 0 0 0 1px rgba(15, 23, 42, .1); }
        .qs-link:hover { background: rgba(15, 23, 42, .04); }
        .dark .qs-link { color: rgb(203 213 225); box-shadow: 0 0 0 1px rgba(255, 255, 255, .12); }

        .qs-track { display: flex; align-items: stretch; gap: 0; overflow-x: auto; padding: 16px; scroll-snap-type: x proximity; }
        .qs-arrow { flex: 0 0 28px; display: flex; align-items: center; justify-content: center; color: rgb(148 163 184); }
        [dir="rtl"] .qs-arrow svg { transform: scaleX(-1); }
        .qs-step { flex: 0 0 200px; scroll-snap-align: start; display: flex; flex-direction: column; border-radius: 12px; overflow: hidden; background: rgba(248, 250, 252, 1);
            box-shadow: 0 0 0 1px rgba(15, 23, 42, .08); transition: box-shadow .15s ease, transform .15s ease; position: relative; }
        .qs-step:hover { box-shadow: 0 0 0 2px rgb(var(--primary-500)); transform: translateY(-2px); }
        .dark .qs-step { background: rgba(255, 255, 255, .04); box-shadow: 0 0 0 1px rgba(255, 255, 255, .08); }
        .qs-step.is-off { opacity: .55; }
        .qs-step-img { height: 96px; background: rgba(15, 23, 42, .04); display: flex; align-items: center; justify-content: center; color: rgb(148 163 184); }
        .qs-step-img img { width: 100%; height: 100%; object-fit: cover; }
        .qs-num { position: absolute; top: 8px; inset-inline-start: 8px; min-width: 26px; height: 26px; padding: 0 7px; border-radius: 999px; background: rgb(15 23 42); color: #fff;
            font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .qs-step-body { padding: 10px 12px 12px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .qs-step-name { font-size: 13px; font-weight: 700; line-height: 1.3; color: rgb(15 23 42); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .dark .qs-step-name { color: #fff; }
        .qs-chips { display: flex; flex-wrap: wrap; gap: 4px; margin-top: auto; }
        .qs-chip { display: inline-flex; align-items: center; gap: 3px; font-size: 10.5px; font-weight: 600; padding: 2px 7px; border-radius: 999px; background: rgba(15, 23, 42, .06); color: rgb(71 85 105); }
        .dark .qs-chip { background: rgba(255, 255, 255, .08); color: rgb(203 213 225); }
        .qs-chip.green { background: rgba(16, 185, 129, .12); color: rgb(4 120 87); }
        .qs-chip.amber { background: rgba(245, 158, 11, .14); color: rgb(180 83 9); }
        .qs-chip.gray { background: rgba(100, 116, 139, .12); }
        .qs-chip.blue { background: rgba(59, 130, 246, .12); color: rgb(29 78 216); }
        .qs-add { flex: 0 0 140px; border-radius: 12px; border: 2px dashed rgba(15, 23, 42, .15); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
            font-size: 12px; font-weight: 600; color: rgb(100 116 139); }
        .qs-add:hover { border-color: rgb(var(--primary-500)); color: rgb(var(--primary-600)); }
        .dark .qs-add { border-color: rgba(255, 255, 255, .15); }
        .qs-empty { padding: 18px 16px; font-size: 13px; color: rgb(100 116 139); }
        .qs-legend { display: flex; flex-wrap: wrap; gap: 8px; font-size: 12px; color: rgb(100 116 139); align-items: center; }
    </style>

    <div class="flex flex-col gap-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="qs-switch" role="tablist">
                <button type="button" wire:click="setLayout('steps')" @class(['is-on' => $listLayout === 'steps'])>
                    <x-filament::icon icon="heroicon-m-queue-list" class="h-4 w-4" /> {{ admin_t('Steps per system') }}
                </button>
                <button type="button" wire:click="setLayout('cards')" @class(['is-on' => $listLayout === 'cards'])>
                    <x-filament::icon icon="heroicon-m-squares-2x2" class="h-4 w-4" /> {{ admin_t('Cards & search') }}
                </button>
            </div>
            @if ($listLayout === 'steps')
                <div class="qs-legend">
                    <span class="qs-chip blue">{{ admin_t('General') }}</span> {{ admin_t('= shown for every system') }}
                    <span class="qs-chip amber">{{ admin_t('Hidden from customers') }}</span>
                    <span class="qs-chip gray">{{ admin_t('Inactive') }}</span>
                </div>
            @endif
        </div>

        @if ($listLayout === 'cards')
            <x-filament-panels::resources.tabs />
            {{ $this->table }}
        @else
            @foreach ($this->boardRows() as $row)
                @php
                    $system = $row['system'];
                    $customerSteps = $row['steps']->filter(fn ($g) => $g->is_active && $g->show_in_customer_quote && $g->options->isNotEmpty())->count();
                    $createUrl = \App\Filament\Resources\ConfiguratorGroupResource::getUrl('create', $system ? ['product_id' => $system->id] : []);
                @endphp
                <section class="qs-row" wire:key="row-{{ $system?->id ?? 'general' }}">
                    <div class="qs-row-head">
                        <div class="qs-row-title">
                            <x-filament::icon :icon="$system ? 'heroicon-o-rectangle-group' : 'heroicon-o-globe-alt'" class="h-5 w-5 text-gray-400" />
                            <h3>{{ $row['label'] }}</h3>
                            @if ($system && ! $system->is_active)
                                <span class="qs-chip gray">{{ admin_t('Inactive') }}</span>
                            @endif
                            <span class="qs-row-sub">{{ $row['steps']->count() }} {{ admin_t('Quote products') }} · {{ $customerSteps }} {{ admin_t('steps for the customer') }}</span>
                        </div>
                        <div class="qs-row-actions">
                            @if ($system)
                                <a class="qs-link" href="{{ \App\Filament\Resources\ProductResource::getUrl('edit', ['record' => $system]) }}">
                                    <x-filament::icon icon="heroicon-m-cog-6-tooth" class="h-3.5 w-3.5" /> {{ admin_t('System') }}
                                </a>
                                <a class="qs-link" href="{{ route('product.quote', $system->slug) }}" target="_blank" rel="noopener">
                                    <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" class="h-3.5 w-3.5" /> {{ admin_t('Quote page') }}
                                </a>
                            @endif
                        </div>
                    </div>

                    @if ($row['steps']->isEmpty())
                        <div class="qs-empty">{{ admin_t('No quote products yet.') }}</div>
                    @endif
                    <div class="qs-track">
                        @foreach ($row['steps'] as $group)
                            @php $isGeneral = $group->products->isEmpty(); @endphp
                            <a href="{{ \App\Filament\Resources\ConfiguratorGroupResource::getUrl('edit', ['record' => $group]) }}"
                                @class(['qs-step', 'is-off' => ! $group->is_active])
                                wire:key="step-{{ $system?->id ?? 'g' }}-{{ $group->id }}"
                                title="{{ $group->name }}">
                                <span class="qs-num">{{ $group->step_number }}</span>
                                <div class="qs-step-img">
                                    @if ($group->image_url)
                                        <img src="{{ $group->image_url }}" alt="" loading="lazy">
                                    @else
                                        <x-filament::icon :icon="$group->preview_type === '3d' ? 'heroicon-o-cube-transparent' : 'heroicon-o-photo'" class="h-8 w-8" />
                                    @endif
                                </div>
                                <div class="qs-step-body">
                                    <div class="qs-step-name">{{ $group->name ?: $group->slug }}</div>
                                    <div class="qs-chips">
                                        <span class="qs-chip">{{ $group->options->count() }} {{ admin_t('Choices') }}</span>
                                        @if ($group->price_tiers_count > 0)
                                            <span class="qs-chip green">{{ admin_t('Price list') }}</span>
                                        @endif
                                        @if (! empty($group->price_rules))
                                            <span class="qs-chip green">% {{ count($group->price_rules) }}</span>
                                        @endif
                                        @if ($isGeneral && $system)
                                            <span class="qs-chip blue">{{ admin_t('General') }}</span>
                                        @endif
                                        @unless ($group->show_in_customer_quote)
                                            <span class="qs-chip amber">{{ admin_t('Hidden from customers') }}</span>
                                        @endunless
                                        @unless ($group->is_active)
                                            <span class="qs-chip gray">{{ admin_t('Inactive') }}</span>
                                        @endunless
                                    </div>
                                </div>
                            </a>
                            <span class="qs-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
                            </span>
                        @endforeach
                        <a href="{{ $createUrl }}" class="qs-add">
                            <x-filament::icon icon="heroicon-o-plus-circle" class="h-6 w-6" />
                            {{ admin_t('Add a step') }}
                        </a>
                    </div>
                </section>
            @endforeach
        @endif
    </div>
</x-filament-panels::page>
