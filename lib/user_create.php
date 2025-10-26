<?php
$file = __DIR__ . '/../data/users.csv';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $rol = trim($_POST['rol']);
    $fecha_alta = date('Y-m-d');

    if ($nombre === '' || $email === '' || $rol === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no tiene un formato válido.';
    } else {
        $users = [];
        if (file_exists($file) && ($handle = fopen($file, 'r')) !== false) {
            $headers = fgetcsv($handle);
            while (($data = fgetcsv($handle)) !== false) {
                $users[] = array_combine($headers, $data);
            }
            fclose($handle);
        }

        if (empty($users)) {
            $handle = fopen($file, 'w');
            fputcsv($handle, ['id', 'nombre', 'email', 'rol', 'fecha_alta']);
        } else {
            $handle = fopen($file, 'a');
        }

        $nextId = empty($users) ? 1 : max(array_column($users, 'id')) + 1;
        $newUser = [$nextId, $nombre, $email, $rol, $fecha_alta];
        fputcsv($handle, $newUser);
        fclose($handle);

        header('Location: user_index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1>Crear nuevo usuario</h1>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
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
        <button class="btn btn-primary">Guardar</button>
        <a href="user_index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
