{{-- PWA: manifest, theme and install metadata --}}
<link rel="manifest" href="{{ asset('manifest.json') }}" />
<meta name="theme-color" content="#1b405e" />
<meta name="application-name" content="AZ Aluminium" />
<meta name="mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-status-bar-style" content="default" />
<meta name="apple-mobile-web-app-title" content="AZ Aluminium" />
<link rel="apple-touch-icon" href="{{ asset('front/images/pwa/apple-touch-icon.png') }}" />
@php
    // Only generic guest pages may be stored for offline use by the service worker.
    $pwaCacheable = !Auth::check()
        && !session('customer_id')
        && !session()->hasAny(['success', 'error', 'info', 'warning', 'status'])
        && !session()->hasOldInput()
        && !(isset($errors) && $errors->any());
@endphp
@if ($pwaCacheable)
<meta name="pwa-cache" content="public" />
@endif
