const CACHE_NAME = 'warigo-v1';

const URLS_A_METTRE_EN_CACHE = [
    '/manifest.json',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/icon-512-maskable.png',
];

self.addEventListener('install', (event) => {

    event.waitUntil(

        caches.open(CACHE_NAME)
            .then((cache) => {

                return cache.addAll(
                    URLS_A_METTRE_EN_CACHE
                );

            })

    );

    self.skipWaiting();

});


self.addEventListener('activate', (event) => {

    event.waitUntil(

        caches.keys()
            .then((noms) => {

                return Promise.all(

                    noms
                        .filter(
                            (nom) => nom !== CACHE_NAME
                        )
                        .map(
                            (nom) => caches.delete(nom)
                        )

                );

            })

    );

    self.clients.claim();

});


self.addEventListener('fetch', (event) => {

    /*
     * Réseau d'abord.
     * Si Internet est indisponible,
     * on utilise le cache.
     */

    event.respondWith(

        fetch(event.request)
            .catch(() => {

                return caches.match(
                    event.request
                );

            })

    );

});


/*
|--------------------------------------------------------------------------
| NOTIFICATION PUSH
|--------------------------------------------------------------------------
*/

self.addEventListener('push', (event) => {

    const data =
        event.data
            ? event.data.json()
            : {};


    event.waitUntil(

        self.registration.showNotification(

            data.titre || 'WariGo',

            {

                body:
                    data.corps || '',

                icon:
                    '/icons/icon-192.png',

                badge:
                    '/icons/icon-192.png',

                data: {

                    url:
                        data.url ||
                        '/dashboard'

                }

            }

        )

    );

});


/*
|--------------------------------------------------------------------------
| CLIC SUR NOTIFICATION
|--------------------------------------------------------------------------
*/

self.addEventListener(
    'notificationclick',
    (event) => {

        event.notification.close();


        event.waitUntil(

            clients.openWindow(

                event.notification.data.url ||
                '/dashboard'

            )

        );

    }
);