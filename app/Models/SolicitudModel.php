<?php

namespace App\Models;

use CodeIgniter\Model;

class SolicitudModel extends Model
{
    protected $table = 'bitacoras.solicitudes';
    protected $primaryKey = 'id_solicitud';
    protected $allowedFields = [
        'id_solicitud',
        'tipo_solicitud',
        'departamento',
        'oficina',
        'descripcion',
        'nombre_solicitante',
        'telefono',
        'fecha_soli',
        'fecha_res',
        'estado',
    ];

    protected $createdField = 'fecha_soli';
    protected $updatedField = 'fecha_res';


    public function setSolicitud($data){

        $solicitud = $this->db->table($this->table)->insert($data);

        $re_solicitud = $this->db->query("SELECT id_solicitud, nombre_solicitante, tipo_solicitud, descripcion, fecha_soli
            FROM {$this->table} WHERE nombre_solicitante = ? ORDER BY fecha_soli DESC LIMIT 1
        ", [$data['nombre_solicitante']])->getRowArray();
        //var_dump($re_solicitud);die();

        if ($solicitud) {
            return $re_solicitud;
        } else {
            // Log del error
            log_message('error', 'Error al insertar: ' . $this->db->error());
            return false;
        }

    }

    public function setSolicitudResolucion($id_solicitud, $data){

        $estado = $data['estado'];
        //var_dump($estado); die();
        $fecha_res = date('Y-m-d H:i:s');

        $resSolicitud = $this->db->query(
            "UPDATE {$this->table} SET estado = ?, fecha_res = ? WHERE id_solicitud = ?",
            [$estado, $fecha_res, $id_solicitud]
        );

    }

    public function getSolicitudes(){
        $solicitudes = $this->db->table($this->table)->where('estado', 'PENDIENTE')->orWhere('estado', 'EN ATENCIÓN')->orderBy('fecha_soli', 'DESC')->get();
        return $solicitudes->getResultArray();
    }

    /*public function getSolicitudesUsers(){
        $solicitudes = $this->db->table($this->table)->where('estado', 'PENDIENTE')->orWhere('estado', 'EN ATENCIÓN')->orderBy('fecha_soli', 'DESC')->get();
        return $solicitudes->getResultArray();
        }*/

    public function getSolicitud($id_solicitud){
        return $this->db->query("SELECT * FROM {$this->table} WHERE id_solicitud = ?", [$id_solicitud])->getRowArray();
    }

    public function getCountSolicitud($id_solicitud){
        return $this->db->query("
            SELECT COUNT(id_solicitud) as conteo
            FROM {$this->table} WHERE id_solicitud = ?",
        [$id_solicitud])->getRowArray();

    }


    public function getSolicitudesReasignacion(){
        $solicitudes = $this->db->query(
            "SELECT a.id_solicitud, a.desc_resolucion, CONCAT(u.nombre_u, ' ', u.apellido_u) as nombre_tecnico, s.departamento, s.tipo_solicitud, s.nombre_solicitante as solicitante, a.estado
            FROM {$this->table} s
            INNER JOIN bitacoras.asignaciones a ON s.id_solicitud = a.id_solicitud
            INNER JOIN autenticacion.usuarios u ON a.tecnico = u.id_usuario
            WHERE a.estado IN ('NO RESUELTO', 'PENDIENTE', 'ASIGNADO')"
        )->getResultArray();
        return $solicitudes;
    }

    public function getBitacoraSolicitudes($fecha_hoy){
        $bitacora = $this->db->query(
            "SELECT s.departamento, s.tipo_solicitud, a.estado, s.descripcion, CONCAT(u.nombre_u, ' ', u.apellido_u) AS tecnico
                FROM {$this->table} s
                JOIN bitacoras.asignaciones a ON a.id_solicitud = s.id_solicitud
                JOIN autenticacion.usuarios u ON u.id_usuario = a.tecnico
                WHERE fecha_soli >= (?::timestamp - INTERVAL '8 hours')
                AND a.estado IN ('RESUELTO', 'NO RESUELTO', 'ASIGNADO', 'REASIGNADO') OR s.estado IN ('EN ATENCIÓN', 'PENDIENTE')
                ORDER BY s.id_solicitud",
            [$fecha_hoy]
        )->getResultArray();

        log_message('info', 'Consulta de bitácora ejecutada: ' . $this->db->getLastQuery());
        return $bitacora;
    }

    public function getSolicitudesMensual($mes){
        $year = intval (date('Y'));
        //var_dump($year);die();
        $reporte = $this->db->query(
            "SELECT id_solicitud, departamento, nombre_solicitante, fecha_soli, fecha_res, estado
            FROM {$this->table}
            WHERE EXTRACT(MONTH FROM fecha_soli) = ? AND EXTRACT(YEAR FROM fecha_soli) = ?
            ORDER BY id_solicitud;",[$mes, $year]
        )->getResultArray();
        log_message('info', 'Consulta de solicitudes del mes seleccionado: ' . $this->db->getLastQuery());
        return $reporte;
    }


}

?>
