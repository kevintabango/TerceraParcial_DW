<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Consultorio Médico</title>

    <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?= base_url('public/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/css/styles.css') ?>">

</head>

<body>

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="login-container shadow-lg">

            <div class="icon-container">
                <i class="bi bi-heart-pulse"></i>
            </div>

            <div class="login-header">
                <h2>Iniciar Sesión</h2>
            </div>
            <!-- Mensaje de error si las credenciales son incorectas -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            <!-- Formulario de inicio de sesión -->
            <!-- ruta donde valida la credenciales -->
            <form method="post" action="<?= base_url('/login/auth') ?>">
                <!-- Campo para el nombre de usuario : tabango-->
                <div class="mb-3">
                    <label for="username" class="form-label">Usuario</label>
                    <input type="text" class="form-control" name="username" id="username" required />
                </div>
                <div class="mb-3">
                    <!-- Campo para la contraseña: 1234-->
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="password" id="password" required />
                </div>
                <!-- Botón de inicio de sesión -->
                <button type="submit" class="btn btn-custom w-100">Entrar</button>
            </form>
            <div class="text-center mt-3">
                <small class="text-muted">Consultorio Médico - Sistema de Gestión</small>
            </div>

        </div>
    </div>

    <!-- link de Bootstrap JSr-->
<script  src="<?=base_url("public/js/bootstrap.bundle.min.js")?>"></script>
</body>

</html>