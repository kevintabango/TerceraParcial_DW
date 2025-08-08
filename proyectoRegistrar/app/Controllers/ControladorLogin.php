<?php

namespace App\Controllers;

use App\Models\UserModel;

class ControladorLogin extends BaseController

{ // funcion donde muestra el formulario login
    public function index()
    {
        return view('login');
    }
    // funcion donde valida las credenciales  del usuario
    public function auth()
    {
        $session = session();
        $model = new UserModel();
        // obteniendo el nombre de usuario y la contraseña del formulario
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        // verificando si el usuario existe en la base de datos
        $user = $model->getUserByUsername($username);
        // si el usuario existe, verifica la contraseña
        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'isLoggedIn'  => true,
            ]);
            // si las credenciales son correctas, redirige al dashboard
            return redirect()->to('/dashboard');
            //si las credenciales son incorrectas, muestra un mensaje 
        } else {
            return redirect()->back()->with('error', 'Usuario o contraseña incorrectos.');
        }
    }
    //funcion de cerrar sesión
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
