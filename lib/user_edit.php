<?php
$file = __DIR__ . '/../data/users.csv';

$users = [];
if (($handle = fopen($file, 'r')) !== false) {
    while (($data = fgetcsv($handle)) !== false) {
        if (count($data) >= 5) {
            $users[] = $data;
        }
    }
    fclose($handle);
}

$id = isset($_GET['id']) ? trim($_GET['id']) : null;
if (!$id) {
    die("ID de usuario no especificado.");
}

$foundIndex = null;
foreach ($users as $index => $user) {
    if ((int)$user[0] === (int)$id) {
        $foundIndex = $index;
        break;
    }
}

if ($foundIndex === null) {
    die("Usuario no encontrado.");
}

$foundUser = $users[$foundIndex];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $rol = trim($_POST['rol']);
    $fecha = trim($_POST['fecha_alta']);

    if (empty($nombre) || empty($email) || empty($rol) || empty($fecha)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El formato del email no es válido.";
    } else {
        $users[$foundIndex] = [$id, $nombre, $email, $rol, $fecha];

        if (($handle = fopen($file, 'w')) !== false) {
            foreach ($users as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }

        header('Location: user_index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2>Editar Usuario</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($foundUser[1]) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($foundUser[2]) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rol</label>
            <input type="text" name="rol" value="<?= htmlspecialchars($foundUser[3]) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de alta</label>
            <input type="date" name="fecha_alta" value="<?= htmlspecialchars($foundUser[4]) ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="user_index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
