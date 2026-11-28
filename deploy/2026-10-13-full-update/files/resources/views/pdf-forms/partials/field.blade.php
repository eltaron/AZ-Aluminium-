@php
    $label = $field->labelFor($locale ?? app()->getLocale());
    $fieldData = $data[$field->key] ?? null;
    $value = $fieldData ?? ($field->default_value ?? '');
    $options = $field->options ?? [];
    $multiple = $field->is_multiple || count($options) > 1;
    $name = 'form_data[' . $field->key . ']';
    $arrayName = $name . '[]';
    $conditional = $field->isConditional();
    $revealed = true;

    if ($conditional) {
        $parentValue = $data[$field->depends_on['key']] ?? null;
        $expected = $field->dependsValue();
        $revealed = ($expected === '*')
            ? !\App\Models\FormField::valueEmpty($parentValue)
            : \App\Models\FormField::valueMatches($parentValue, $expected);
    }

    $placeholder = $field->placeholder;
    if (is_string($placeholder) && \Illuminate\Support\Str::startsWith($placeholder, ['frontend.', 'admin.'])) {
        $placeholder = __($placeholder);
    }

    $helper = $field->helper;
    if (is_string($helper) && \Illuminate\Support\Str::startsWith($helper, ['frontend.', 'admin.'])) {
        $helper = __($helper);
    }
@endphp

