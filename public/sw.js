// Boiyets Fitness Gym PWA Service Worker
const CACHE_NAME = 'boiyets-gym-v1';
const ASSETS_TO_CACHE = [
    '/',
    '/images/boiyets-logo.png',
    '/images/boiyets-cover.jpg',
    '/manifest.json'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(ASSETS_TO_CACHE);
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            );
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    // Cache-first for images and brand assets
    if (event.request.url.includes('/images/') || event.request.url.includes('/manifest.json')) {
        event.respondWith(
            caches.match(event.request).then((cachedResponse) => {
                return cachedResponse || fetch(event.request);
            })
        );
        return;
    }

    // Network first with fallback for others
    event.respondWith(
        fetch(event.request).catch(() => caches.match(event.request))
    );
});
