<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PacienteModel;

class InicioController extends Controller
{
    //funcion para mostrar el formulario de inicio
    public function index()

    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/acceso')->with('error', 'Debes iniciar sesión primero');
        }

        $model = new PacienteModel();
        $data['pacientes'] = $model->obtenerPacientes();

        return view('inicio', $data);
    }
    //funcion para registrar  un paciente
    public function guardarPaciente()
    {
        if (!session()->has('usuario')) {
            return redirect()->to('/acceso');
        }
        //llamamos al metodo insertarPaciente del modelo PacienteModel
        $model = new PacienteModel();
        //obtener los datos del formulario
        $data = [
            'nombre'           => $this->request->getPost('nombre'),
            'apellido'         => $this->request->getPost('apellido'),
            'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
            'genero'           => $this->request->getPost('genero'),
            'direccion'        => $this->request->getPost('direccion'),
            'telefono'         => $this->request->getPost('telefono'),
            'email'            => $this->request->getPost('email'),
        ];

        $model->insertarPaciente($data);

        return redirect()->to('/inicio')->with('mensaje', 'Paciente registrado con éxito');
    }
    //funcion para eliminar un paciente
    public function eliminarPaciente($id)
    {
        if (!session()->has('usuario')) {
            return redirect()->to('/acceso');
        }

        $model = new \App\Models\PacienteModel();
        $model->delete($id);
        return redirect()->to('/inicio')->with('mensaje', 'Paciente eliminado con éxito');
    }
    //funcion para cerrar sesión, nos redirige a la vista de login
    public function salir()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
