// Prowave PWA Service Worker
const CACHE_NAME = 'prowave-v2';
const OFFLINE_URL = '/offline.html';

// Assets to precache
const PRECACHE_ASSETS = [
    OFFLINE_URL,
    '/manifest.json',
    '/images/icons/icon-192x192.png',
    '/images/icons/icon-512x512.png'
];

const STATIC_PATH_PREFIXES = ['/assets/', '/images/', '/fonts/', '/build/', '/downloads/'];
const STATIC_EXTENSIONS = /\.(css|js|woff2?|ttf|otf|eot|png|jpe?g|webp|gif|svg|ico)$/i;

function isStaticAsset(url) {
    return STATIC_PATH_PREFIXES.some((prefix) => url.pathname.startsWith(prefix))
        || STATIC_EXTENSIONS.test(url.pathname);
}

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(PRECACHE_ASSETS).catch((err) => {
                console.warn('Precache error (non-fatal):', err);
            });
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((name) => {
                    if (name !== CACHE_NAME) {
                        return caches.delete(name);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    // Only handle GET requests and http/https schemes
    if (event.request.method !== 'GET' || !event.request.url.startsWith('http')) {
        return;
    }

    const url = new URL(event.request.url);

    // HTML navigations: always network-first so ERP data is fresh.
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    // Static assets (CSS, JS, fonts, images): cache-first with background
    // revalidation. Makes repeat page loads much faster on slow connections.
    if (url.origin === self.location.origin && isStaticAsset(url)) {
        event.respondWith(
            caches.open(CACHE_NAME).then((cache) =>
                cache.match(event.request).then((cached) => {
                    const network = fetch(event.request).then((response) => {
                        if (response && response.ok) {
                            cache.put(event.request, response.clone());
                        }
                        return response;
                    }).catch(() => cached);

                    if (cached) {
                        event.waitUntil(network.catch(() => {}));
                        return cached;
                    }

                    return network;
                })
            )
        );
        return;
    }

    // Dynamic requests (notifications, search, forms): network only, never cache.
});
