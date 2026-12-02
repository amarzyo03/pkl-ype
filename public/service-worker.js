const CACHE_NAME = 'si-pkl-static-v1';
const PRECACHE_URLS = [
    '/assets/runtime.js',
    '/assets/vendor-fullcalendar.js',
    '/assets/vendor-chartjs.js',
    '/assets/vendors.js',
    '/assets/2026.js',
    '/assets/toasts.js',
    '/assets/style.css',
    '/assets/responsive.css',
    '/assets/toasts.css',
    '/assets/static/pwa-192.png',
    '/assets/static/pwa-512.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => Promise.all(
                cacheNames
                    .filter((cacheName) => cacheName.startsWith('si-pkl-') && cacheName !== CACHE_NAME)
                    .map((cacheName) => caches.delete(cacheName))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const requestUrl = new URL(event.request.url);

    if (
        event.request.method !== 'GET' ||
        requestUrl.origin !== self.location.origin ||
        !PRECACHE_URLS.includes(requestUrl.pathname)
    ) {
        return;
    }

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                if (response.ok) {
                    const responseCopy = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(event.request, responseCopy));
                }

                return response;
            })
            .catch(() => caches.match(event.request))
    );
});
