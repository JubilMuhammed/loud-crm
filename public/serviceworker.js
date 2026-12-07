const CACHE_NAME = 'loud-crm-v1';
const urlsToCache = [
    '/',
    '/assets/css/app.css',
    '/assets/js/app.js',
    '/assets/img/dloud.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(urlsToCache))
    );
});