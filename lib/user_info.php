<?php
include_once(__DIR__ . '/funciones.php');
$id = $_GET['id'] ?? null;
$user = $id ? buscarUsuarioPorId($id) : null;
if (!$user) die("Usuario no encontrado.");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información del usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1>Detalles del usuario</h1>
    <ul class="list-group">
        <li class="list-group-item"><strong>ID:</strong> <?= $user['id'] ?></li>
        <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars($user['nombre']) ?></li>
        <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
        <li class="list-group-item"><strong>Rol:</strong> <?= htmlspecialchars($user['rol']) ?></li>
        <li class="list-group-item"><strong>Fecha de alta:</strong> <?= htmlspecialchars($user['fecha_alta']) ?></li>
    </ul>
    <a href="user_index.php" class="btn btn-secondary mt-3">Volver</a>
</body>
</html>
