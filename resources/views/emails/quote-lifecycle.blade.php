@component('mail::message')
# {{ __('email.quote_lifecycle.hello') }}

@if($stage === 'active')
{{ __('email.quote_lifecycle.active_intro') }}

{{ __('email.quote_lifecycle.active_desc', ['ref' => $quote->quote_number, 'date' => $quote->valid_until ? \Carbon\Carbon::parse($quote->valid_until)->format('d M Y') : '']) }}

**{{ __('email.quote_lifecycle.total') }}:** &euro;{{ number_format($quote->total, 2) }}

{{ __('email.quote_lifecycle.active_cta') }}

@component('mail::button', ['url' => $portalUrl])
{{ __('email.quote_lifecycle.review_approve') }}
@endcomponent

@elseif($stage === 'under_review')
{{ __('email.quote_lifecycle.under_review_intro') }}

**{{ __('email.quote_lifecycle.quote') }}:** {{ $quote->quote_number }}

{{ __('email.quote_lifecycle.under_review_desc') }}

@elseif($stage === 'in_execution')
{{ __('email.quote_lifecycle.in_execution_intro') }}

**{{ __('email.quote_lifecycle.quote') }}:** {{ $quote->quote_number }}

{{ __('email.quote_lifecycle.in_execution_desc') }}

@elseif($stage === 'completed')
{{ __('email.quote_lifecycle.completed_intro') }}

**{{ __('email.quote_lifecycle.quote') }}:** {{ $quote->quote_number }}
**{{ __('email.quote_lifecycle.total') }}:** &euro;{{ number_format($quote->total, 2) }}

{{ __('email.quote_lifecycle.completed_desc') }}

@component('mail::button', ['url' => $portalUrl])
{{ __('email.quote_lifecycle.view_order') }}
@endcomponent

@elseif($stage === 'rejected')
{{ __('email.quote_lifecycle.rejected_intro') }}

**{{ __('email.quote_lifecycle.quote') }}:** {{ $quote->quote_number }}

@if(!empty($message))
{{ $message }}
@endif

@if(!empty($alternatives))
**{{ __('email.quote_lifecycle.alternatives') }}**

{{ $alternatives }}
@endif

{{ __('email.quote_lifecycle.rejected_cta') }}

@component('mail::button', ['url' => $portalUrl])
{{ __('email.quote_lifecycle.contact_support') }}
@endcomponent
@endif

{{ __('email.common.thank_you') }}

<br>
{{ \App\Support\EmailBranding::siteName() }}
@endcomponent