@if((($this->selections[$group->id] ?? null) == $option->id) && $option->activeSubOptions->isNotEmpty())
    <div class="sub-options" wire:key="sub-options-{{ $group->id }}-{{ $option->id }}">
        <div class="sub-options-title">{{ __('frontend.quote_builder.choose_sub_option') }}</div>
        <div class="sub-options-list">
            @foreach($option->activeSubOptions as $sub)
                <button type="button" wire:click="selectSubOption({{ $group->id }}, {{ $sub->id }})"
                    class="sub-option {{ ($this->subSelections[$group->id] ?? null) == $sub->id ? 'selected' : '' }}"
                    @if($sub->description) title="{{ $sub->description }}" @endif>
                    @if($this->sceneUrl)
                        {{-- drawn from the 3D scene with this sub-option --}}
                        <img src="{{ $sub->image_url ?: 'data:image/gif;base64,R0lGODlhAQABAAAAACw=' }}" alt="" class="sub-option-image" style="width:64px;height:48px;"
                            data-quote-3d-thumb="{{ json_encode($this->sceneStateWith($group, $option, $sub)) }}"
                            data-quote-3d-focus="{{ json_encode($this->focusParts($group)) }}">
                    @elseif($sub->image)
                        <img src="{{ $sub->image_url }}" alt="" class="sub-option-image">
                    @elseif($sub->color_code)
                        <span class="sub-option-swatch" style="background-color: {{ $sub->color_code }}"></span>
                    @endif
                    <span class="sub-option-text">
                        <span class="sub-option-name">{{ $sub->name }}</span>
                        @if($sub->description)
                            <span class="sub-option-desc">{{ $sub->description }}</span>
                        @endif
                    </span>
                    @if($showPrices && $this->optionPrice($sub) > 0)
                        <span class="sub-option-price">+€{{ number_format($this->optionPrice($sub), 0, ',', '.') }}</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>
@endif
