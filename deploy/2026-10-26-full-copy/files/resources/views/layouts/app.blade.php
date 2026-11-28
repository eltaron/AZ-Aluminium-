<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @php
        $siteSettings = [
            'site_name' => App\Models\Setting::getLocale('general', 'site_name', 'AZ Aluminium'),
            'phone' => App\Models\Setting::get('general', 'site_phone', '+31 20 555 0100'),
            'email' => App\Models\Setting::get('general', 'site_email', 'info@azaluminium.com'),
            'address' => App\Models\Setting::getLocale('general', 'site_address', '123 Industrial Zone, Amman, Jordan 11190'),
            'working_hours' => App\Models\Setting::getLocale(
                'general',
                'working_hours',
                'Mon–Fri: 08:00–18:00, Sat: 09:00–15:00',
            ),
            'facebook' => App\Models\Setting::get('social', 'facebook', '#'),
            'instagram' => App\Models\Setting::get('social', 'instagram', '#'),
            'linkedin' => App\Models\Setting::get('social', 'linkedin', '#'),
            'youtube' => App\Models\Setting::get('social', 'youtube', '#'),
        ];
    @endphp
    <title>@yield('title', $siteSettings['site_name'] . ' | Precision & Architectural Elegance')</title>
    <meta name="description" content="@yield('meta_description', 'Premium Aluminium and Glass solutions. Precision engineering for doors, windows, and facades.')" />
    <meta name="keywords" content="@yield('meta_keywords', 'Aluminium, Windows, Doors, Glass, Construction, Architecture')" />
    <meta name="author" content="{{ $siteSettings['site_name'] }}" />
    <meta property="og:title" content="@yield('og_title', $siteSettings['site_name'] . ' | Precision & Architectural Elegance')" />
    <meta property="og:description" content="@yield('og_description', 'Premium Aluminium and Glass solutions. Precision engineering for doors, windows, and facades.')" />
    <meta property="og:image" content="@yield('og_image', asset('front/images/og-image.jpg'))" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <link rel="icon" type="image/png" href="{{ asset('front/images/favicon.png') }}" />

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('front/css/app.css') }}" />
    @if (in_array(app()->getLocale(), ['ar']))
        <link rel="stylesheet" href="{{ asset('front/css/rtl.css') }}" />
    @endif
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @livewireStyles
    @include('layouts.partials.pwa-head')
    @stack('styles')
</head>

