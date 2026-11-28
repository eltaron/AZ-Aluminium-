@php
    // Cache version = hash of the deployed front-end files, so any asset change
    // installs a new service worker and refreshes the cached assets automatically.
    $pwaFiles = array_merge(
        [public_path('sw.js'), public_path('offline.html'), public_path('manifest.json')],
        glob(public_path('front/css/*.css')) ?: [],
        glob(public_path('front/js/*.js')) ?: [],
        glob(public_path('front/images/*.*')) ?: [],
        glob(public_path('front/images/products/*.*')) ?: [],
        glob(public_path('front/images/pwa/*.png')) ?: [],
    );
    $pwaVersion = substr(md5(implode('|', array_map(fn ($f) => $f . '@' . @filemtime($f), $pwaFiles))), 0, 10);
    $pwaOfflineText = [
        'en' => 'You are offline. Some actions are unavailable until the connection is restored.',
        'ar' => 'أنت غير متصل بالإنترنت. بعض العمليات غير متاحة حتى يعود الاتصال.',
        'nl' => 'Je bent offline. Sommige acties zijn niet beschikbaar tot de verbinding is hersteld.',
        'de' => 'Sie sind offline. Einige Aktionen sind erst wieder verfügbar, wenn die Verbindung besteht.',
        'fr' => 'Vous êtes hors ligne. Certaines actions sont indisponibles jusqu’au retour de la connexion.',
        'tr' => 'Çevrimdışısınız. Bağlantı yeniden kurulana kadar bazı işlemler kullanılamaz.',
    ][app()->getLocale()] ?? 'You are offline. Some actions are unavailable until the connection is restored.';
@endphp
<script>
    (function () {
        if (!('serviceWorker' in navigator)) return;
        var secure = location.protocol === 'https:' || ['localhost', '127.0.0.1', '[::1]'].indexOf(location.hostname) !== -1;
        if (!secure) return;

        window.addEventListener('load', function () {
            navigator.serviceWorker.register(@json(asset('sw.js') . '?v=' . $pwaVersion), {
                scope: @json(rtrim(url('/'), '/') . '/'),
                updateViaCache: 'none'
            }).then(function (registration) {
                // Long-lived tabs / installed app: check for a new version every hour.
                setInterval(function () { registration.update().catch(function () {}); }, 60 * 60 * 1000);
            }).catch(function (err) {
                console.warn('Service worker registration failed:', err);
            });
        });
    })();

    // Offline notice + block form submissions that would fail without a connection.
    (function () {
        var message = @json($pwaOfflineText);
        var banner;

        function showBanner() {
            if (banner) return;
            banner = document.createElement('div');
            banner.setAttribute('role', 'status');
            banner.textContent = message;
            banner.style.cssText = 'position:fixed;left:0;right:0;top:0;z-index:100000;padding:8px 16px;' +
                'background:#a53d00;color:#fff;text-align:center;font-size:14px;line-height:1.4;';
            document.body.appendChild(banner);
        }

        function hideBanner() {
            if (banner) { banner.remove(); banner = null; }
        }

        window.addEventListener('offline', showBanner);
        window.addEventListener('online', hideBanner);
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                if (navigator.onLine === false) showBanner();
            });
        } else if (navigator.onLine === false) {
            showBanner();
        }

        document.addEventListener('submit', function (e) {
            if (navigator.onLine !== false) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            if (window.Swal) {
                Swal.fire({ icon: 'warning', title: message, timer: 4000, showConfirmButton: false });
            } else {
                alert(message);
            }
        }, true);
    })();
</script>
