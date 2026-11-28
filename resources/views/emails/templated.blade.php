<x-mail::message>
{!! $body !!}

@if(filled($button) && filled($url))
<x-mail::button :url="$url">
{{ $button }}
</x-mail::button>
@endif
</x-mail::message>
