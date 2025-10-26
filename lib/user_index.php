<?php
$file = __DIR__ ."/../data/users.csv";
$users = [];

if (file_exists($file) && ($handle = fopen($file,"r")) !== false) {
    $headers = fgetcsv($handle);
    while (($data = fgetcsv($handle)) !== false) {
        $users[] = array_combine($headers, $data);
    }
    fclose($handle);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1 class="mb-4">Usuarios registrados</h1>
    <a href="user_create.php" class="btn btn-success mb-3">Crear usuario</a>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Fecha de alta</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="6" class="text-center">No hay usuarios registrados.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['nombre']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['rol']) ?></td>
                        <td><?= htmlspecialchars($user['fecha_alta']) ?></td>
                        <td>
                            <a href="user_info.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-info">Ver usuario</a>
                            <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">Editar usuario</a>
                            <a href="user_delete.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">Eliminar usuario</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>