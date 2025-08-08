<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Pacientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--link de bootstrap CSS-->
    <link rel="stylesheet" href="<?= base_url('public/css/bootstrap.min.css') ?>">
    <!--link de estilos personalizados-->
    <link rel="stylesheet" href="<?= base_url('public/css/inicio.css') ?>">
</head>
<body>
    <div class="container form-container">
        <div class="card">
            <h2 class="text-center text-primary">Registrar Paciente</h2>
            <!-- Mensaje de éxito al registrar un paciente -->
            <?php if (session()->getFlashdata('mensaje')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('mensaje') ?>
                </div>
            <?php endif; ?>
            <form action="<?= base_url('/inicio') ?>" method="post">
                <div class="mb-2">
                    <label class="form-label">Nombre:</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Apellido:</label>
                    <input type="text" name="apellido" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Fecha de Nacimiento:</label>
                    <input type="date" name="fecha_nacimiento" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Género:</label>
                    <select name="genero" class="form-select" required>
                        <option value="">Seleccionar...</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label">Dirección:</label>
                    <input type="text" name="direccion" class="form-control">
                </div>

                <div class="mb-2">
                    <label class="form-label">Teléfono:</label>
                    <input type="text" name="telefono" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de pacientes -->
    <div class="container table-container">
        <div class="card p-4">
            <h3 class="text-primary mb-4">Lista de Pacientes Registrados</h3>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <!-- Encabezados de la tabla -->
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Fecha Nac.</th>
                            <th>Direccion</th>
                            <th>Telefono</th>
                            <th>Género</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!--vemos si hay pacientes registrados-->
                        <?php if (!empty($pacientes)): ?>
                            <!--usamos un foreach para recorrer los pacientes y mostrar sus datos-->
                            <?php foreach ($pacientes as $p): ?>
                                <tr>
                                    <td><?= esc($p->id) ?></td>
                                    <td><?= esc($p->nombre) ?></td>
                                    <td><?= esc($p->apellido) ?></td>
                                    <td><?= esc($p->fecha_nacimiento) ?></td>
                                    <td><?= esc($p->direccion) ?></td>
                                    <td><?= esc($p->telefono) ?></td>
                                    <td><?= esc($p->genero) ?></td>
                                    <td><?= esc($p->email) ?></td>
                                    <!-- Botón para eliminar paciente -->
                                    <td>
                                        <a href="<?= base_url('/inicio/' . $p->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este paciente?');">Eliminar</a>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Si no hay pacientes, mostramos un mensaje -->
                            <tr>
                                <td colspan="6" class="text-center text-muted">No hay pacientes registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="<?= base_url("public/js/bootstrap.bundle.min.js") ?>"></script>

</body>

</html>