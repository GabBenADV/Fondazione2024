const CACHE_NAME = 'offline-cache';
const version = 'v1::';
const FILES_TO_CACHE = [];

function unableToResolve() {
    return new Response('<h1>Service Unavailable</h1>', {
        status: 503,
        statusText: 'Service Unavailable',
        headers: new Headers({
            'Content-Type': 'text/html'
        })
    });
}
self.addEventListener('install', (evt) => {
    evt.waitUntil(
        caches.open(version + CACHE_NAME).then((cache) => {
            return cache.addAll(FILES_TO_CACHE);
        })
    );
    self.skipWaiting();
});

self.addEventListener("activate", function (event) {
    event.waitUntil(
        caches
        .keys()
        .then(function (keys) {
            return Promise.all(
                keys
                .filter(function (key) {
                    return !key.startsWith(version);
                })
                .map(function (key) {
                    return caches.delete(key);
                })
            );
        })
    );
});

self.addEventListener("fetch", function (event) {

    if (event.request.method !== 'GET') {
        return unableToResolve;
    }
    event.respondWith(
        caches
        .match(event.request)
        .then(function (cached) {
            var networked = fetch(event.request)
                .then(fetchedFromNetwork, unableToResolve)
                .catch(unableToResolve);
            return cached || networked;
        })
    );

    function fetchedFromNetwork(response) {
        var cacheCopy = response.clone();

        caches
            .open(version + CACHE_NAME)
            .then(function add(cache) {
                cache.put(event.request, cacheCopy);
            });

        return response;
    }
});

self.addEventListener('push', function (e) {
    var body;

    if (e.data) {
        body = e.data.text();
    } else {
        body = 'Push message no payload';
    }

    var options = {
        body: body,
        icon: 'images/notification-flat.png',
        vibrate: [100, 50, 100],
        data: {
            dateOfArrival: Date.now(),
            primaryKey: 1
        },
        actions: [{
                action: 'explore',
                title: 'Explore this new world',
                icon: 'images/checkmark.png'
            },
            {
                action: 'close',
                title: 'I don\'t want any of this',
                icon: 'images/xmark.png'
            },
        ]
    };
    e.waitUntil(
        self.registration.showNotification('Push Notification', options)
    );
});