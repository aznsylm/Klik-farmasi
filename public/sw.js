const CACHE_VERSION = "klik-farmasi-v7";
const OFFLINE_URL = "/offline.html";
const PRECACHE_URLS = [
    "/",
    "/offline.html",
    "/manifest.webmanifest?v=2027",
    "/favicon.svg",
    "/assets/favicon-96.png",
    "/assets/pwa/icon-192.png?v=2027",
    "/assets/pwa/icon-512.png?v=2027",
    "/assets/pwa/apple-touch-icon.png?v=2027",
    "/assets/logo-navbar.webp",
    "/assets/logo-uaa-blue.webp",
    "/assets/hero1-opt.webp",
    "/css/kf-theme.css",
    "/css/kf-public.css",
    "/medicio/vendor/bootstrap/css/bootstrap.min.css",
    "/medicio/vendor/bootstrap-icons/bootstrap-icons.css",
    "/medicio/vendor/bootstrap/js/bootstrap.bundle.min.js",
    "/medicio/js/main.js",
];

const STATIC_CACHE_PATHS = ["/assets/", "/css/", "/medicio/"];

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches
            .open(CACHE_VERSION)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((cacheNames) =>
                Promise.all(
                    cacheNames
                        .filter((cacheName) => cacheName !== CACHE_VERSION)
                        .map((cacheName) => caches.delete(cacheName)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

self.addEventListener("fetch", (event) => {
    const requestUrl = new URL(event.request.url);

    if (event.request.method !== "GET") {
        return;
    }

    if (event.request.mode === "navigate") {
        if (requestUrl.pathname !== "/") {
            event.respondWith(
                fetch(event.request).catch(() => caches.match(OFFLINE_URL)),
            );
            return;
        }

        event.respondWith(
            fetch(event.request)
                .then((response) => {
                    const responseClone = response.clone();
                    caches
                        .open(CACHE_VERSION)
                        .then((cache) => cache.put("/", responseClone));
                    return response;
                })
                .catch(() => caches.match("/").then((res) => res || caches.match(OFFLINE_URL))),
        );
        return;
    }

    const shouldCacheStaticAsset =
        requestUrl.origin === self.location.origin &&
        STATIC_CACHE_PATHS.some((path) => requestUrl.pathname.startsWith(path));

    if (!shouldCacheStaticAsset) {
        return;
    }

    // CSS/JS kustom memakai Network-First agar pembaruan UI langsung tampil tanpa perlu Ctrl+F5
    if (requestUrl.pathname.startsWith("/css/") || requestUrl.pathname === "/medicio/js/main.js") {
        event.respondWith(
            fetch(event.request)
                .then((networkResponse) => {
                    if (networkResponse && networkResponse.ok) {
                        const responseClone = networkResponse.clone();
                        caches.open(CACHE_VERSION).then((cache) => cache.put(event.request, responseClone));
                    }
                    return networkResponse;
                })
                .catch(() => caches.match(event.request)),
        );
        return;
    }

    event.respondWith(
        caches.match(event.request).then((cachedResponse) => {
            if (cachedResponse) {
                return cachedResponse;
            }

            return fetch(event.request).then((networkResponse) => {
                if (networkResponse && networkResponse.ok) {
                    const responseClone = networkResponse.clone();
                    caches
                        .open(CACHE_VERSION)
                        .then((cache) =>
                            cache.put(event.request, responseClone),
                        );
                }

                return networkResponse;
            });
        }),
    );
});
