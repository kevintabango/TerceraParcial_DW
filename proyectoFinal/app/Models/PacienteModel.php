<?php

namespace App\Models;

use CodeIgniter\Model;

class PacienteModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'Paciente';

   //funcion para crear r un paciente con el procedimiento almacenado
    public function insertarPaciente($data)
    {
        $db = \Config\Database::connect();

        $query = "CALL SP_INSERT_PACIENTE(?, ?, ?, ?, ?, ?, ?)";
        $db->query($query, [
            $data['nombre'],
            $data['apellido'],
            $data['fecha_nacimiento'],
            $data['genero'],
            $data['direccion'],
            $data['telefono'],
            $data['email']
        ]);
    }
    // Método para obtener pacientes usando SP
    public function obtenerPacientes()
    {
        $db = \Config\Database::connect();

        $query = $db->query("CALL SP_SELECT_PACIENTE()");

        // Obtener resultados en array de objetos
        $result = $query->getResult();

        $query->freeResult();
        while ($db->connID->more_results() && $db->connID->next_result()) {}
    
        return $result;  // Esto debe ser un array o un objeto iterable
       
    }
}
