<?php
require_once __DIR__ . '/funciones.php';
$id = $_GET['id'] ?? null;
if (!$id) die('ID no especificado.');

$user = obtenerUsuario($id);
if (!$user) die('Usuario no encontrado.');

renderHeader('Info usuario');
?>
<h1>Usuario #<?= htmlspecialchars($user['id']) ?></h1>

<div class="row">
    <div class="col-md-4">
        <img src="<?= avatarUrl($user['avatar']) ?>" alt="avatar" class="img-fluid rounded mb-3">
    </div>
    <div class="col-md-8">
        <ul class="list-group">
            <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars($user['nombre']) ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
            <li class="list-group-item"><strong>Rol:</strong> <?= htmlspecialchars($user['rol']) ?></li>
            <li class="list-group-item"><strong>Fecha de alta:</strong> <?= htmlspecialchars($user['fecha_alta']) ?></li>
        </ul>
        <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn btn-warning mt-3">Editar</a>
        <a href="user_index.php" class="btn btn-secondary mt-3">Volver</a>
    </div>
</div>

<?php renderFooter(); ?>
