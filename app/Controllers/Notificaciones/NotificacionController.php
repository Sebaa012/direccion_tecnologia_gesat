<?php

// Archivo: app/Controllers/Notificaciones/NotificacionController.php
namespace App\Controllers\Notificaciones;

use App\Controllers\BaseController;
use App\Libraries\PushNotificationService;
use App\Models\AsignateModel;
use App\Models\PushSubscriptionModel;

class NotificacionController extends BaseController
{
    public function suscribir()
    {
        $idUsuario = session()->get('id_usuario');
        if (! $idUsuario) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'unauthorized']);
        }

        $json = $this->request->getJSON(true);
        if (empty($json['endpoint']) || empty($json['keys']['p256dh']) || empty($json['keys']['auth'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'    => 'error',
                'message'   => 'Datos de suscripción incompletos',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $model = new PushSubscriptionModel();
        $isNew = $model->saveOrUpdateSubscription(
            (int) $idUsuario,
            $json['endpoint'],
            $json['keys']['p256dh'],
            $json['keys']['auth'],
            $this->request->getUserAgent()->getAgentString(),
            $this->request->getIPAddress()
        );

        $loginNotificationPending = (bool) session()->get('login_notification_pending');
        if ($loginNotificationPending) {
            session()->remove('login_notification_pending');
        }

        // Si viene de un inicio de sesión reciente o es un navegador nuevo, enviar bienvenida Push
        if ($isNew || $loginNotificationPending) {
            $rol   = session()->get('rol');
            $total = count((new AsignateModel())->getAsignaciones((int) $idUsuario));

            (new PushNotificationService())->sendToUsers([(int) $idUsuario], [
                'title'   => '¡Bienvenido(a) a GESAT, ' . session()->get('nombre_u') . '!',
                'message' => ($rol === 'TECNICO')
                    ? "Sesión iniciada correctamente. Tienes {$total} ticket(s) asignado(s) en bandeja."
                    : 'Sesión de Administrador activa en GESAT.',
                'url'     => ($rol === 'TECNICO') ? '/tickets/mytickets' : '/tickets/dashboard',
                'tag'     => 'welcome-' . $idUsuario,
            ]);
        }

        return $this->response->setJSON([
            'status'    => 'success',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function estadoSesion()
    {
        $session   = session();
        $idUsuario = $session->get('id_usuario');

        if (empty($idUsuario)) {
            return $this->response->setJSON(['authenticated' => false]);
        }

        if ($session->has('last_activity') && (time() - (int) $session->get('last_activity')) > 3600) {
            return $this->response->setJSON(['authenticated' => false]);
        }

        return $this->response->setJSON(['authenticated' => true]);
    }
}
