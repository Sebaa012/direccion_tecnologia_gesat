<?php

// Archivo: app/Libraries/PushNotificationService.php
namespace App\Libraries;

use App\Models\PushSubscriptionModel;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotificationService
{
    protected PushSubscriptionModel $subModel;
    protected ?WebPush $webPush = null;

    public function __construct()
    {
        $this->subModel = new PushSubscriptionModel();

        $publicKey  = getenv('VAPID_PUBLIC_KEY') ?: getenv('PUBLIC_VAPID_KEY');
        $privateKey = getenv('VAPID_PRIVATE_KEY') ?: getenv('PRIVATE_VAPID_KEY');
        $subject    = getenv('VAPID_SUBJECT') ?: 'mailto:mausebaa1@gmail.com';

        if (empty($publicKey) || empty($privateKey)) {
            log_message('warning', 'PushNotificationService: Llaves VAPID no configuradas en .env.');
            return;
        }

        try {
            $auth = [
                'VAPID' => [
                    'subject'    => $subject,
                    'publicKey'  => $publicKey,
                    'privateKey' => $privateKey,
                ],
            ];
            $this->webPush = new WebPush($auth, [], null, null, null, null, service('logger'));
        } catch (\Throwable $e) {
            log_message('error', 'PushNotificationService: Error inicializando WebPush: ' . $e->getMessage());
            $this->webPush = null;
        }
    }

    public function sendToUsers(array $userIds, array $payload): void
    {
        if ($this->webPush === null) {
            return;
        }

        try {
            $subscriptions = $this->subModel->getByUserIds($userIds);
            if (empty($subscriptions)) {
                return;
            }

            $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);

            foreach ($subscriptions as $row) {
                $subscription = Subscription::create([
                    'endpoint'        => $row['endpoint'],
                    'publicKey'       => $row['p256dh'],
                    'authToken'       => $row['auth'],
                    'contentEncoding' => 'aes128gcm',
                ]);
                $this->webPush->queueNotification($subscription, $jsonPayload);
            }

            // Suprimir únicamente el deprecation de JWSBuilder::create() en web-token/jwt-framework
            // para evitar que su stack trace (con la clave VAPID binaria) rompa la DebugToolbar.
            $prevHandler = set_error_handler(static function (int $errno, string $errstr, string $errfile = '', int $errline = 0) use (&$prevHandler): bool {
                if ($errno === E_USER_DEPRECATED && str_contains($errstr, 'JWSBuilder::create()')) {
                    return true;
                }

                return $prevHandler ? (bool) $prevHandler($errno, $errstr, $errfile, $errline) : false;
            });

            try {
                foreach ($this->webPush->flush() as $report) {
                    if (! $report->isSuccess() && $report->isSubscriptionExpired()) {
                        $this->subModel->deleteByEndpoint((string) $report->getRequest()->getUri());
                    } elseif (! $report->isSuccess()) {
                        log_message('warning', 'PushNotificationService: Fallo enviando notificación a ' . $report->getEndpoint() . ': ' . $report->getReason());
                    }
                }
            } finally {
                restore_error_handler();
            }
        } catch (\Throwable $e) {
            log_message('error', 'PushNotificationService: Error al enviar notificaciones Push: ' . $e->getMessage());
        }
    }
}
