<?php

namespace App\Models;
use CodeIgniter\Model;

class SessionLogsModel extends Model {
    protected $table = 'eventos.session_logs';

    protected  $primaryKey = 'id_log';
    protected  $allowedFields = [
        'id_log',
        'fecha_log',
        'id_usuario',
        'nombre_usuario',
        'rol',
        'fecha_unlog'
    ];

    protected $createdField = 'fecha_log';
    protected $updatedField = 'fecha_unlog';

    public function setSessionLog($id_usuario, $nombre_usuario, $rol){

        $data = [
            'id_usuario' => $id_usuario,
            'fecha_log' => date('Y-m-d H:i:s'),
            'nombre_usuario' => $nombre_usuario,
            'rol' => $rol
        ];

        return $this->insert($data);

        log_message('info', 'Consulta de solicitudes del session_log: ' . $this->db->getLastQuery());

    }

    public function getSessionId($id_usuario){
        $id_session = $this->db->query("SELECT id_session FROM {$this->table} WHERE id_usuario = ? ORDER BY fecha_log DESC LIMIT 1", [$id_usuario])->getResultArray();
        return $id_session[0];
    }

    public function setSessionUnlog($id_session){
        $this->db->query("
            UPDATE {$this->table} SET fecha_unlog = NOW() WHERE id_session = ?
        ", [$id_session]);
    }



}
?>
