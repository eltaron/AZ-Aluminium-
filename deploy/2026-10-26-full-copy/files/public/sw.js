/*
 * AZ Aluminium — Service Worker
 *
 * Safety model: this worker only answers requests it explicitly recognises
 * (public marketing pages, front-end static assets, pinned CDN libraries).
 * Everything else — /admin (Filament), /livewire, /api, customer / vendor /
 * technician portals, auth, payments, webhooks, POST/PUT/DELETE, etc. — is
 * never intercepted and goes straight to the network exactly as before.
 *
 * The cache version comes from the ?v= query string the page registers the
 * worker with (a hash of the deployed asset files), so every deploy that
 * changes an asset installs a fresh worker and drops the old caches.
 */

const VERSION = new URL(self.location.href).searchParams.get('v') || 'dev';
const PREFIX = 'az-pwa-';
const CACHE = {
    static: PREFIX + 'static-' + VERSION,
    pages: PREFIX + 'pages-' + VERSION,
    images: PREFIX + 'images-' + VERSION,
    cdn: PREFIX + 'cdn-' + VERSION,
};
const LIMITS = { pages: 40, images: 150, cdn: 60 };

// Base path of the app (supports installs under a sub-directory).
const BASE = new URL(self.registration.scope).pathname.replace(/\/?$/, '/');
const OFFLINE_URL = BASE + 'offline.html';

const PRECACHE = [
    OFFLINE_URL,
    BASE + 'front/css/app.css',
    BASE + 'front/css/rtl.css',
    BASE + 'front/images/logo.png',
    BASE + 'front/images/logo-white.png',
    BASE + 'front/images/favicon.png',
    BASE + 'front/images/pwa/icon-192.png',
    BASE + 'front/images/pwa/icon-512.png',
];

// Public pages that are safe to keep a copy of for offline viewing.
// Paths are relative to BASE, without leading/trailing slash.
const PUBLIC_PAGES = new Set([
    '', 'about', 'contact', 'faq', 'gallery', 'products', 'projects', 'quote',
    'quote-status', 'track-order', 'warranty', 'maintenance-guide',
    'installation-support', 'support-ticket', 'privacy-policy', 'terms',
]);
const PUBLIC_PAGE_PATTERNS = [/^products\/[^/]+$/, /^projects\/[^/]+$/];

// Only pages rendered for a guest without flash/old-input carry this marker,
// so nothing user-specific is ever written to the cache.
const CACHE_MARKER = '<meta name="pwa-cache" content="public"';

const IMAGE_EXT = /\.(png|jpe?g|jfif|gif|webp|avif|svg|ico)$/i;

// ─── Lifecycle ────────────────────────────────────────────────────────────

self.addEventListener('install', (event) => {
    event.waitUntil((async () => {
        const cache = await caches.open(CACHE.static);
        // The offline page is mandatory; the rest is best-effort.
        await cache.add(new Request(OFFLINE_URL, { cache: 'reload' }));
        await Promise.all(PRECACHE.slice(1).map((url) =>
            cache.add(new Request(url, { cache: 'reload' })).catch(() => null)
        ));
        await self.skipWaiting();
    })());
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const keep = new Set(Object.values(CACHE));
        const keys = await caches.keys();
        await Promise.all(keys
            .filter((key) => key.startsWith(PREFIX) && !keep.has(key))
            .map((key) => caches.delete(key)));
        await self.clients.claim();
    })());
});

self.addEventListener('message', (event) => {
    const type = event.data && event.data.type;
    if (type === 'SKIP_WAITING') {
        self.skipWaiting();
    } else if (type === 'CLEAR_PAGES') {
        event.waitUntil(caches.delete(CACHE.pages));
    }
});