<div class="d-field @if($conditional && !$revealed) d-hidden @endif"
     @if($conditional)
        data-depends-key="{{ $field->depends_on['key'] }}"
        data-depends-value="{{ $field->dependsValue() }}"
     @endif
     data-field-key="{{ $field->key }}">

    @switch($field->field_type)
        @case('section')
            <h3 class="d-section-title">{{ $label }}</h3>
            <div class="d-section-body">
                @foreach($field->children as $child)
                    @include('pdf-forms.partials.field', ['field' => $child])
                @endforeach
            </div>
            @break

        @case('heading')
            <h4 class="d-heading">{{ $label }}</h4>
            @break

        @case('textarea')
            <label class="d-label" for="f_{{ $field->key }}">{{ $label }}</label>
            <textarea id="f_{{ $field->key }}" name="{{ $name }}"
                      rows="{{ $field->attributes['rows'] ?? 3 }}"
                      @if($placeholder) placeholder="{{ $placeholder }}" @endif
                      @if($readOnly) readonly @endif>{{ e($value) }}</textarea>
            @break

        @case('radio')
            <span class="d-label">{{ $label }}</span>
            <div class="d-options">
                @foreach($options as $opt)
                    <label class="d-option">
                        <input type="radio" name="{{ $name }}" value="{{ $opt['value'] }}"
                               {{ \App\Models\FormField::valueMatches($value, $opt['value']) ? 'checked' : '' }}
                               @if($readOnly) disabled @endif>
                        @include('pdf-forms.partials.option-media', ['opt' => $opt])
                        @if(!empty($opt['swatch'])) <span class="swatch swatch-{{ $opt['swatch'] }}"></span> @endif
                        {{ $field->optionLabel($opt, $locale ?? null) }}
                        @if(!empty($opt['sub'])) <small class="d-sub">{{ $opt['sub'] }}</small> @endif
                        @if(!empty($opt['arrow'])) <span class="d-arrow">{{ $opt['arrow'] }}</span> @endif
                    </label>
                @endforeach
            </div>
            @break

        @case('select')
            <label class="d-label" for="f_{{ $field->key }}">{{ $label }}</label>
            @php $withMedia = collect($options)->contains(fn ($o) => \App\Models\FormField::optionImageUrl($o) || ! empty($o['icon'])); @endphp
            <div class="d-select-wrap">
                @if($withMedia)<span class="d-select-media" aria-hidden="true"></span>@endif
                <select id="f_{{ $field->key }}" name="{{ $name }}" @if($readOnly) disabled @endif @if($withMedia) data-media-select @endif>
                    <option value="">{{ $placeholder ?: '—' }}</option>
                    @foreach($options as $opt)
                        <option value="{{ $opt['value'] }}"
                                @if($img = \App\Models\FormField::optionImageUrl($opt)) data-image="{{ $img }}" @endif
                                @if(!empty($opt['icon'])) data-icon="{{ $opt['icon'] }}" @endif
                                {{ \App\Models\FormField::valueMatches($value, $opt['value']) ? 'selected' : '' }}>
                            {{ $field->optionLabel($opt, $locale ?? null) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @break

        @case('checkbox')
            <span class="d-label">{{ $label }}</span>
            @if(count($options))
                <div class="d-options">
                    @foreach($options as $opt)
                        <label class="d-option">
                            <input type="checkbox" name="{{ $arrayName }}" value="{{ $opt['value'] }}"
                                   {{ \App\Models\FormField::valueMatches($fieldData, $opt['value']) ? 'checked' : '' }}
                                   @if($readOnly) disabled @endif>
                            @include('pdf-forms.partials.option-media', ['opt' => $opt])
                            @if(!empty($opt['swatch'])) <span class="swatch swatch-{{ $opt['swatch'] }}"></span> @endif
                            {{ $field->optionLabel($opt, $locale ?? null) }}
                            @if(!empty($opt['sub'])) <small class="d-sub">{{ $opt['sub'] }}</small> @endif
                            @if(!empty($opt['arrow'])) <span class="d-arrow">{{ $opt['arrow'] }}</span> @endif
                        </label>
                    @endforeach
                </div>
            @else
                <label class="d-option">
                    <input type="checkbox" name="{{ $name }}" value="1"
                           {{ !\App\Models\FormField::valueEmpty($value) ? 'checked' : '' }}
                           @if($readOnly) disabled @endif>
                    {{ $label }}
                </label>
            @endif
            @break

        @case('photo')
            <span class="d-label">{{ $label }}</span>
            <div class="d-photos">
                @if($submission && $submission->getMedia('submission_photos')->count())
                    @foreach($submission->getMedia('submission_photos') as $media)
                        <div class="d-photo-item">
                            <img src="{{ $media->getUrl('thumb') }}" alt="" loading="lazy">
                            @if(!$readOnly)
                                <button type="button" class="d-photo-remove"
                                        data-url="{{ route('pdf-form.photo-destroy', ['submission' => $submission, 'media' => $media]) }}"
                                        title="{{ __('frontend.pdf_forms.common.remove') }}">&times;</button>
                            @endif
                        </div>
                    @endforeach
                @else
                    <span class="d-no-photos">{{ __('frontend.pdf_forms.common.no_photos') }}</span>
                @endif
            </div>
            @if(!$readOnly)
                <input type="file" name="photos[]" accept="image/*" multiple>
            @endif
            @break

        @default
            <label class="d-label" for="f_{{ $field->key }}">{{ $label }}</label>
            <div class="d-input-wrap">
                <input type="{{ $field->field_type === 'number' ? 'number' : ($field->field_type === 'date' ? 'date' : 'text') }}"
                       id="f_{{ $field->key }}"
                       name="{{ $name }}"
                       value="{{ e($value) }}"
                       @if($placeholder) placeholder="{{ $placeholder }}" @endif
                       @if($readOnly) readonly @endif
                       @if(!empty($field->attributes['min'])) min="{{ $field->attributes['min'] }}" @endif
                       @if(!empty($field->attributes['max'])) max="{{ $field->attributes['max'] }}" @endif
                       @if(!empty($field->attributes['step'])) step="{{ $field->attributes['step'] }}" @endif
                       @if($field->required) required @endif>
                @if($field->unit) <span class="d-unit">{{ $field->unit }}</span> @endif
            </div>
            @break
    @endswitch

    @if($field->children->count() && in_array($field->field_type, ['radio', 'checkbox', 'select', 'number', 'text', 'date', 'textarea']))
        <div class="d-sub-options">
            @foreach($field->children as $child)
                @include('pdf-forms.partials.field', ['field' => $child])
            @endforeach
        </div>
    @endif

    @if($helper)
        <small class="d-helper">{{ $helper }}</small>
    @endif
</div>
