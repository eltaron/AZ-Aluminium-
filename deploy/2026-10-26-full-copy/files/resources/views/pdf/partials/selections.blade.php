@php $selections = collect($selections ?? []); @endphp
@if($selections->isNotEmpty())
<div class="config">
    <h2>{{ $heading ?? 'Configuration' }}</h2>
    @foreach($selections as $selection)
        <div class="config-item">
            <div class="sel-name">{{ $selection['group_name'] ?? '' }}@if(!empty($selection['option_name'])): {{ $selection['option_name'] }}@endif</div>
            @if(!empty($selection['description']))
                <div style="padding-left:14px;color:#666;font-size:11px;">{{ $selection['description'] }}</div>
            @endif
            @if(!empty($selection['sub_option_name']))
                <div style="padding-left:14px;color:#555;">» {{ $selection['sub_option_name'] }}</div>
            @endif
            @if(!empty($selection['specs']))
                <table class="specs">
                    @foreach($selection['specs'] as $spec)
                        @if(!empty($spec['label']) || !empty($spec['value']))
                        <tr>
                            <td style="width:45%;font-weight:bold;color:#555;">{{ $spec['label'] ?? '' }}</td>
                            <td>{{ $spec['value'] ?? '' }}</td>
                        </tr>
                        @endif
                    @endforeach
                </table>
            @endif
        </div>
    @endforeach
</div>
@endif
