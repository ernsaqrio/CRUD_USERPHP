<?php
include_once(__DIR__ . '/funciones.php');
$usuarios = cargarUsuarios();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1 class="mb-4">Usuarios registrados</h1>
    <a href="user_create.php" class="btn btn-success mb-3">Crear usuario</a>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha de alta</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?= renderTablaUsuarios($usuarios) ?>
        </tbody>
    </table>
</body>
</html>
