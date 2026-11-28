{{-- Floating "Install app" button: shown only when the browser can install the PWA (or on iOS Safari, with a hint). --}}
<button type="button" id="pwaInstallBtn" class="pwa-install-btn" hidden aria-label="{{ __('frontend.pwa.install') }}">
    <span class="pwa-install-icon"><i class="fa-solid fa-download"></i></span>
    <span class="pwa-install-text">{{ __('frontend.pwa.install') }}</span>
</button>

<style>
    .pwa-install-btn {
        position: fixed;
        bottom: 24px;
        inset-inline-start: 24px;
        z-index: 1990;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px 10px 10px;
        border: 0;
        border-radius: 50px;
        background: var(--primary-blue, #1b405e);
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        box-shadow: 0 8px 24px rgba(27, 64, 94, .35);
        cursor: pointer;
        animation: pwa-float 3s ease-in-out infinite;
    }
    [dir="rtl"] .pwa-install-btn { padding: 10px 10px 10px 18px; }
    .pwa-install-btn[hidden] { display: none; }
    .pwa-install-btn::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        border: 2px solid var(--primary-blue, #1b405e);
        animation: pwa-ring 2s ease-out infinite;
        pointer-events: none;
    }
    .pwa-install-btn:hover { background: #c44900; }
    .pwa-install-btn:hover::before { border-color: #c44900; }
    .pwa-install-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .18);
    }
    .pwa-install-icon i { animation: pwa-arrow 1.6s ease-in-out infinite; }

    @keyframes pwa-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
    @keyframes pwa-ring { 0% { transform: scale(1); opacity: .7; } 100% { transform: scale(1.25, 1.6); opacity: 0; } }
    @keyframes pwa-arrow { 0%, 100% { transform: translateY(-2px); } 50% { transform: translateY(3px); } }

    /* keep clear of the mobile bottom navigation */
    @media (max-width: 991px) {
        .pwa-install-btn { bottom: 95px; inset-inline-start: 16px; font-size: 14px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .pwa-install-btn, .pwa-install-btn::before, .pwa-install-icon i { animation: none; }
    }
</style>

<script>
    (function () {
        var btn = document.getElementById('pwaInstallBtn');
        if (!btn) return;

        var standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
        if (standalone) return; // already running as the installed app

        var deferredPrompt = null;
        var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent) && !window.MSStream;

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            btn.hidden = false;
        });

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            btn.hidden = true;
        });

        // iOS Safari has no install prompt: show the button with "Add to Home Screen" instructions.
        if (isIos) btn.hidden = false;

        btn.addEventListener('click', function () {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.finally(function () {
                    deferredPrompt = null;
                    btn.hidden = true;
                });
                return;
            }
            var hint = @json(__('frontend.pwa.ios_hint'));
            if (window.Swal) {
                Swal.fire({ icon: 'info', title: @json(__('frontend.pwa.install')), text: hint });
            } else {
                alert(hint);
            }
        });
    })();
</script>
