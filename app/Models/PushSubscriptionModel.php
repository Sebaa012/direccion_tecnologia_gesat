<?php

// Archivo: app/Models/PushSubscriptionModel.php
namespace App\Models;

use CodeIgniter\Model;

class PushSubscriptionModel extends Model
{
    protected $table = 'autenticacion.suscripciones_push';
    protected $primaryKey = 'id_suscripcion';
    protected $allowedFields = ['id_usuario', 'endpoint', 'p256dh', 'auth', 'user_agent', 'created_at'];

    public function saveOrUpdateSubscription(
        int $idUsuario,
        string $endpoint,
        string $p256dh,
        string $auth,
        ?string $ua = null,
        string $ip
    ): bool {
        $ua = $ua !== null ? substr($ua, 0, 255) : null;

        $existing = $this->db->table($this->table)->where('endpoint', $endpoint)->get()->getRowArray();
        if ($existing) {
            $ownerChanged = (int) ($existing['id_usuario'] ?? 0) !== $idUsuario;
            $this->db->table($this->table)->where('endpoint', $endpoint)->update([
                'id_usuario' => $idUsuario,
                'p256dh'     => $p256dh,
                'auth'       => $auth,
                'user_agent' => $ua,
            ]);

            return $ownerChanged; // Si cambió el usuario en el mismo navegador, tratar como nueva suscripción
        }

        $this->db->table($this->table)->insert([
            'id_usuario' => $idUsuario,
            'endpoint'   => $endpoint,
            'p256dh'     => $p256dh,
            'auth'       => $auth,
            'user_agent' => $ua,
            'ip_address' => $ip
        ]);

        return true; // Nueva suscripción registrada
    }

    public function getByUserIds(array $userIds): array
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if ($userIds === []) {
            return [];
        }

        return $this->db->table($this->table . ' s')
            ->select('s.*')
            ->join('autenticacion.usuarios u', 'u.id_usuario = s.id_usuario')
            ->whereIn('s.id_usuario', $userIds)
            ->where('u.activo', '1')
            ->get()
            ->getResultArray();
    }

    public function deleteByEndpoint(string $endpoint): void
    {
        $this->db->table($this->table)->where('endpoint', $endpoint)->delete();
    }

    public function deleteByUserId(int $idUsuario): void
    {
        $this->db->table($this->table)->where('id_usuario', $idUsuario)->delete();
    }
}
