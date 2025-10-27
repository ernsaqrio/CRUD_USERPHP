<?php
include_once(__DIR__ . '/funciones.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $rol = trim($_POST['rol']);
    $avatar = $_FILES['avatar'] ?? null;

    if ($nombre === '' || $email === '' || $rol === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no tiene un formato válido.';
    } else {
        crearUsuario($nombre, $email, $rol, $avatar);
        header('Location: user_index.php');
        exit;
    }
}

echo renderHeader('Crear usuario');
?>
<h1>Crear nuevo usuario</h1>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="rol" class="form-select">
            <option value="">Seleccionar...</option>
            <option>administrador</option>
            <option>editor</option>
            <option>visitante</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Avatar</label>
        <input type="file" name="avatar" class="form-control">
    </div>
    <button class="btn btn-primary">Guardar</button>
    <a href="user_index.php" class="btn btn-secondary">Volver</a>
</form>
<?= renderFooter(); ?>
