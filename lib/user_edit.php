<?php
require_once __DIR__ . '/funciones.php';
$id = $_GET['id'] ?? null;
if (!$id) die('ID no especificado.');

$user = obtenerUsuario($id);
if (!$user) die('Usuario no encontrado.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $rol    = trim($_POST['rol'] ?? '');
    $fecha  = trim($_POST['fecha_alta'] ?? '');

    if ($nombre === '' || $email === '' || $rol === '' || $fecha === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email con formato inválido.';
    } else {
        // Procesar avatar (si llega uno nuevo)
        $nuevoAvatar = procesarUploadAvatar($_FILES['avatar'] ?? null);
        if ($nuevoAvatar === null) $nuevoAvatar = null; // no cambiado
        // Actualizar BD
        try {
            actualizarUsuarioBD($id, $nombre, $email, $rol, $fecha, $nuevoAvatar);
            // Actualizar clave opcional (si se rellena)
            if (!empty($_POST['clave'])) {
                actualizarClaveBD($id, $_POST['clave']);
            }
            header('Location: user_index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al guardar: ' . $e->getMessage();
        }
    }
}

renderHeader('Editar usuario');
?>
<h1>Editar usuario #<?= htmlspecialchars($user['id']) ?></h1>

<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="w-75">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" value="<?= htmlspecialchars($user['nombre']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="rol" class="form-select" required>
            <option value="">Seleccionar...</option>
            <option value="administrador" <?= $user['rol']==='administrador' ? 'selected':'' ?>>administrador</option>
            <option value="editor" <?= $user['rol']==='editor' ? 'selected':'' ?>>editor</option>
            <option value="visitante" <?= $user['rol']==='visitante' ? 'selected':'' ?>>visitante</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de alta</label>
        <input type="date" name="fecha_alta" value="<?= htmlspecialchars($user['fecha_alta']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Cambiar avatar (opcional)</label>
        <input type="file" name="avatar" class="form-control">
        <div class="mt-2">
            <img src="<?= avatarUrl($user['avatar']) ?>" width="120" class="rounded">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Cambiar contraseña (opcional)</label>
        <input type="password" name="clave" class="form-control">
    </div>

    <button class="btn btn-primary">Guardar</button>
    <a href="user_index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php renderFooter(); ?>
