<?php
include_once(__DIR__ . '/funciones.php');

$id = $_GET['id'] ?? null;
$user = $id ? obtenerUsuarioPorId($id) : null;

if (!$user) die("Usuario no encontrado.");

echo renderHeader('Información del usuario');
?>
<h1>Detalles del usuario</h1>
<?= renderUserCard($user) ?>
<ul class="list-group mb-3">
    <li class="list-group-item"><strong>ID:</strong> <?= $user['id'] ?></li>
    <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
    <li class="list-group-item"><strong>Rol:</strong> <?= htmlspecialchars($user['rol']) ?></li>
    <li class="list-group-item"><strong>Fecha de alta:</strong> <?= htmlspecialchars($user['fecha_alta']) ?></li>
</ul>
<a href="user_index.php" class="btn btn-secondary">Volver</a>
<?= renderFooter(); ?>