<body>
    <div id="az-loader">
        <div class="az-loader-logo"><img src="{{ asset('front/images/logo.png') }}" alt="AZ Aluminium" /></div>
        <div class="az-loader-text">AZ ALUMINIUM</div>
        <div class="az-loader-dots"><span></span><span></span><span></span></div>
    </div>

    <header class="az-navbar navbar navbar-expand-lg sticky-top bg-white">
        <div class="container-fluid px-lg-5">
            <a class="navbar-brand az-brand" href="{{ route('home') }}">
                <img src="{{ asset('front/images/logo.png') }}" alt="AZ Aluminium Logo" height="55" />
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#sidebarMenu">
                <i class="fa-solid fa-bars-staggered" style="color:var(--primary-blue)"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav">
                    <li><a class="nav-link {{ request()->routeIs('products*') ? 'active' : '' }}"
                            href="{{ route('products') }}">{{ __('frontend.nav.products') }}</a></li>
                    {{-- <li><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}"
                            href="{{ route('gallery') }}">{{ __('frontend.nav.gallery') }}</a></li> --}}
                    <li><a class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}"
                            href="{{ route('projects') }}">{{ __('frontend.nav.projects') }}</a></li>
                    <li><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">{{ __('frontend.nav.about') }}</a></li>
                    <li><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">{{ __('frontend.nav.contact') }}</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="dropdown">
                        <a href="#" class="header-icon text-decoration-none dropdown-toggle"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            <i class="fa-solid fa-globe" title="{{ __('frontend.nav.menu') }}"></i>
                            <span class="d-none d-lg-inline small ms-1">{{ strtoupper(app()->getLocale()) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:160px;">
                            @php $locales = ['en' => 'English', 'ar' => 'العربية', 'nl' => 'Nederlands', 'de' => 'Deutsch', 'fr' => 'Français', 'tr' => 'Türkçe']; @endphp
                            @foreach ($locales as $code => $name)
                                <li><a class="dropdown-item {{ app()->getLocale() === $code ? 'active fw-bold' : '' }}"
                                        href="{{ route('switch-lang', $code) }}"><span
                                            class="me-2">{{ $code === 'en' ? '🇬🇧' : ($code === 'ar' ? '🇸🇦' : ($code === 'nl' ? '🇳🇱' : ($code === 'de' ? '🇩🇪' : ($code === 'fr' ? '🇫🇷' : '🇹🇷')))) }}</span>
                                        {{ $name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <i class="fa-solid fa-clock header-icon"></i>
                    <i class="fa-solid fa-phone header-icon"></i>
                    @if (Auth::check())
                        @php
                            $user = Auth::user();
                            if (
                                $user->hasRole('super-admin') ||
                                $user->hasRole('admin') ||
                                $user->hasRole('manager') ||
                                $user->hasRole('staff')
                            ) {
                                $dashboardUrl = '/admin';
                                $dashboardLabel = __('frontend.nav.dashboard');
                                $dashboardIcon = 'fa-solid fa-gauge-high';
                            } elseif ($user->hasRole('technician')) {
                                $dashboardUrl = route('technician.dashboard');
                                $dashboardLabel = __('frontend.nav.dashboard');
                                $dashboardIcon = 'fa-solid fa-hard-hat';
                            } elseif ($user->hasRole('vendor')) {
                                $dashboardUrl = route('vendor.dashboard');
                                $dashboardLabel = __('frontend.nav.dashboard');
                                $dashboardIcon = 'fa-solid fa-truck';
                            } else {
                                $dashboardUrl = route('customer.dashboard');
                                $dashboardLabel = __('frontend.nav.dashboard');
                                $dashboardIcon = 'fa-solid fa-border-all';
                            }
                        @endphp
                        <a href="{{ $dashboardUrl }}" class="btn btn-login ms-3"><i class="{{ $dashboardIcon }}"></i>
                            {{ $dashboardLabel }}</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login ms-3"><i
                                class="fa-solid fa-right-to-bracket"></i> {{ __('frontend.nav.login') }}</a>
                    @endif
                    <a href="{{ route('quote') }}" class="btn btn-quote ms-3">{{ __('frontend.nav.quote') }}</a>
                </div>
            </div>
        </div>
    </header>

    <div class="offcanvas {{ in_array(app()->getLocale(), ['ar']) ? 'offcanvas-end' : 'offcanvas-start' }}"
        id="sidebarMenu">
        <div class="offcanvas-header pt-4">
            <h5 class="text-white px-3 mb-0">{{ __('frontend.nav.menu') }}</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body px-4">
            <a class="nav-link" href="{{ route('products') }}">{{ __('frontend.nav.products') }}</a>
            {{-- <a class="nav-link" href="{{ route('gallery') }}">{{ __('frontend.nav.gallery') }}</a> --}}
            <a class="nav-link" href="{{ route('projects') }}">{{ __('frontend.nav.projects') }}</a>
            <a class="nav-link" href="{{ route('about') }}">{{ __('frontend.nav.about') }}</a>
            <a class="nav-link" href="{{ route('contact') }}">{{ __('frontend.nav.contact') }}</a>
            <a href="{{ route('quote') }}" class="btn btn-quote w-100 mt-4">{{ __('frontend.nav.quote') }}</a>
            @if (Auth::check())
                @php
                    $mobileUser = Auth::user();
                    if (
                        $mobileUser->hasRole('super-admin') ||
                        $mobileUser->hasRole('admin') ||
                        $mobileUser->hasRole('manager') ||
                        $mobileUser->hasRole('staff')
                    ) {
                        $mobileDashboardUrl = '/admin';
                    } elseif ($mobileUser->hasRole('technician')) {
                        $mobileDashboardUrl = route('technician.dashboard');
                    } elseif ($mobileUser->hasRole('vendor')) {
                        $mobileDashboardUrl = route('vendor.dashboard');
                    } else {
                        $mobileDashboardUrl = route('customer.dashboard');
                    }
                @endphp
                <a href="{{ $mobileDashboardUrl }}" class="btn btn-login w-100 mt-3"><i
                        class="fa-solid fa-gauge-high me-2"></i>{{ __('frontend.nav.dashboard') }}</a>
                <a href="{{ route('logout') }}" class="btn btn-login w-100 mt-2"
                    onclick="event.preventDefault();document.getElementById('logout-form-mobile').submit();"><i
                        class="fa-solid fa-right-from-bracket me-2"></i>{{ __('frontend.nav.logout') }}</a>
                <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf</form>
            @else
                <a href="{{ route('login') }}" class="btn btn-login w-100 mt-3"><i
                        class="fa-solid fa-right-to-bracket me-2"></i>{{ __('frontend.nav.login') }}</a>
                <a href="{{ route('register') }}" class="btn btn-register w-100 mt-2"><i
                        class="fa-solid fa-user-plus me-2"></i>{{ __('frontend.nav.register') }}</a>
            @endif
            <div class="mt-3 d-flex flex-wrap gap-2">
                @foreach (['en' => 'English', 'ar' => 'العربية', 'nl' => 'NL', 'de' => 'DE', 'fr' => 'FR', 'tr' => 'TR'] as $code => $label)
                    <a href="{{ route('switch-lang', $code) }}"
                        class="btn btn-sm {{ app()->getLocale() === $code ? 'btn-primary' : 'btn-outline-light' }}"
                        style="border-radius:8px;">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    <footer id="footer">
        @php
            $f = fn($key, $fallback) => App\Models\Setting::getLocale('footer', $key, $fallback);
            $fs = fn($key, $default) => (bool) App\Models\Setting::get('footer', $key, $default);
        @endphp
        <div class="container px-lg-5">
            <div class="row">
                <div class="col-lg-3">
                    <div class="footer-logo mb-4">
                        <img src="{{ asset('front/images/logo-white.png') }}" alt="AZ Aluminium Logo"
                            height="80" />
                    </div>
                    @if ($fs('show_about', true) && $f('about', '') !== '')
                        <p class="office-text" style="font-size:14px;line-height:1.8;opacity:.8;">
                            {{ $f('about', '') }}</p>
                    @endif
                </div>
                @if ($fs('show_resources', true))
                    <div class="col-6 col-lg-2 ms-auto">
                        <div class="footer-title">{{ $f('resources_title', __('frontend.footer.resources')) }}</div>
                        <a href="{{ route('installation-support') }}"
                            class="footer-link">{{ __('frontend.nav.installation') }}</a>
                        <a href="{{ route('maintenance-guide') }}"
                            class="footer-link">{{ __('frontend.nav.maintenance') }}</a>
                        <a href="{{ route('warranty') }}" class="footer-link">{{ __('frontend.nav.warranty') }}</a>
                    </div>
                @endif
                @if ($fs('show_support', true))
                    <div class="col-6 col-lg-2">
                        <div class="footer-title">{{ $f('support_title', __('frontend.footer.support')) }}</div>
                        <a href="{{ route('contact') }}" class="footer-link">{{ __('frontend.nav.contact') }}</a>
                        <a href="{{ route('faq') }}" class="footer-link">{{ __('frontend.nav.faq') }}</a>
                        <a href="{{ route('privacy-policy') }}"
                            class="footer-link">{{ __('frontend.nav.privacy') }}</a>
                        <a href="{{ route('terms') }}" class="footer-link">{{ __('frontend.nav.terms') }}</a>
                    </div>
                @endif
                @if ($fs('show_office', true))
                    <div class="col-lg-3">
                        <div class="footer-title">{{ $f('office_title', __('frontend.footer.office')) }}</div>
                        @php $addressLines = explode(',', $siteSettings['address']); @endphp
                        @foreach ($addressLines as $line)
                            <p class="office-text">{{ trim($line) }}</p>
                        @endforeach
                        <div class="mt-4">
                            @foreach (['facebook', 'instagram', 'linkedin', 'youtube'] as $network)
                                @php $socialUrl = trim((string) ($siteSettings[$network] ?? '')); @endphp
                                @if ($socialUrl !== '' && $socialUrl !== '#')
                                    <a href="{{ $socialUrl }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><i
                                            class="fa-brands fa-{{ $network }} footer-social-icon"></i></a>
                                @endif
                            @endforeach
                        </div>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="footer-newsletter mt-4">
                            @csrf
                            <div class="footer-title mb-2" style="font-size:15px;">{{ __('frontend.footer.newsletter_title') }}</div>
                            <div class="input-group">
                                <input type="email" name="email" required class="form-control" placeholder="{{ __('frontend.footer.newsletter_placeholder') }}" aria-label="{{ __('frontend.footer.newsletter_placeholder') }}">
                                <button class="btn btn-quote" type="submit">{{ __('frontend.footer.newsletter_button') }}</button>
                            </div>
                            @if (session('newsletter_status'))
                                <div class="small mt-2" style="color:#86efac;">{{ session('newsletter_status') }}</div>
                            @endif
                            @error('email', 'newsletter')<div class="small mt-2" style="color:#fca5a5;">{{ $message }}</div>@enderror
                        </form>
                    </div>
                @endif
            </div>
            <div class="footer-bottom">
                <div class="row align-items-center text-center text-md-start">
                    <div class="col-md-6 mb-3 mb-md-0">
                        &copy; {{ date('Y') }}
                        {{ $f('copyright', 'AZ Aluminium. ' . __('frontend.footer.rights')) }}
                    </div>
                    <div class="col-md-6 text-md-end">
                        @if ($fs('show_iso', true))
                            <span class="mx-2 opacity-50 small">{{ __('frontend.footer.iso_certified') }}</span>
                        @endif
                        @if ($fs('show_ce', true))
                            <span
                                class="mx-2 opacity-50 small border-start ps-2">{{ __('frontend.footer.ce_marked') }}</span>
                        @endif
                        @if ($fs('show_eu', true))
                            <span class="ms-2 badge-eu">{{ __('frontend.footer.made_in_eu') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <nav class="mobile-bottom-nav">
        <a href="{{ route('home') }}" class="m-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="fa-solid fa-home"></i><span>{{ __('frontend.nav.home') }}</span>
        </a>
        <a href="{{ route('products') }}" class="m-nav-item {{ request()->routeIs('products*') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i><span>{{ __('frontend.nav.products') }}</span>
        </a>
        <a href="{{ route('quote') }}" class="m-nav-cta text-decoration-none">
            <i class="fa-solid fa-paper-plane"></i>
        </a>
        <a href="{{ route('projects') }}" class="m-nav-item {{ request()->routeIs('projects*') ? 'active' : '' }}">
            <i class="fa-solid fa-hard-hat"></i><span>{{ __('frontend.nav.projects') }}</span>
        </a>
        @if (Auth::check())
            @php
                $mobileAccountUrl = auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager') || auth()->user()->hasRole('staff') || auth()->user()->hasRole('super-admin')
                    ? '/admin'
                    : (auth()->user()->hasRole('technician')
                        ? route('technician.dashboard')
                        : (auth()->user()->hasRole('vendor')
                            ? route('vendor.dashboard')
                            : route('customer.dashboard')));
            @endphp
            <a href="{{ $mobileAccountUrl }}" class="m-nav-item {{ request()->routeIs('customer.*') || request()->routeIs('technician.*') || request()->routeIs('vendor.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i><span>{{ __('frontend.nav.dashboard') }}</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="m-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i><span>{{ __('frontend.nav.login') }}</span>
            </a>
        @endif
        {{-- <a href="{{ route('gallery') }}" class="m-nav-item {{ request()->routeIs('gallery') ? 'active' : '' }}">
            <i class="fa-solid fa-images"></i><span>{{ __('frontend.nav.gallery') }}</span>
        </a> --}}
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        window.addEventListener('load', function() {
            var loader = document.getElementById('az-loader');
            if (loader) {
                loader.classList.add('hide');
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '{!! session('success') !!}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: '{!! session('error') !!}',
                timer: 5000,
                showConfirmButton: false
            });
        </script>
    @endif
    @if (session('info'))
        <script>
            Swal.fire({
                icon: 'info',
                title: '{!! session('info') !!}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: '{!! session('warning') !!}',
                timer: 4000,
                showConfirmButton: false
            });
        </script>
    @endif

    @livewireScripts
    @include('layouts.partials.pwa-scripts')
    @stack('scripts')
</body>

</html>
