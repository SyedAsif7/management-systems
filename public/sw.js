/**
 * AL-TAQWA Institute of Islamic Studies — Progressive Web App (PWA) Service Worker
 * Version: 1.0.11
 * Theme: Royal Emerald (#063D2E) & Gold (#C9A35A)
 */

const CACHE_NAME = 'altaqwa-pwa-v1.0.11';

// Core assets to pre-cache on service worker install
const PRECACHE_ASSETS = [
    '/',
    '/manifest.json',
    '/assets/css/altaqwa-theme.css',
    '/assets/images/altaqwa-logo.png',
    '/global_assets/images/altaqwa_emblem.jpg',
    '/assets/images/icons/icon-192x192.png',
    '/assets/images/icons/icon-512x512.png',
    '/icon-192.png',
    '/icon-512.png',
    '/apple-touch-icon.png'
];

// Install Event: Cache essential shell assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(PRECACHE_ASSETS).catch((err) => {
                console.warn('[AL-TAQWA SW] Precache warning:', err);
            });
        }).then(() => self.skipWaiting())
    );
});

// Activate Event: Clear outdated caches and claim clients immediately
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

// Fetch Event: Intelligent caching strategy
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Only handle GET requests on the same origin; never intercept external APIs or mutations
    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // Do not cache auth forms (stale CSRF risk) or live API/notification calls
    if (
        url.pathname === '/login' ||
        url.pathname === '/register' ||
        url.pathname.startsWith('/password') ||
        url.pathname.startsWith('/auth/otp') ||
        url.pathname.startsWith('/logout') ||
        url.pathname.startsWith('/notifications') ||
        url.pathname.startsWith('/admin/push-notifications')
    ) {
        return;
    }

    // 1. Static Assets (CSS, JS, Fonts, Images): Cache-First with Network Fallback
    if (
        request.destination === 'style' ||
        request.destination === 'script' ||
        request.destination === 'image' ||
        request.destination === 'font' ||
        url.pathname.match(/\.(css|js|png|jpg|jpeg|svg|woff|woff2|ttf|ico)$/)
    ) {
        event.respondWith(
            caches.match(request).then((cachedResponse) => {
                if (cachedResponse) {
                    // Return cached asset and update cache in background (Stale-While-Revalidate)
                    fetch(request).then((networkResponse) => {
                        if (networkResponse && networkResponse.status === 200) {
                            caches.open(CACHE_NAME).then((cache) => cache.put(request, networkResponse));
                        }
                    }).catch(() => {});
                    return cachedResponse;
                }

                // If not in cache, fetch from network and store
                return fetch(request).then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const responseToCache = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, responseToCache));
                    }
                    return networkResponse;
                }).catch(() => cachedResponse);
            })
        );
        return;
    }

    // 2. Navigation / HTML Requests: Network-First with Cache Fallback for seamless offline viewing
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const responseToCache = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, responseToCache));
                    }
                    return networkResponse;
                })
                .catch(() => {
                    return caches.match(request).then((cachedResponse) => {
                        if (cachedResponse) {
                            return cachedResponse;
                        }
                        // Fallback to cached home or login if offline
                        return caches.match('/') || caches.match('/login');
                    });
                })
        );
        return;
    }

    // Default: Normal Network Fetch with Cache Fallback
    event.respondWith(
        fetch(request).catch(() => caches.match(request))
    );
});

// Notification Click Handler: focus existing client or open personalized link
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) ? event.notification.data.url : '/notifications';
    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            for (const client of clientList) {
                if ('focus' in client) {
                    client.focus();
                    if ('navigate' in client) {
                        return client.navigate(targetUrl);
                    }
                    return client;
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
