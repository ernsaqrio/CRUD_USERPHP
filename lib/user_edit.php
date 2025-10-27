<?php
include_once(__DIR__ . '/funciones.php');

$id = $_GET['id'] ?? null;
$user = $id ? obtenerUsuarioPorId($id) : null;

if (!$user) die("Usuario no encontrado.");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $rol = trim($_POST['rol']);
    $fecha = trim($_POST['fecha_alta']);
    $avatar = $_FILES['avatar'] ?? null;

    if (empty($nombre) || empty($email) || empty($rol) || empty($fecha)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Formato de email inválido.";
    } else {
        actualizarUsuario($id, $nombre, $email, $rol, $fecha, $avatar);
        header('Location: user_index.php');
        exit;
    }
}

echo renderHeader('Editar usuario');
?>
<h1>Editar usuario</h1>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <input type="text" name="rol" value="<?= htmlspecialchars($user['rol']) ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de alta</label>
        <input type="date" name="fecha_alta" value="<?= htmlspecialchars($user['fecha_alta']) ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Cambiar avatar (opcional)</label>
        <input type="file" name="avatar" class="form-control">
        <img src="../uploads/<?= htmlspecialchars($user['avatar']) ?>" width="100" class="mt-2 rounded">
    </div>
    <button class="btn btn-primary">Guardar cambios</button>
    <a href="user_index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?= renderFooter(); ?>
