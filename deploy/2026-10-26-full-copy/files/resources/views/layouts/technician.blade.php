<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') | Technician Portal — AZ Aluminium</title>
    <meta name="description" content="@yield('meta_description', 'Technician portal for AZ Aluminium — manage appointments, projects, and site tasks.')" />
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230891b2'%3E%3Cpath d='M12 2C8.13 2 5 5.13 5 9v2c0 1.66-1.34 3-3 3v2h20v-2c-1.66 0-3-1.34-3-3V9c0-3.87-3.13-7-7-7z'/%3E%3Cpath d='M3 16h18v3H3z'/%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('front/css/technician.css') }}" />
    @if(in_array(app()->getLocale(), ['ar']))
    <link rel="stylesheet" href="{{ asset('front/css/rtl.css') }}" />
    @endif
    @include('layouts.partials.pwa-head')
    @stack('styles')
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <aside class="t-sidebar" id="sidebar">
        <div class="sb-brand">
            <div class="brand-icon"><i class="fa-solid fa-hard-hat"></i></div>
            <div class="sb-text">
                <span class="sb-title">AZ Aluminium</span>
                <span class="sb-sub">{{ __('frontend.layout.technician_portal') }}</span>
            </div>
        </div>
        <div class="sb-toolbar">
            <button class="tb-btn" onclick="switchLanguage()" title="{{ __('frontend.layout.choose_language') }}"><i class="fa-solid fa-globe"></i></button>
            <button class="tb-btn" onclick="location.href='{{ route('technician.notifications') }}'" title="{{ __('frontend.layout.notifications') }}">
                <i class="fa-solid fa-bell"></i>
                @php $unreadNotifs = Auth::user()?->unreadNotifications->count(); @endphp
                @if($unreadNotifs > 0)<span class="tb-badge">{{ $unreadNotifs }}</span>@endif
            </button>
        </div>
        <nav>
            <a href="{{ route('technician.dashboard') }}" class="nav-item {{ request()->routeIs('technician.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-border-all"></i> {{ __('frontend.layout.overview') }}</a>
            <a href="{{ route('technician.appointments') }}" class="nav-item {{ request()->routeIs('technician.appointments') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check"></i> {{ __('frontend.layout.appointments') }}</a>
            <a href="{{ route('technician.projects') }}" class="nav-item {{ request()->routeIs('technician.projects') || request()->routeIs('technician.project-detail') ? 'active' : '' }}"><i class="fa-solid fa-hard-hat"></i> {{ __('frontend.layout.projects') }}</a>
            <a href="{{ route('technician.messages') }}" class="nav-item {{ request()->routeIs('technician.messages') ? 'active' : '' }}"><i class="fa-solid fa-envelope"></i> {{ __('frontend.layout.messages') }}</a>
            <a href="{{ route('technician.notifications') }}" class="nav-item {{ request()->routeIs('technician.notifications') ? 'active' : '' }}"><i class="fa-solid fa-bell"></i> {{ __('frontend.layout.notifications') }}</a>
            <a href="{{ route('technician.profile') }}" class="nav-item {{ request()->routeIs('technician.profile') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> {{ __('frontend.layout.settings') }}</a>
        </nav>
        <div class="sb-footer">
            @php $name = Auth::user()?->name ?? 'Technician'; $initials = strtoupper(collect(preg_split('/\s+/', trim($name)))->filter()->slice(0,2)->map(fn($w) => $w[0])->join('') ?: '?'); @endphp
            <div class="user-card" onclick="location.href='{{ route('technician.profile') }}'">
                <div class="avatar">{{ $initials }}<span class="online-dot"></span></div>
                <div>
                    <p class="u-name">{{ $name }}</p>
                    <p class="u-role">{{ __('frontend.layout.field_technician') }}</p>
                </div>
                <i class="fa-solid fa-chevron-right u-arrow"></i>
            </div>
            <a href="{{ route('logout') }}" class="logout-link" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa-solid fa-right-from-bracket"></i> {{ __('frontend.layout.logout') }}</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </aside>

    <header class="mobile-header">
        <div class="mh-left">
            <button class="mh-toggle" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
            <div class="brand-icon-sm"><i class="fa-solid fa-hard-hat"></i></div>
            <span class="mh-brand">AZ Aluminium</span>
        </div>
        <div class="mh-right">
            <button class="mh-btn" onclick="switchLanguage()" title="{{ __('frontend.layout.choose_language') }}"><i class="fa-solid fa-globe"></i></button>
            <button class="mh-btn" onclick="location.href='{{ route('technician.notifications') }}'" title="{{ __('frontend.layout.notifications') }}">
                <i class="fa-solid fa-bell"></i>
                @php $unreadNotifs = Auth::user()?->unreadNotifications->count(); @endphp
                @if($unreadNotifs > 0)<span class="mh-badge">{{ $unreadNotifs }}</span>@endif
            </button>
        </div>
    </header>

    <main class="t-main">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const sidebar = document.getElementById('sidebar'), overlay = document.getElementById('sidebarOverlay'), toggle = document.getElementById('sidebarToggle');
        function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('show'); document.body.style.overflow = 'hidden'; }
        function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow = ''; }
        if (toggle) toggle.addEventListener('click', () => { sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });

        const T = {
            choose_language: @json(__('frontend.layout.choose_language')),
            select_language: @json(__('frontend.layout.select_language')),
        };

        function switchLanguage() {
            const lang = '{{ app()->getLocale() }}';
            Swal.fire({
                title: T.select_language,
                html: '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;max-width:340px;margin:0 auto">' +
                    [['en','&#127468;&#127463;','English'],['nl','&#127475;&#127473;','Nederlands'],['de','&#127465;&#127466;','Deutsch'],['fr','&#127467;&#127479;','Fran&ccedil;ais'],['tr','&#127481;&#127479;','T&uuml;rk&ccedil;e'],['ar','&#127462;&#127465;','العربية']]
                    .map(([c,f,t]) => '<div onclick="setLang(\''+c+'\')" style="cursor:pointer;padding:12px 8px;border-radius:12px;border:2px solid '+(c===lang?'var(--t-accent)':'#e2e8f0')+';background:'+(c===lang?'var(--t-accent-light)':'#fff')+';transition:.2s;display:flex;flex-direction:column;align-items:center;gap:4px;font-size:13px;font-weight:'+(c===lang?'600':'400')+';color:var(--t-primary)"><span style="font-size:28px">'+f+'</span>'+t+'</div>').join('') +
                '</div>',
                showConfirmButton: false, background: '#fff', borderRadius: '20px'
            });
        }
        function setLang(c) { window.location.href = '/lang/' + c; }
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
