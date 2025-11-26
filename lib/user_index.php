<?php
require_once __DIR__ . '/funciones.php';
$usuarios = obtenerTodosUsuarios();

renderHeader('Listado de usuarios');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Usuarios</h1>
    <a href="user_create.php" class="btn btn-success">Crear usuario</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr><th>Avatar</th><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php if (empty($usuarios)): ?>
        <tr><td colspan="7" class="text-center">No hay usuarios registrados.</td></tr>
    <?php else: ?>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><img src="<?= avatarUrl($u['avatar']) ?>" width="48" class="rounded-circle" alt="avatar"></td>
                <td><?= htmlspecialchars($u['id']) ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['rol']) ?></td>
                <td><?= htmlspecialchars($u['fecha_alta']) ?></td>
                <td>
                    <a href="user_info.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-info">Ver</a>
                    <a href="user_edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="user_delete.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar usuario #<?= $u['id'] ?>?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php renderFooter(); ?>
