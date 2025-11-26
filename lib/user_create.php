<?php
require_once __DIR__ . '/funciones.php';
$error = '';
$old = ['nombre'=>'','email'=>'','rol'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nombre'] = trim($_POST['nombre'] ?? '');
    $old['email']  = trim($_POST['email'] ?? '');
    $old['rol']    = trim($_POST['rol'] ?? '');
    $clave = trim($_POST['clave'] ?? '');

    if ($old['nombre'] === '' || $old['email'] === '' || $old['rol'] === '' || $clave === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Email con formato inválido.';
    } else {

        $avatarFilename = procesarUploadAvatar($_FILES['avatar'] ?? null);
        if ($avatarFilename === null) $avatarFilename = 'default.png';

        try {
            crearUsuarioBD($old['nombre'], $old['email'], $old['rol'], $clave, $avatarFilename);
            header('Location: user_index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al crear usuario: ' . $e->getMessage();
        }
    }
}

renderHeader('Crear usuario');
?>
<h1>Crear usuario</h1>

<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="w-75">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" value="<?= htmlspecialchars($old['nombre']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="rol" class="form-select" required>
            <option value="">Seleccionar...</option>
            <option value="administrador" <?= $old['rol']==='administrador' ? 'selected':'' ?>>administrador</option>
            <option value="editor" <?= $old['rol']==='editor' ? 'selected':'' ?>>editor</option>
            <option value="visitante" <?= $old['rol']==='visitante' ? 'selected':'' ?>>visitante</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="clave" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Avatar (opcional)</label>
        <input type="file" name="avatar" class="form-control">
    </div>
    <button class="btn btn-primary">Crear</button>
    <a href="user_index.php" class="btn btn-secondary">Volver</a>
</form>

<?php renderFooter(); ?>
