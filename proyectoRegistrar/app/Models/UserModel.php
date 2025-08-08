<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{

    protected $table = 'usuarios';
    protected $allowedFields = ['username', 'password'];
    protected $useTimestamps = false;
    
// funcion para buscar un usuario por su nombre de usuario
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
