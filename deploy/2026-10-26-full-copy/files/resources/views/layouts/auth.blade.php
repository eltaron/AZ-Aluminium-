<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'AZ Aluminium | Precision & Architectural Elegance')</title>
    <meta name="description" content="Premium Aluminium and Glass solutions. Precision engineering for doors, windows, and facades." />
    <meta name="keywords" content="Aluminium, Windows, Doors, Glass, Construction, Architecture, Netherlands" />
    <meta name="author" content="AZ Aluminium" />
    <meta property="og:title" content="AZ Aluminium - Integrated Solutions" />
    <meta property="og:description" content="Discover our architectural aluminium projects and products." />
    <meta property="og:image" content="{{ asset('front/images/og-image.jpg') }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <link rel="icon" type="image/png" href="{{ asset('front/images/favicon.png') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('front/css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/auth.css') }}" />
    @if(in_array(app()->getLocale(), ['ar']))
    <link rel="stylesheet" href="{{ asset('front/css/rtl.css') }}" />
    @endif
    @include('layouts.partials.pwa-head')
    @stack('styles')
</head>
<body>
    <div id="az-loader">
        <div class="az-loader-logo"><img src="{{ asset('front/images/logo.png') }}" alt="AZ Aluminium"></div>
        <div class="az-loader-text">AZ Aluminium</div>
        <div class="az-loader-dots"><span></span><span></span><span></span></div>
    </div>
    <script>window.addEventListener('load',function(){var l=document.getElementById('az-loader');if(l){setTimeout(function(){l.classList.add('hide');},200);}});</script>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    function waitForLoader(callback) {
        var loader = document.getElementById('az-loader');
        if (loader && !loader.classList.contains('hide')) {
            var observer = new MutationObserver(function() {
                if (loader.classList.contains('hide')) {
                    observer.disconnect();
                    setTimeout(callback, 100);
                }
            });
            observer.observe(loader, { attributes: true, attributeFilter: ['class'] });
            setTimeout(function() { observer.disconnect(); callback(); }, 8000);
        } else {
            callback();
        }
    }
    </script>

    @if (session('success'))
    <script>waitForLoader(function(){ Swal.fire({ icon: 'success', title: '{!! session('success') !!}', timer: 3000, showConfirmButton: false }); });</script>
    @endif
    @if (session('error'))
    <script>waitForLoader(function(){ Swal.fire({ icon: 'error', title: '{!! session('error') !!}', timer: 5000, showConfirmButton: false }); });</script>
    @endif
    @if (session('info'))
    <script>waitForLoader(function(){ Swal.fire({ icon: 'info', title: '{!! session('info') !!}', timer: 3000, showConfirmButton: false }); });</script>
    @endif
    @if (session('warning'))
    <script>waitForLoader(function(){ Swal.fire({ icon: 'warning', title: '{!! session('warning') !!}', timer: 4000, showConfirmButton: false }); });</script>
    @endif

    @include('layouts.partials.pwa-scripts')
    @stack('scripts')
</body>
</html>