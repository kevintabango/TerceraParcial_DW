<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserInsertModel;

class Dashboard extends BaseController
{

    // funcion para mostrar la vista del dashboard(Formulario de registro de usuario)
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión primero.');
        }
    
        // Lógica de dashboard
        $model = new UserInsertModel();
        $data['usuarios'] = $model->SelectUser();
        return view('dashboard', $data);
    }
    // Función para guardar el usuario en la base de datos
    public function save()
{
    // Crear una instancia del modelo UserInsertModel
    $model = new UserInsertModel();

    // Obtener los datos del formulario
    $nombre   = $this->request->getPost('nombre');
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    $cedula   = $this->request->getPost('cedula');

    // Validar que el campo cedula no esté vacío
    if (empty($cedula)) {
        return redirect()->back()->with('error', 'El campo Cédula es obligatorio')->withInput();
    }

    // Llamar al procedimiento almacenado para insertar el usuario
    $result = $model->insertUser($nombre, $username, password_hash($password, PASSWORD_DEFAULT), $cedula);

    // Verificar si la inserción fue exitosa
    if ($result) {
        return redirect()->to('/dashboard')->with('mensaje', 'Usuario registrado con éxito');
    } else {
        return redirect()->back()->with('error', 'Hubo un error al registrar el usuario');
    }
}

    // funcion para eliminar un usuario
    public function delete($id)
    {
        $model = new UserInsertModel();

        // Contar cuántos usuarios hay
        $usuarios = $model->SelectUser();

        /* utlizamos un metodo count para contar los usuarios , si numeros de usuarios es menor o igual a 1, no se permite eliminar el usuario
     y nos muestra u mensaje 
       Si hay más de un usuario, se procede a eliminar el usuario seleccionado.
     */
        if (count($usuarios) <= 1) {
            // No permitir borrar el último usuario
            return redirect()->to('/dashboard')->with('error', 'No se puede eliminar el último usuario del sistema.');
        }

        // Elimina el  usuario  por su id 
        $db = \Config\Database::connect();
        $db->table('usuarios')->delete(['id' => $id]);

        return redirect()->to('/dashboard');
    }
    //funcion para cerrar sesión, nos redirige a la vista de login
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
