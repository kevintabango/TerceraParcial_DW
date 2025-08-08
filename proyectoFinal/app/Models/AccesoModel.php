<?php namespace App\Models;

use CodeIgniter\Model;

class AccesoModel extends Model
{
    protected $table      = 'usuarios';  // Nombre de la tabla
    protected $primaryKey = 'id';

    protected $allowedFields = ['username', 'password'];

    // Función para obtener el usuario por su nombre de usuario
    public function obtenerUsuarioPorNombre($username)
    {
        return $this->where('username', $username)->first();
    }
}
