<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Lista de Usuarios</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('public/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/css/dashboard.css') ?>">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">
        <div class="container">
            <!-- almacena el nombre de usuario en la sesión-->
            <span class="navbar-brand mb-0 h1">Bienvenido, <?= session('username') ?></span>
            <div class="ms-auto">
                <!-- Botón para cerrar sesión -->
                <a href="<?= base_url('/login') ?>" class="btn btn-outline-light">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container">

        <!--formulario de Registro de usuario -->
        <div class="form-container">
    <h4 class="text-center">Registrar usuario</h4>
    <!--ruta donde se guarda el usuario -->
    <form action="<?= base_url('dashboard/save') ?>" method="post" autocomplete="off">
        <!-- Campos del formulario -->
        <div class="mb-2">
            <label for="nombre" class="form-label mb-1">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required />
        </div>
        <!-- Campo para el nombre de usuario -->
        <div class="mb-2">
            <label for="username" class="form-label mb-1">Usuario</label>
            <input type="text" name="username" id="username" class="form-control" required />
        </div>
        <!-- Campo para la contraseña -->
        <div class="mb-2">
            <label for="password" class="form-label mb-1">Contraseña</label>
            <input type="text" name="password" id="password" class="form-control" required />
        </div>
        <div class="mb-3">
            <label for="cedula" class="form-label mb-1">Cédula</label>
            <input type="text" name="cedula" id="cedula" class="form-control" required />
        </div>
        <!-- Botón para registrar usuario -->
        <div class="d-grid">
            <button type="submit" class="btn btn-custom">Registrar</button>
        </div>
    </form>
</div>

        <!-- Mensaje de error -->
        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center">
            <?= session()->getFlashdata('error') ?>
        </div>
        <?php endif; ?>

        <!-- Tabla de lista de usuarios -->
        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white text-center fw-semibold">
                Lista de usuarios
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Usuario</th>
                                <th>Contraseña</th>
                                <th>Cédula</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- $usuarios es un array que contiene los datos de los usuarios -->
                            <?php foreach ($usuarios as $user): ?>
                                <!-- Mostrar cada usuario en una fila de la tabla -->
                            <tr>
                                <td class="text-center"><?= esc($user['id']) ?></td>
                                <td><?= esc($user['nombre']) ?></td>
                                <td><?= esc($user['username']) ?></td>
                                <td><?= esc($user['password']) ?></td>
                                <td><?= esc($user['cedula']) ?></td>
                                <td class="text-center">
                                    <!-- ruta para eliminar un usuario y un mensaje para confirmar si desea elimininar -->
                                    <form action="<?= base_url('dashboard/delete/' . $user['id']) ?>" method="post" 
                                        onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');" 
                                        class="d-inline">
                                        <!-- Botón para eliminar un usuario -->
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash-fill"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <!-- si no hay usuarios -->
                            <?php if (empty($usuarios)): ?>
                            <tr>
                                <!-- Mensaje si no hay usuarios registrados -->
                                <td colspan="6" class="text-center text-muted py-3">
                                    No hay usuarios registrados
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>



    <!-- Bootstrap JS -->
  <script src="<?= base_url('public/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>
