<?php
include_once(__DIR__ . '/funciones.php');
$users = leerUsuarios();

echo renderHeader('Listado de usuarios');
?>
<h1 class="mb-4">Usuarios registrados</h1>
<a href="user_create.php" class="btn btn-success mb-3">Crear usuario</a>
<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha de alta</th><th>Avatar</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($users)): ?>
        <tr><td colspan="7" class="text-center">No hay usuarios registrados.</td></tr>
    <?php else: ?>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['nombre']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['rol']) ?></td>
            <td><?= htmlspecialchars($user['fecha_alta']) ?></td>
            <td><img src="../uploads/<?= htmlspecialchars($user['avatar']) ?>" width="50" class="rounded-circle"></td>
            <td>
                <a href="user_info.php?id=<?= $user['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="user_delete.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
<?= renderFooter(); ?>
