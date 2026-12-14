<?php

namespace App\Models;
use CodeIgniter\Model;

class EventLogModel extends Model{

    protected $table = 'eventos.logs_eventos';

    protected $primaryKey = 'id_evento';
    protected $allowedFields = [
        'id_evento',
        'fecha_evento',
        'ruta',
        'accion',
        'id_usuario',
        'id_session'
    ];

    protected $createdField = 'fecha_evento';

    public function setLogEvento($data){

        return $this->insert($data);

    }

}

?>
