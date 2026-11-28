{{-- picture or icon of a choice (set per choice in the admin form builder) --}}
@if($optImage = \App\Models\FormField::optionImageUrl($opt))
    <img class="d-opt-img" src="{{ $optImage }}" alt="" loading="lazy">
@elseif(!empty($opt['icon']))
    @if(str_contains($opt['icon'], 'fa-'))<i class="d-opt-icon {{ $opt['icon'] }}" aria-hidden="true"></i>@else<span class="d-opt-icon">{{ $opt['icon'] }}</span>@endif
@endif
