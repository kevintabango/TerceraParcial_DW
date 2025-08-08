<?php

namespace App\Models;
use CodeIgniter\Model;

class UserInsertModel extends Model
{
    // Definimos  de la tabla y la clave primaria
    protected $table = 'usuarios';
    protected $primaryKey = 'id';


// funcion para insertar usuarios atraves del sp 
    public function insertUser($nombre, $username, $password, $cedula)
    {
        $db = \Config\Database::connect();
        return $db->query("CALL SP_INSERT_USUARIOS(?, ?, ?, ?)", [
            $nombre,
            $username,
            $password,
            $cedula
        ]);
    }
// funcion para seleccionar usuarios atraves del sp
    public function SelectUser()
    {
        $db = \Config\Database::connect();
        $query = $db->query("CALL SP_SELECT_USUARIOS()");
        return $query->getResultArray();
    }
}
