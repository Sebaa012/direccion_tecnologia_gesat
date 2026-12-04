// Archivo: public/js/notifications/push_client.js
function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - base64String.length % 4) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const rawData = window.atob(base64);
    return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
}

function requestNotificationPermissionCompat() {
    return new Promise(resolve => {
        try {
            const permissionResult = Notification.requestPermission(result => resolve(result));
            if (permissionResult && typeof permissionResult.then === 'function') {
                permissionResult.then(resolve).catch(() => resolve('default'));
            }
        } catch (e) {
            resolve('default');
        }
    });
}

async function subscribeBrowserToPush(registration, baseUrl) {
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
        credentials: 'same-origin',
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
}

function showPermissionBanner(onAllowClick) {
    if (document.getElementById('gesat-push-banner')) {
        return;
    }

    const banner = document.createElement('div');
    banner.id = 'gesat-push-banner';
    banner.className = 'alert alert-info shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 m-3';
    banner.setAttribute('role', 'alert');
    banner.innerHTML =
        '<span><i class="fa-solid fa-bell me-2"></i>Activa las notificaciones para recibir alertas de GESAT en tiempo real.</span>' +
        '<div class="d-flex gap-2">' +
        '<button type="button" id="gesat-enable-push-btn" class="btn btn-sm btn-primary">Activar notificaciones</button>' +
        '<button type="button" id="gesat-dismiss-push-btn" class="btn btn-sm btn-outline-secondary" aria-label="Cerrar">&times;</button>' +
        '</div>';

    const mainEl = document.querySelector('main') || document.body;
    mainEl.prepend(banner);

    document.getElementById('gesat-enable-push-btn').addEventListener('click', onAllowClick);
    document.getElementById('gesat-dismiss-push-btn').addEventListener('click', () => banner.remove());
}

async function initGesatPushNotifications() {
    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
        console.warn('Este navegador o contexto no soporta Service Workers / Web Push.');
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

        if (Notification.permission === 'granted') {
            await subscribeBrowserToPush(registration, baseUrl);
            return;
        }

        if (Notification.permission === 'default') {
            // Navegadores como Firefox (escritorio/Android), Safari y móviles exigen
            // un gesto directo del usuario (clic/toque) para mostrar el permiso.
            showPermissionBanner(async () => {
                const permission = await requestNotificationPermissionCompat();
                const banner = document.getElementById('gesat-push-banner');
                if (permission === 'granted') {
                    if (banner) banner.remove();
                    try {
                        await subscribeBrowserToPush(registration, baseUrl);
                    } catch (subErr) {
                        console.error('Error al suscribir notificaciones Push en GESAT:', subErr);
                    }
                } else if (permission === 'denied' && banner) {
                    banner.remove();
                }
            });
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
            // Sincronizar el token CSRF desde el meta antes de submit() programático
            // (el método .submit() no dispara el evento 'submit' de footer.php).
            if (window.CSRF_HEADER_NAME && window.CSRF_TOKEN_NAME) {
                const csrfMeta = document.querySelector('meta[name="' + window.CSRF_HEADER_NAME + '"]');
                const csrfInput = logoutForm.querySelector('input[name="' + window.CSRF_TOKEN_NAME + '"]');
                if (csrfMeta && csrfInput) {
                    csrfInput.value = csrfMeta.getAttribute('content');
                }
            }
            logoutForm.dataset.pushUnsubscribed = '1';
            logoutForm.submit();
        });
    }
});
