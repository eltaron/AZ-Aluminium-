<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') | Vendor Portal — AZ Aluminium</title>
    <meta name="description" content="@yield('meta_description', 'Vendor portal for AZ Aluminium — manage quotes, orders, and support.')" />
    <link rel="icon" type="image/png" href="{{ asset('front/images/favicon.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('front/css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/vendor.css') }}" />
    @if(in_array(app()->getLocale(), ['ar']))
    <link rel="stylesheet" href="{{ asset('front/css/rtl.css') }}" />
    @endif
    @include('layouts.partials.pwa-head')
    @stack('styles')
</head>
<body>
    <div class="mobile-header">
        <div class="mh-left">
            <button class="mh-toggle" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
            <img src="{{ asset('front/images/logo-white.png') }}" alt="" />
            <span class="mh-brand">AZ Aluminium</span>
        </div>
        <div class="mh-right">
            <button class="mh-btn" onclick="location.href='{{ route('vendor.notifications') }}'" title="{{ __('frontend.layout.notifications') }}">
                <i class="fa-solid fa-bell"></i>
                @php $unreadNotifs = Auth::user()?->unreadNotifications->count() ?? 0; @endphp
                @if($unreadNotifs > 0)<span class="mh-badge">{{ $unreadNotifs }}</span>@endif
            </button>
            <button class="mh-btn" onclick="switchLanguage()" title="{{ __('frontend.layout.choose_language') }}">
                <i class="fa-solid fa-globe"></i>
            </button>
        </div>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="v-sidebar" id="sidebar">
        <div class="sb-brand">
            <img src="{{ asset('front/images/logo-white.png') }}" alt="AZ Aluminium" onerror="this.src='{{ asset('front/images/logo.png') }}'" />
            <div class="sb-text">
                <span class="sb-title">AZ Aluminium</span>
                <span class="sb-sub">{{ __('frontend.layout.vendor_portal') }}</span>
            </div>
        </div>
        <div class="sb-toolbar">
            <button class="tb-btn" onclick="location.href='{{ route('vendor.notifications') }}'" title="{{ __('frontend.layout.notifications') }}">
                <i class="fa-solid fa-bell"></i>
                @php $unreadNotifs = Auth::user()?->unreadNotifications->count() ?? 0; @endphp
                @if($unreadNotifs > 0)<span class="tb-badge">{{ $unreadNotifs }}</span>@endif
            </button>
            <button class="tb-btn" onclick="switchLanguage()" title="{{ __('frontend.layout.choose_language') }}">
                <i class="fa-solid fa-globe"></i>
            </button>
        </div>
        <nav>
            <a href="{{ route('vendor.dashboard') }}" class="nav-item {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-border-all"></i> {{ __('frontend.layout.overview') }}</a>
            <a href="{{ route('vendor.quotes') }}" class="nav-item {{ request()->routeIs('vendor.quotes') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i> {{ __('frontend.layout.quote_requests') }}</a>
            <a href="{{ route('vendor.orders') }}" class="nav-item {{ request()->routeIs('vendor.orders') ? 'active' : '' }}"><i class="fa-solid fa-truck"></i> {{ __('frontend.layout.orders') }}</a>
            <a href="{{ route('vendor.tickets') }}" class="nav-item {{ request()->routeIs('vendor.tickets') ? 'active' : '' }}"><i class="fa-solid fa-message"></i> {{ __('frontend.layout.support') }}</a>
            <a href="{{ route('vendor.profile') }}" class="nav-item {{ request()->routeIs('vendor.profile') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> {{ __('frontend.layout.settings') }}</a>
        </nav>
        <div class="sb-footer">
            <div class="user-card" onclick="location.href='{{ route('vendor.profile') }}'">
                @php
                    $supplierName = session('supplier_id') ? (\App\Models\Supplier::find(session('supplier_id'))?->company_name ?? Auth::user()?->name ?? 'Vendor') : (Auth::user()?->name ?? 'Vendor');
                    $avatarInitials = strtoupper(substr($supplierName, 0, 2));
                @endphp
                <div class="avatar">{{ $avatarInitials }}</div>
                <div>
                    <p class="u-name">{{ $supplierName }}</p>
                    <p class="u-role">{{ __('frontend.layout.premium_vendor') }}</p>
                </div>
                <i class="fa-solid fa-chevron-right u-arrow"></i>
            </div>
            <a href="{{ route('logout') }}" class="logout-link" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa-solid fa-right-from-bracket"></i> {{ __('frontend.layout.logout') }}</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </aside>

    <main class="v-main">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const sidebar = document.getElementById('sidebar'), overlay = document.getElementById('sidebarOverlay'), toggle = document.getElementById('sidebarToggle');
        function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('show'); document.body.style.overflow = 'hidden'; }
        function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow = ''; }
        if (toggle) toggle.addEventListener('click', () => { sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });
        overlay.addEventListener('click', closeSidebar);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

        const T = {
            choose_language: @json(__('frontend.layout.choose_language')),
            select: @json(__('frontend.layout.select')),
            cancel: @json(__('frontend.layout.cancel')),
            select_language: @json(__('frontend.layout.select_language')),
            language_changed: @json(__('frontend.layout.language_changed')),
            language_set_to: @json(__('frontend.layout.language_set_to')),
        };

        function switchLanguage() {
            const langs = [
                { code: 'en', name: 'English', flag: '🇬🇧' },
                { code: 'nl', name: 'Nederlands', flag: '🇳🇱' },
                { code: 'de', name: 'Deutsch', flag: '🇩🇪' },
                { code: 'fr', name: 'Français', flag: '🇫🇷' },
                { code: 'tr', name: 'Türkçe', flag: '🇹🇷' },
                { code: 'ar', name: 'العربية', flag: '🇸🇦' },
            ];
            Swal.fire({
                title: '<span style="font-size:20px;font-weight:700;">' + T.choose_language + '</span>',
                html: `<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;padding:4px 0;">${langs.map(l => `<div class="swl-card" onclick="document.querySelectorAll('.swl-card').forEach(c=>c.classList.remove('active'));this.classList.add('active');document.getElementById('swlVal').value='${l.code}';" style="display:flex;flex-direction:column;align-items:center;gap:8px;padding:18px 8px;border:2px solid #e2e8f0;border-radius:16px;cursor:pointer;transition:.25s;background:#fff;"><span style="font-size:36px;line-height:1;">${l.flag}</span><span style="font-size:13px;font-weight:600;color:#1e293b;">${l.name}</span></div>`).join('')}<input type="hidden" id="swlVal" value="en" /></div><style>.swl-card:hover{border-color:var(--v-accent);transform:translateY(-2px);box-shadow:0 4px 16px rgba(0,0,0,.06)}.swl-card.active{border-color:var(--v-accent);background:#f0fdf4;box-shadow:0 4px 16px rgba(16,185,129,.15)}</style>`,
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-check me-1"></i> ' + T.select,
                cancelButtonText: T.cancel,
                confirmButtonColor: 'var(--v-accent)',
                cancelButtonColor: '#64748b',
                preConfirm: () => { const v = document.getElementById('swlVal')?.value; if (!v) { Swal.showValidationMessage(T.select_language); return false; } return v; }
            }).then(r => { if (r.isConfirmed) { window.location.href = '/lang/' + r.value; } });
        }
    </script>

    @if (session('success'))
    <script>Swal.fire({ icon: 'success', title: '{!! session('success') !!}', timer: 3000, showConfirmButton: false });</script>
    @endif
    @if (session('error'))
    <script>Swal.fire({ icon: 'error', title: '{!! session('error') !!}', timer: 5000, showConfirmButton: false });</script>
    @endif
    @if (session('info'))
    <script>Swal.fire({ icon: 'info', title: '{!! session('info') !!}', timer: 3000, showConfirmButton: false });</script>
    @endif
    @if (session('warning'))
    <script>Swal.fire({ icon: 'warning', title: '{!! session('warning') !!}', timer: 4000, showConfirmButton: false });</script>
    @endif

    @include('layouts.partials.pwa-scripts')
    @stack('scripts')
</body>
</html>
