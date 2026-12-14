<?php
namespace App\Models;
use CodeIgniter\Model;

class AsignateModel extends Model
{
    protected $table = 'bitacoras.asignaciones';
    protected $table_2 = 'bitacoras.solicitudes';
    protected $primaryKey = 'id_asignacion';


    protected $allowedFields = [
        'tecnico',
        'id_solicitud',
        'asignante',
        'estado',
        'fecha_asig'
    ];

    protected $createdField = 'fecha_asig';
    protected $updatedField = 'fecha_resol';

    public function setAsignacion($tecnico, $id_solicitud, $asignante)
    {
        $data = [
            'tecnico' => $tecnico,
            'id_solicitud' => $id_solicitud,
            'asignante' => $asignante,
            'estado' => 'ASIGNADO',
            'fecha_asig' => date('Y-m-d H:i:s')
        ];

        return $this->insert($data);
    }

    public function getAsignaciones($id_tecnico){

        $misAsignaciones = $this->db->query(
            "SELECT a.id_asignacion, s.id_solicitud, s.tipo_solicitud, s.departamento, s.piso, s.nombre_solicitante, s.descripcion, s.fecha_soli/*, (SELECT CONCAT(nombre_u, ' ', apellido_u) FROM {table} WHERE id_usuario = a.asignante) AS asignante*/
            FROM {$this->table} a INNER JOIN {$this->table_2} s ON a.id_solicitud = s.id_solicitud
            WHERE a.tecnico = ? AND a.estado = 'ASIGNADO' AND s.estado = 'EN ATENCIÓN' ORDER BY s.fecha_soli ASC", [$id_tecnico])->getResultArray();

        return $misAsignaciones;

    }

    public function updateAsignacion($id_ticket, $data)
    {
        if($data['cont'] == '1'){
            $this->db->query("UPDATE {$this->table} SET estado = ?,  desc_resolucion = ?, fecha_resol = ?  WHERE id_solicitud = ?",[$data['estado'], $data['desc_resolucion'], $data['fecha_res'], $id_ticket]);
        }else if($data['cont'] == '0'){
            $this->db->query("UPDATE {$this->table} SET estado = ?,  desc_resolucion = ?, fecha_esc = ?  WHERE id_solicitud = ?",[$data['estado'], $data['desc_resolucion'], $data['fecha_esc'], $id_ticket]);
        }else if($data['cont'] == '2'){
            $this->db->query("UPDATE {$this->table} SET estado = ?, fecha_rea = ? WHERE id_solicitud = ?",[$data['estado'], $data['fecha_rea'], $id_ticket]);
        }

        log_message('debug', "Última consulta de actualización: ". $this->db->getLastQuery());
        //return $updateAsignacion;
    }

    public function getInvolucradosPorSolicitud(int $id_solicitud): array
    {
        $rows = $this->db->query(
            "SELECT tecnico, asignante FROM {$this->table} WHERE id_solicitud = ?",
            [$id_solicitud]
        )->getResultArray();

        $ids = [];
        foreach ($rows as $row) {
            if (! empty($row['tecnico'])) {
                $ids[] = (int) $row['tecnico'];
            }
            if (! empty($row['asignante'])) {
                $ids[] = (int) $row['asignante'];
            }
        }

        return array_values(array_unique($ids));
    }
}





?>
