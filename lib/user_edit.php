<?php
include_once(__DIR__ . '/funciones.php');
$id = $_GET['id'] ?? null;
if (!$id) die("ID no especificado.");

$user = buscarUsuarioPorId($id);
if (!$user) die("Usuario no encontrado.");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];
    $fecha = $_POST['fecha_alta'];

    if (!$nombre || !$email || !$rol || !$fecha) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no tiene un formato válido.';
    } else {
        actualizarUsuario($id, $nombre, $email, $rol, $fecha);
        header('Location: user_index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1>Editar usuario</h1>
    <?= renderFormularioUsuario('editar', $user, $error) ?>
</body>
</html>