// ─── Routing ──────────────────────────────────────────────────────────────

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') return;
    if (request.cache === 'only-if-cached' && request.mode !== 'same-origin') return;

    const url = new URL(request.url);

    if (url.origin === self.location.origin) {
        if (!url.pathname.startsWith(BASE)) return;
        const path = url.pathname.slice(BASE.length).replace(/\/$/, '');

        if (request.mode === 'navigate') {
            if (isPublicPage(path)) event.respondWith(networkFirstPage(event));
            return;
        }
        if (path === 'offline.html') {
            event.respondWith(cacheFirst(request, CACHE.static));
            return;
        }
        if (path.startsWith('front/css/') || path.startsWith('front/js/')) {
            event.respondWith(staleWhileRevalidate(event, CACHE.static));
            return;
        }
        if ((path.startsWith('front/images/') || path === 'logo.png') && IMAGE_EXT.test(path)) {
            event.respondWith(cacheFirst(request, CACHE.images, LIMITS.images));
            return;
        }
        // Uploaded media: only cache when requested from a public page.
        if (path.startsWith('storage/') && IMAGE_EXT.test(path) && isPublicReferrer(request)) {
            event.respondWith(cacheFirst(request, CACHE.images, LIMITS.images));
            return;
        }
        return;
    }

    // Third-party libraries used by the Blade layouts.
    if (url.hostname === 'cdn.jsdelivr.net' && url.pathname.startsWith('/npm/bootstrap@5.3.0/')) {
        event.respondWith(cacheFirst(request, CACHE.cdn, LIMITS.cdn));
    } else if (url.hostname === 'cdnjs.cloudflare.com' && url.pathname.startsWith('/ajax/libs/font-awesome/6.4.0/')) {
        event.respondWith(cacheFirst(request, CACHE.cdn, LIMITS.cdn));
    } else if (url.hostname === 'fonts.gstatic.com') {
        event.respondWith(cacheFirst(request, CACHE.cdn, LIMITS.cdn));
    } else if (url.hostname === 'fonts.googleapis.com' ||
        (url.hostname === 'cdn.jsdelivr.net' && url.pathname.startsWith('/npm/sweetalert2@11'))) {
        event.respondWith(staleWhileRevalidate(event, CACHE.cdn, LIMITS.cdn));
    }
});

function isPublicPage(path) {
    return PUBLIC_PAGES.has(path) || PUBLIC_PAGE_PATTERNS.some((re) => re.test(path));
}

function isPublicReferrer(request) {
    if (!request.referrer) return false;
    try {
        const ref = new URL(request.referrer);
        if (ref.origin !== self.location.origin || !ref.pathname.startsWith(BASE)) return false;
        return isPublicPage(ref.pathname.slice(BASE.length).replace(/\/$/, ''));
    } catch (e) {
        return false;
    }
}

// ─── Strategies ───────────────────────────────────────────────────────────

// HTML: always try the network first so CSRF tokens, language and content
// stay current; fall back to the last good copy, then to the offline page.
async function networkFirstPage(event) {
    const request = event.request;
    try {
        const response = await fetch(request);
        if (response.ok && response.status === 200 && !response.redirected && response.type === 'basic' &&
            (response.headers.get('Content-Type') || '').includes('text/html')) {
            event.waitUntil(storePage(request, response.clone()));
        }
        return response;
    } catch (err) {
        const cached = await caches.match(request, { cacheName: CACHE.pages, ignoreVary: true });
        if (cached) return cached;
        const offline = await caches.match(OFFLINE_URL, { cacheName: CACHE.static });
        return offline || new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain' } });
    }
}

async function storePage(request, response) {
    try {
        const body = await response.text();
        const cache = await caches.open(CACHE.pages);
        if (!body.includes(CACHE_MARKER)) {
            // Page is personalised now: make sure no older copy lingers.
            await cache.delete(request, { ignoreVary: true });
            return;
        }
        const headers = new Headers({ 'Content-Type': response.headers.get('Content-Type') || 'text/html; charset=UTF-8' });
        await cache.put(request, new Response(body, { status: 200, headers }));
        await trimCache(CACHE.pages, LIMITS.pages);
    } catch (e) { /* storage full or body unreadable — ignore */ }
}

async function cacheFirst(request, cacheName, limit) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request, { ignoreVary: true });
    if (cached) return cached;
    const response = await fetch(request);
    if (isStorable(response)) {
        cache.put(request, response.clone())
            .then(() => limit && trimCache(cacheName, limit))
            .catch(() => null);
    }
    return response;
}

async function staleWhileRevalidate(event, cacheName, limit) {
    const request = event.request;
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request, { ignoreVary: true });
    const network = fetch(request).then((response) => {
        if (isStorable(response)) {
            return cache.put(request, response.clone())
                .then(() => limit && trimCache(cacheName, limit))
                .catch(() => null)
                .then(() => response);
        }
        return response;
    });
    if (cached) {
        event.waitUntil(network.catch(() => null));
        return cached;
    }
    return network;
}

function isStorable(response) {
    // status 0 = opaque cross-origin response from the whitelisted CDNs.
    return response && (response.status === 200 || response.type === 'opaque');
}

async function trimCache(cacheName, maxEntries) {
    const cache = await caches.open(cacheName);
    const keys = await cache.keys();
    if (keys.length <= maxEntries) return;
    await Promise.all(keys.slice(0, keys.length - maxEntries).map((key) => cache.delete(key)));
}
