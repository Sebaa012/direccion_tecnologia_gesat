<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'autenticacion.usuarios';
    protected $primaryKey = 'id_usuario';
    protected $allowedFields = [
        'id_usuario',
        'cedula',
        'nombre_u',
        'apellido_u',
        'correo_electronico',
        'password',
        'rol',
        'activo'
    ];


    public function getUsuario()
    {
        $usuario = $this->db->query("SELECT * FROM $this->table")->getResultArray();
        return $usuario;
    }

    public function setUsuario($data)
    {
        $this->db->table($this->table)->insert($data);
    }

    public function login($cedula, $password)
    {
        if ($cedula == null || $password == null) {
            return false;
        }


        $hash_password = $this->db->query("SELECT password FROM $this->table WHERE cedula = ?", [$cedula])->getRowArray();

        if ($hash_password == null) {
            return false;
        }

        $hash_password = $hash_password['password'];

    
        $usuario = $this->db->query("SELECT id_usuario,cedula,nombre_u,apellido_u,correo_electronico,rol FROM $this->table WHERE cedula = ?", [$cedula])->getRowArray();

        if (empty($usuario)) {
            return false;
        }

        if (password_verify($password, $hash_password)) {
            $this->db->query("UPDATE $this->table SET activo = '1' WHERE cedula = ?", [$cedula]);
            return $usuario;
        } else {
            return false;
        }
    }

    public function getTecnicos()
    {
        $tecnicos = $this->db->query("SELECT id_usuario, cedula, CONCAT(nombre_u, ' ', apellido_u) as nombre FROM $this->table WHERE rol = 'TECNICO'")->getResultArray();
        return $tecnicos;
    }

    public function getAdministradores(): array
    {
        return $this->db->query("SELECT id_usuario, cedula, CONCAT(nombre_u, ' ', apellido_u) as nombre FROM $this->table WHERE rol = 'ADMINISTRADOR'")->getResultArray();
    }

    public function logout($cedula)
    {
        $this->db->table($this->table)->update(['activo' => '0'], ['cedula' => $cedula]);
    }

     public function getUser($id_usuario)
    {
        return $this->find($id_usuario);
    }

    public function updateUser($id_usuario, $data)
    {
        return $this->update($id_usuario, $data);
    }

    public function deleteUser($id_usuario)
    {
        return $this->delete($id_usuario);
    }
}

