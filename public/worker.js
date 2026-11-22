// Archivo: public/worker.js
self.addEventListener('push', event => {
    let data = {
        title: 'GESAT - Notificación',
        message: 'Tiene una nueva actualización en el sistema.',
        icon: '/favicon.ico',
        url: '/dashboard',
        tag: 'gesat-general'
    };

    if (event.data) {
        try {
            data = Object.assign(data, event.data.json());
        } catch (e) {
            data.message = event.data.text();
        }
    }

    const options = {
        body: data.message,
        icon: data.icon || '/favicon.ico',
        badge: '/favicon.ico',
        tag: data.tag || 'gesat-notification',
        renotify: true,
        data: { url: data.url || '/dashboard' }
    };

    // Verifica que exista una sesión activa antes de mostrar la notificación
    const statusUrl = new URL('notificaciones/estado-sesion', self.registration.scope).href;

    // event.waitUntil mantiene activo el Service Worker hasta validar sesión y mostrar la alerta
    event.waitUntil(
        fetch(statusUrl, { credentials: 'include', cache: 'no-store' })
            .then(response => (response.ok ? response.json() : { authenticated: false }))
            .then(async state => {
                if (!state || !state.authenticated) {
                    const sub = await self.registration.pushManager.getSubscription();
                    if (sub) {
                        await sub.unsubscribe();
                    }
                    return;
                }
                return self.registration.showNotification(data.title, options);
            })
            .catch(() => {
                // No mostrar notificación si no se puede confirmar sesión activa
            })
    );
});

self.addEventListener('notificationclick', event => {
    event.notification.close();
    const targetUrl = new URL(event.notification.data.url || '/dashboard', self.location.origin).href;

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(windowClients => {
            for (const client of windowClients) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
