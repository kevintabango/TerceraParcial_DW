<?php namespace App\Controllers;

use App\Models\AccesoModel; 
use CodeIgniter\Controller;

class LoginController extends Controller
{
    // funcion para mostrar el formulario login
    public function index()
    {
        return view('login');
    }

    // funcion para autenticar al usuario
    public function autenticar()
    {
        $accesoModel = new AccesoModel();  

        // Validación de entrada
        $validar = $this->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (!$validar) {
            return redirect()->to('/acceso')->withInput();
        }

        // Obtenemos los  datos del formulario
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Buscamos  el usuario en la base de datos
        $usuario = $accesoModel->obtenerUsuarioPorNombre($username);

        // Verifica la contraseña
        if ($usuario && $usuario['password'] === $password) {
            session()->set([
                'usuario'    => $usuario['username'],
                'isLoggedIn' => true 
            ]);
            // si las credenciales son correctas, redirige al formulario de  inicio
            return redirect()->to('/inicio');
        } else {
            //sino nos muestra un mensaje de credenciales incorrectas
            return redirect()->to('/acceso')->with('error', 'Credenciales incorrectas');
        }
    }
}
