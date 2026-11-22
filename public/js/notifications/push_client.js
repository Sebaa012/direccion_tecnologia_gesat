// Archivo: public/js/notifications/push_client.js
function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - base64String.length % 4) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const rawData = window.atob(base64);
    return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
}

async function initGesatPushNotifications() {
    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
        console.warn('Este navegador o contexto HTTP no soporta Service Workers / Web Push.');
        return;
    }

    if (!window.VAPID_PUBLIC_KEY) {
        console.warn('VAPID_PUBLIC_KEY no está configurada en GESAT.');
        return;
    }

    try {
        const baseUrl = window.baseURL.endsWith('/') ? window.baseURL : window.baseURL + '/';
        await navigator.serviceWorker.register(baseUrl + 'worker.js', { scope: '/' });
        const registration = await navigator.serviceWorker.ready;

        const permission = await Notification.requestPermission();
        if (permission !== 'granted') return;

        const applicationServerKey = urlBase64ToUint8Array(window.VAPID_PUBLIC_KEY);
        let subscription = await registration.pushManager.getSubscription();

        if (subscription) {
            const existingKey = subscription.options && subscription.options.applicationServerKey
                ? new Uint8Array(subscription.options.applicationServerKey)
                : null;
            const keyMatches = existingKey &&
                existingKey.length === applicationServerKey.length &&
                existingKey.every((byte, idx) => byte === applicationServerKey[idx]);

            if (!keyMatches) {
                await subscription.unsubscribe();
                subscription = null;
            }
        }

        if (!subscription) {
            subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: applicationServerKey
            });
        }

        const csrfMeta = document.querySelector('meta[name="' + window.CSRF_HEADER_NAME + '"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        const response = await fetch(baseUrl + 'notificaciones/suscribir', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                [window.CSRF_HEADER_NAME]: csrfToken
            },
            body: JSON.stringify(subscription)
        });

        const result = await response.json();
        if (result.csrf_hash && typeof window.refreshCsrfToken === 'function') {
            window.refreshCsrfToken(result.csrf_hash);
        }
    } catch (err) {
        console.error('Error al registrar notificaciones Push en GESAT:', err);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initGesatPushNotifications();

    const logoutForm = document.getElementById('logout-form');
    if (logoutForm && 'serviceWorker' in navigator) {
        logoutForm.addEventListener('submit', async event => {
            if (logoutForm.dataset.pushUnsubscribed === '1') {
                return;
            }
            event.preventDefault();
            try {
                const registration = await navigator.serviceWorker.getRegistration('/');
                if (registration && registration.pushManager) {
                    const subscription = await registration.pushManager.getSubscription();
                    if (subscription) {
                        await subscription.unsubscribe();
                    }
                }
            } catch (err) {
                console.warn('No se pudo cancelar la suscripción Push al cerrar sesión:', err);
            }
            logoutForm.dataset.pushUnsubscribed = '1';
            logoutForm.submit();
        });
    }
});
