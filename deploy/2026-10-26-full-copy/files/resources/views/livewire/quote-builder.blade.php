<div class="config-grid">
    <style>
        .config-grid { padding: 16px 10px 40px; }
        @media (min-width: 1024px) { .config-grid { padding: 20px 10px 60px; } }
        .config-col-main { min-width: 0; }
        .config-col-side { min-width: 0; }
        @media (min-width: 1024px) {
            .config-grid { grid-template-columns: 3fr 2fr; }
            .config-col-main { grid-column: 1; }
            .config-col-side { grid-column: 2; }
        }
    </style>

    {{-- Mobile Overview Toggle --}}
    <div class="mobile-toggle">
        <button wire:click="toggleMobileOverview" class="mobile-toggle-btn">
            <span class="mobile-toggle-label">{{ $showMobileOverview ? __('frontend.quote_builder.mobile_back') : __('frontend.quote_builder.mobile_summary') }}</span>
            <span style="display:flex;align-items:center;gap:8px;">
                <span class="mobile-toggle-price">€{{ number_format($this->total, 0, ',', '.') }}</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:16px;height:16px;color:var(--slate-400);">
                    @if($showMobileOverview)
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    @endif
                </svg>
            </span>
        </button>
    </div>

    {{-- Main Configurator Column --}}
    <div class="config-col-main {{ $showMobileOverview ? 'hide-mobile' : '' }}">
        <div class="config-card">

            {{-- Progress Dots --}}
            <div class="progress-dots">
                @for($i = 1; $i <= $totalSteps; $i++)
                    <button wire:click="goToStep({{ $i }})"
                        class="progress-dot {{ $i == $currentStep ? 'active' : ($i < $currentStep ? 'visited' : 'pending') }}"
                        title="@if($i == 1){{ __('frontend.quote_builder.dimensions_title') }}@elseif($i == $this->overviewStep()){{ __('frontend.quote_builder.overview_title') }}@elseif($i == $totalSteps){{ __('frontend.quote_builder.contact_title') }}@else{{ $this->getGroupByStep($i)?->name ?? '' }}@endif">
                    </button>
                @endfor
            </div>

            {{-- Step Content --}}
            <div class="step-content">

                {{-- Step 1: size first, the prices of the next steps follow it --}}
                @if($currentStep == 1)
                    <h3 class="step-title">{{ __('frontend.quote_builder.dimensions_title') }}</h3>
                    <p class="step-desc">{{ __('frontend.quote_builder.dimensions_desc') }}</p>

                    <div style="display:flex;flex-direction:column;gap:24px;">
                        {{-- Width --}}
                        <div>
                            <div class="dim-header">
                                <span class="dim-label">{{ __('frontend.quote_builder.width') }}</span>
                                <span class="dim-value">{{ $this->width }}m</span>
                            </div>
                            <input type="range" wire:model.live="width"
                                min="{{ $minWidth }}" max="{{ $maxWidth }}" step="{{ $widthStep }}"
                                class="dim-slider">
                            <div class="dim-range-labels">
                                <span>{{ $minWidth }}m</span>
                                <span>{{ $maxWidth }}m</span>
                            </div>
                        </div>

                        {{-- Depth --}}
                        <div>
                            <div class="dim-header">
                                <span class="dim-label">{{ __('frontend.quote_builder.depth') }}</span>
                                <span class="dim-value">{{ $this->depth }}m</span>
                            </div>
                            <input type="range" wire:model.live="depth"
                                min="{{ $minDepth }}" max="{{ $maxDepth }}" step="{{ $depthStep }}"
                                class="dim-slider">
                            <div class="dim-range-labels">
                                <span>{{ $minDepth }}m</span>
                                <span>{{ $maxDepth }}m</span>
                            </div>
                        </div>

                        {{-- Area Display --}}
                        <div class="area-display">
                            <div style="text-align:center;">
                                <div class="area-label">{{ __('frontend.quote_builder.area') }}</div>
                                <div class="area-value">{{ $this->area }} m²</div>
                            </div>
                        </div>

                        {{-- Quick Dimensions --}}
                        <div class="quick-dims">
                            @php $quickDims = [[3,2],[4,3],[5,3],[6,4],[8,4],[8,5]]; @endphp
                            @foreach($quickDims as $dim)
                                <button wire:click="$set('width', {{ $dim[0] }}); $set('depth', {{ $dim[1] }})"
                                    class="quick-dim-btn {{ $this->width == $dim[0] && $this->depth == $dim[1] ? 'active' : '' }}">
                                    {{ $dim[0] }}×{{ $dim[1] }}m
                                </button>
                            @endforeach
                        </div>
                    </div>

                {{-- One step per quote product --}}
                @elseif($this->getGroupByStep($currentStep))
                    @php $group = $this->getGroupByStep($currentStep); @endphp
                    @if($group)
                    <h3 class="step-title">{{ $group->name }}</h3>
                    <p class="step-desc">{{ $group->description }}</p>
                    <div class="option-list">
                        @foreach($group->activeOptions as $option)
                            <div wire:key="option-{{ $group->id }}-{{ $option->id }}"
                                wire:click="selectOption({{ $group->id }}, {{ $option->id }})"
                                class="option-card {{ ($this->selections[$group->id] ?? null) == $option->id ? 'selected' : '' }}">
                                @if($this->sceneUrl)
                                    {{-- drawn from the 3D scene with this choice (and the current colour) --}}
                                    <img src="{{ $option->image_url ?: 'data:image/gif;base64,R0lGODlhAQABAAAAACw=' }}" alt="{{ $option->name }}" class="option-image" style="width:96px;height:72px;background:#eef2f7;"
                                        data-quote-3d-thumb="{{ json_encode($this->sceneStateWith($group, $option)) }}"
                                        data-quote-3d-focus="{{ json_encode($this->focusParts($group)) }}">
                                @elseif($option->image)
                                    <img src="{{ $option->image_url }}" alt="{{ $option->name }}" class="option-image">
                                @elseif($option->color_code)
                                    <div class="option-color" style="background-color:{{ $option->color_code }};"></div>
                                @else
                                    <div class="option-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:24px;height:24px;color:var(--slate-400);">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="option-info">
                                    <div class="option-name">{{ $option->name }}</div>
                                    @if($option->description)
                                        <div class="option-desc">{{ $option->description }}</div>
                                    @endif
                                </div>
                                @if($this->optionPrice($option) > 0)
                                    <span class="option-price">+€{{ number_format($this->optionPrice($option), 0, ',', '.') }}</span>
                                @endif
                                <div class="option-check">
                                    @if(($this->selections[$group->id] ?? null) == $option->id)
                                        <svg viewBox="0 0 20 20" fill="currentColor" style="width:12px;height:12px;color:#fff;">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </div>
                            @include('livewire.partials.sub-option-picker')
                        @endforeach
                    </div>
                    @endif

                {{-- Overview --}}
                @elseif($currentStep == $this->overviewStep())
                    <h3 class="step-title">{{ __('frontend.quote_builder.overview_title') }}</h3>
                    <p class="step-desc">{{ __('frontend.quote_builder.overview_desc') }}</p>

                    <div>
                        @foreach($this->summaryItems as $item)
                        <div class="overview-item">
                            <div class="overview-item-left">
                                @if($item['image'] ?? null)
                                    <img src="{{ $item['image'] }}" alt="" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                                @elseif($item['color_code'] ?? null)
                                    <div style="width:40px;height:40px;border-radius:8px;border:1px solid var(--slate-200);background-color:{{ $item['color_code'] }};"></div>
                                @else
                                    <div style="width:40px;height:40px;border-radius:8px;background:var(--slate-200);display:flex;align-items:center;justify-content:center;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:20px;height:20px;color:var(--slate-400);">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <div class="overview-item-label">{{ $item['label'] }}</div>
                                    <div class="overview-item-value">{{ $item['value'] }}</div>
                                </div>
                            </div>
                            @if($item['area'] ?? null)
                                <span class="overview-item-area">{{ $item['area'] }}</span>
                            @elseif($item['price'] ?? null)
                                <span class="overview-item-price">+€{{ number_format($item['price'], 0, ',', '.') }}</span>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- Price Summary --}}
                    <div class="price-summary">
                        <div class="price-row">
                            <span class="price-label">{{ __('frontend.quote_builder.base_price') }}</span>
                            <span>€{{ number_format($this->basePrice, 0, ',', '.') }}</span>
                        </div>
                        @if($this->optionsAdjustment > 0)
                        <div class="price-row">
                            <span class="price-label">{{ __('frontend.quote_builder.options') }}</span>
                            <span>+€{{ number_format($this->optionsAdjustment, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="price-row">
                            <span class="price-label">{{ __('frontend.quote_builder.subtotal') }}</span>
                            <span>€{{ number_format($this->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="price-row">
                            <span class="price-label">{{ __('frontend.quote_builder.vat') }}</span>
                            <span>€{{ number_format($this->vat, 0, ',', '.') }}</span>
                        </div>
                        <div class="price-row-total">
                            <span>{{ __('frontend.quote_builder.total') }}</span>
                            <span>€{{ number_format($this->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                {{-- Step 11: Contact Details --}}
                @elseif($currentStep == $totalSteps)
                    <h3 class="step-title">{{ __('frontend.quote_builder.contact_title') }}</h3>
                    <p class="step-desc">{{ __('frontend.quote_builder.contact_desc') }}</p>

                    <form wire:submit="submit">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.name') }} *</label>
                                <input type="text" wire:model="name" placeholder="{{ __('frontend.quote_builder.placeholder_name') }}" class="form-input">
                                @error('name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.company') }}</label>
                                <input type="text" wire:model="company" placeholder="{{ __('frontend.quote_builder.placeholder_company') }}" class="form-input">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.email') }} *</label>
                                <input type="email" wire:model="email" placeholder="{{ __('frontend.quote_builder.placeholder_email') }}" class="form-input">
                                @error('email') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.phone') }} *</label>
                                <input type="tel" wire:model="phone" placeholder="{{ __('frontend.quote_builder.placeholder_phone') }}" class="form-input">
                                @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">{{ __('frontend.quote_builder.address') }} *</label>
                            <input type="text" wire:model="address" placeholder="{{ __('frontend.quote_builder.placeholder_address') }}" class="form-input">
                            @error('address') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.city') }} *</label>
                                <input type="text" wire:model="city" placeholder="{{ __('frontend.quote_builder.placeholder_city') }}" class="form-input">
                                @error('city') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.postal_code') }}</label>
                                <input type="text" wire:model="postalCode" placeholder="{{ __('frontend.quote_builder.placeholder_postal') }}" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('frontend.quote_builder.country') }}</label>
                                <select wire:model="country" class="form-select">
                                    <option value="NL">{{ __('frontend.quote_builder.country_nl') }}</option>
                                    <option value="BE">{{ __('frontend.quote_builder.country_be') }}</option>
                                    <option value="DE">{{ __('frontend.quote_builder.country_de') }}</option>
                                    <option value="FR">{{ __('frontend.quote_builder.country_fr') }}</option>
                                    <option value="UK">{{ __('frontend.quote_builder.country_uk') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">{{ __('frontend.quote_builder.language') }}</label>
                            <select wire:model="language" class="form-select">
                                <option value="nl">{{ __('frontend.quote_builder.language_nl') }}</option>
                                <option value="en">{{ __('frontend.quote_builder.language_en') }}</option>
                                <option value="de">{{ __('frontend.quote_builder.language_de') }}</option>
                                <option value="fr">{{ __('frontend.quote_builder.language_fr') }}</option>
                            </select>
                            <p class="form-help">{{ __('frontend.quote_builder.language_hint') }}</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">{{ __('frontend.quote_builder.contact_method') }}</label>
                            <div class="contact-method-group">
                                <label class="contact-method-option {{ $contactMethod == 'email' ? 'active' : '' }}">
                                    <input type="radio" wire:model="contactMethod" value="email"> {{ __('frontend.quote_builder.method_email') }}
                                </label>
                                <label class="contact-method-option {{ $contactMethod == 'phone' ? 'active' : '' }}">
                                    <input type="radio" wire:model="contactMethod" value="phone"> {{ __('frontend.quote_builder.method_phone') }}
                                </label>
                                <label class="contact-method-option {{ $contactMethod == 'both' ? 'active' : '' }}">
                                    <input type="radio" wire:model="contactMethod" value="both"> {{ __('frontend.quote_builder.method_both') }}
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">{{ __('frontend.quote_builder.notes') }}</label>
                            <textarea wire:model="notes" rows="3" placeholder="{{ __('frontend.quote_builder.placeholder_notes') }}" class="form-textarea"></textarea>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Footer Navigation --}}
            <div class="step-footer">
                <div class="step-footer-inner">
                    <button wire:click="prevStep" {{ $currentStep == 1 ? 'disabled' : '' }} class="btn-nav">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:16px;height:16px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        {{ __('frontend.quote_builder.btn_previous') }}
                    </button>

                    @if($currentStep == $totalSteps)
                        <button wire:click="submit" class="btn-nav primary">
                            {{ __('frontend.quote_builder.btn_submit') }}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:16px;height:16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    @else
                        <button wire:click="nextStep" class="btn-nav primary">
                            {{ __('frontend.quote_builder.btn_next') }}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:16px;height:16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Right Sidebar --}}
    <div class="config-col-side {{ $showMobileOverview ? '' : 'hide-mobile' }}">
        <div style="display:flex;flex-direction:column;gap:16px;">

            @if($this->sceneUrl)
            {{-- Veranda Preview (3D scene: parts follow the choices) --}}
            <div class="veranda-preview-card" data-quote-3d="{{ $this->sceneUrl }}">
                <div class="veranda-preview-container" wire:ignore>
                    {{-- the 2D layers ignore the mouse; the 3D scene is rotated and zoomed with it --}}
                    <div data-quote-3d-canvas class="veranda-preview-layer" style="touch-action:none;pointer-events:auto;cursor:grab;"></div>
                    <button type="button" data-quote-3d-fullscreen title="{{ __('frontend.quote_builder.preview_3d_fullscreen') }}" aria-label="{{ __('frontend.quote_builder.preview_3d_fullscreen') }}"
                        style="position:absolute;top:10px;right:10px;z-index:5;width:34px;height:34px;border:0;border-radius:8px;background:rgba(255,255,255,.9);box-shadow:0 1px 4px rgba(0,0,0,.15);display:flex;align-items:center;justify-content:center;cursor:pointer;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--slate-700);"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                    </button>
                    <style>.veranda-preview-container:fullscreen { aspect-ratio: auto; }</style>
                    <div data-quote-3d-loading data-error="{{ __('frontend.quote_builder.preview_3d_error') }}" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:13px;color:var(--slate-500);">{{ __('frontend.quote_builder.preview_3d_loading') }}</div>
                </div>
                <div data-quote-3d-state data-state="{{ json_encode($this->sceneState) }}" hidden></div>
                <div class="veranda-preview-label">
                    <span>{{ $this->width }}m × {{ $this->depth }}m · {{ __('frontend.quote_builder.preview_3d_hint') }}</span>
                    <span>{{ $this->area }} m²</span>
                </div>
            </div>
            @else
            {{-- Veranda Preview (Composited Image) --}}
            <div class="veranda-preview-card hide-mobile">
                <div class="veranda-preview-container">
                    <img src="{{ $this->baseImageUrl }}" alt="Veranda Base" class="veranda-preview-layer veranda-base">
                    @foreach($this->overlayImages as $overlay)
                        @if(isset($overlay['color']))
                            <div class="veranda-preview-layer veranda-colour-overlay" style="background:{{ $overlay['color'] }};opacity:0.15;mix-blend-mode:multiply;"></div>
                        @elseif(isset($overlay['path']))
                            <img src="{{ asset($overlay['path']) }}" alt="" class="veranda-preview-layer veranda-option-overlay" loading="lazy">
                        @endif
                    @endforeach
                </div>
                <div class="veranda-preview-label">
                    <span>{{ $this->width }}m × {{ $this->depth }}m</span>
                    <span>{{ $this->area }} m²</span>
                </div>
            </div>
            @endif

            {{-- Desktop Price Card --}}
            <div class="sidebar-card hide-mobile">
                <div class="sidebar-card-body">
                    <div class="sidebar-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:20px;height:20px;color:var(--slate-900);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3>{{ __('frontend.quote_builder.your_configuration') }}</h3>
                    </div>

                    <div class="sidebar-row">
                        <span class="sidebar-label">{{ __('frontend.quote_builder.dimensions_label') }}</span>
                        <span class="sidebar-value">{{ $this->width }}m × {{ $this->depth }}m</span>
                    </div>
                    <div class="sidebar-row">
                        <span class="sidebar-label">{{ __('frontend.quote_builder.area') }}</span>
                        <span class="sidebar-value">{{ $this->area }} m²</span>
                    </div>

                    <hr class="sidebar-divider">

                    @foreach($this->summaryItems as $item)
                        @if(!($item['is_dimensions'] ?? false))
                        <div class="sidebar-row">
                            <span class="sidebar-label">{{ $item['label'] }}</span>
                            <span class="sidebar-value">
                                {{ $item['value'] }}
                                @if($item['price'] ?? null)
                                    <span style="color:var(--slate-400);font-size:12px;">(+€{{ number_format($item['price'], 0, ',', '.') }})</span>
                                @endif
                            </span>
                        </div>
                        @endif
                    @endforeach

                    <hr class="sidebar-divider">

                    <div class="sidebar-row">
                        <span class="sidebar-label">{{ __('frontend.quote_builder.base_price') }}</span>
                        <span class="sidebar-value">€{{ number_format($this->basePrice, 0, ',', '.') }}</span>
                    </div>
                    @if($this->optionsAdjustment > 0)
                    <div class="sidebar-row">
                        <span class="sidebar-label">{{ __('frontend.quote_builder.options') }}</span>
                        <span class="sidebar-value">+€{{ number_format($this->optionsAdjustment, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="sidebar-row">
                        <span class="sidebar-label">{{ __('frontend.quote_builder.subtotal') }}</span>
                        <span class="sidebar-value">€{{ number_format($this->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="sidebar-row">
                        <span class="sidebar-label">{{ __('frontend.quote_builder.vat') }}</span>
                        <span class="sidebar-value">€{{ number_format($this->vat, 0, ',', '.') }}</span>
                    </div>

                    <div class="sidebar-total-row">
                        <span class="total-label">{{ __('frontend.quote_builder.total') }}</span>
                        <span class="total-value">€{{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                    <p class="sidebar-vat-note">{{ __('frontend.quote_builder.incl_vat_valid') }}</p>

                    {{-- Pricing Table Button --}}
                    <button wire:click="togglePricingTable"
                        style="width:100%;margin-top:12px;padding:10px;font-size:13px;font-weight:600;border-radius:12px;border:1px solid var(--slate-200);background:#fff;color:var(--slate-700);cursor:pointer;font-family:inherit;transition:all 0.15s ease;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:16px;height:16px;display:inline;vertical-align:middle;margin-right:6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        {{ $showPricingTable ? __('frontend.quote_builder.close_pricing') : __('frontend.quote_builder.view_full_pricing') }}
                    </button>
                </div>
            </div>

            {{-- Mobile Overview Panel --}}
            @if($showMobileOverview)
            <div class="mobile-overview">
                <div class="sidebar-card">
                    <div class="sidebar-card-body">
                        <h3 class="sidebar-title" style="margin-bottom:16px;">
                            <span style="font-size:14px;font-weight:700;color:var(--slate-900);">{{ __('frontend.quote_builder.your_configuration') }}</span>
                        </h3>

                        <div>
                            @foreach($this->summaryItems as $item)
                            <div class="sidebar-row" style="margin-bottom:10px;">
                                <span class="sidebar-label">{{ $item['label'] }}</span>
                                <span class="sidebar-value">
                                    {{ $item['value'] }}
                                    @if($item['area'] ?? null) · {{ $item['area'] }} @endif
                                    @if($item['price'] ?? null) <span style="color:var(--slate-400);font-size:12px;">(+€{{ number_format($item['price'], 0, ',', '.') }})</span> @endif
                                </span>
                            </div>
                            @endforeach
                        </div>

                        <div class="sidebar-total-row">
                            <span class="total-label">{{ __('frontend.quote_builder.total') }}</span>
                            <span class="total-value">€{{ number_format($this->total, 0, ',', '.') }}</span>
                        </div>
                        <p class="sidebar-vat-note">{{ __('frontend.quote_builder.incl_vat_valid') }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Pricing Table Modal --}}
    @if($showPricingTable)
    <div style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;padding:16px;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.5);" wire:click="togglePricingTable"></div>
        <div style="position:relative;background:#fff;border-radius:16px;max-width:900px;width:100%;max-height:85vh;overflow-y:auto;box-shadow:0 25px 60px rgba(0,0,0,0.3);">
            {{-- Modal Header --}}
            <div style="position:sticky;top:0;background:#fff;padding:20px 24px;border-bottom:1px solid var(--slate-200);display:flex;align-items:center;justify-content:space-between;z-index:10;border-radius:16px 16px 0 0;">
                <div>
                    <h2 style="font-size:18px;font-weight:700;color:var(--slate-900);margin:0;">{{ __('frontend.quote_builder.pricing_title') }}</h2>
                    <p style="font-size:13px;color:var(--slate-500);margin:4px 0 0;">{{ __('frontend.quote_builder.pricing_subtitle') }}</p>
                </div>
                <button wire:click="togglePricingTable"
                    style="width:36px;height:36px;border-radius:50%;border:1px solid var(--slate-200);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:18px;height:18px;color:var(--slate-500);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Base Price by Dimensions --}}
            <div style="padding:20px 24px;border-bottom:1px solid var(--slate-100);">
                <h3 style="font-size:14px;font-weight:700;color:var(--slate-900);margin:0 0 12px;">{{ __('frontend.quote_builder.pricing_base_dims') }}</h3>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:var(--slate-50);">
                                <th style="padding:8px 12px;text-align:left;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_width') }}</th>
                                <th style="padding:8px 12px;text-align:left;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_depth') }}</th>
                                <th style="padding:8px 12px;text-align:right;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_base_price') }}</th>
                                <th style="padding:8px 12px;text-align:right;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_per_m2') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($this->pricingTiers as $tier)
                            <tr style="border-bottom:1px solid var(--slate-100);">
                                <td style="padding:8px 12px;color:var(--slate-700);">{{ $tier['min_width'] }}–{{ $tier['max_width'] }}m</td>
                                <td style="padding:8px 12px;color:var(--slate-700);">{{ $tier['min_depth'] }}–{{ $tier['max_depth'] }}m</td>
                                <td style="padding:8px 12px;text-align:right;font-weight:600;color:var(--slate-900);">€{{ number_format($tier['base_price'], 0, ',', '.') }}</td>
                                <td style="padding:8px 12px;text-align:right;color:var(--slate-600);">{{ $tier['price_per_m2'] > 0 ? '€' . number_format($tier['price_per_m2'], 0, ',', '.') : '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Option Groups Pricing --}}
            @foreach($this->pricingTableData as $section)
            <div style="padding:20px 24px;{{ !$loop->last ? 'border-bottom:1px solid var(--slate-100);' : '' }}">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <h3 style="font-size:14px;font-weight:700;color:var(--slate-900);margin:0;">{{ $section['group']['name'] }}</h3>
                    <span style="font-size:11px;color:var(--slate-400);background:var(--slate-100);padding:2px 8px;border-radius:9999px;">
                        {{ __('frontend.quote_builder.step_label') }} {{ $section['group']['step_number'] }}
                    </span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:var(--slate-50);">
                                <th style="padding:8px 12px;text-align:left;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);width:50px;">{{ __('frontend.quote_builder.col_image') }}</th>
                                <th style="padding:8px 12px;text-align:left;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_option') }}</th>
                                <th style="padding:8px 12px;text-align:left;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_description') }}</th>
                                <th style="padding:8px 12px;text-align:right;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);">{{ __('frontend.quote_builder.col_price_adjustment') }}</th>
                                <th style="padding:8px 12px;text-align:center;font-weight:600;color:var(--slate-700);border-bottom:2px solid var(--slate-200);width:60px;">{{ __('frontend.quote_builder.col_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($section['options'] as $opt)
                            <tr style="border-bottom:1px solid var(--slate-100);{{ $opt['is_selected'] ? 'background:rgba(15,23,42,0.03);' : '' }}">
                                <td style="padding:8px 12px;">
                                    @if($opt['image'])
                                        <img src="{{ $opt['image'] }}" alt="" style="width:36px;height:36px;border-radius:6px;object-fit:cover;">
                                    @elseif($opt['color_code'])
                                        <div style="width:36px;height:36px;border-radius:6px;background:{{ $opt['color_code'] }};border:1px solid var(--slate-200);"></div>
                                    @else
                                        <div style="width:36px;height:36px;border-radius:6px;background:var(--slate-100);"></div>
                                    @endif
                                </td>
                                <td style="padding:8px 12px;font-weight:600;color:var(--slate-900);">{{ $opt['name'] }}</td>
                                <td style="padding:8px 12px;color:var(--slate-500);">{{ $opt['description'] ?? '—' }}</td>
                                <td style="padding:8px 12px;text-align:right;font-weight:600;color:{{ $opt['price_adjustment'] > 0 ? 'var(--slate-900)' : 'var(--slate-400)' }};">
                                    {{ $opt['price_adjustment'] > 0 ? '+€' . number_format($opt['price_adjustment'], 0, ',', '.') : __('frontend.quote_builder.included') }}
                                </td>
                                <td style="padding:8px 12px;text-align:center;">
                                    @if($opt['is_selected'])
                                        <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;background:var(--slate-900);">
                                            <svg viewBox="0 0 20 20" fill="currentColor" style="width:12px;height:12px;color:#fff;">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                    @elseif($opt['is_default'])
                                        <span style="font-size:11px;color:var(--slate-400);">{{ __('frontend.quote_builder.default_option') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach

            {{-- Summary --}}
            <div style="padding:20px 24px;background:var(--slate-50);border-radius:0 0 16px 16px;">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div>
                        <div style="font-size:14px;font-weight:700;color:var(--slate-900);">{{ __('frontend.quote_builder.current_total') }}</div>
                        <div style="font-size:12px;color:var(--slate-500);">{{ $this->width }}m × {{ $this->depth }}m = {{ $this->area }} m²</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:24px;font-weight:800;color:var(--slate-900);">€{{ number_format($this->total, 0, ',', '.') }}</div>
                        <div style="font-size:12px;color:var(--slate-500);">{{ __('frontend.quote_builder.incl_vat') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
