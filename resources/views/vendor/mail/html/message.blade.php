<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
{{ \App\Support\EmailBranding::siteName() }}
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
@php
$footerText = \App\Support\EmailBranding::footerText();
$site = \App\Support\EmailBranding::siteName();
$mailAddress = \App\Support\EmailBranding::contactEmail();
$phone = \App\Support\EmailBranding::contactPhone();
@endphp
{!! $footerText !!}

{{ $site }}
{{ $mailAddress }} &middot; {{ $phone }}

&copy; {{ date('Y') }} {{ $site }}. {{ __('email.common.rights') }}
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
