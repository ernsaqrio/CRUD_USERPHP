<?php
//inicializacion
define('USER_CSV', __DIR__ . '/../data/users.csv');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

//logica negocio
function leerUsuarios() {
    $users = [];
    if (!file_exists(USER_CSV)) return $users;

    if (($handle = fopen(USER_CSV, 'r')) !== false) {
        $headers = fgetcsv($handle);
        while (($data = fgetcsv($handle)) !== false) {
            $users[] = array_combine($headers, $data);
        }
        fclose($handle);
    }
    return $users;
}

function guardarUsuarios($users) {
    $handle = fopen(USER_CSV, 'w');
    fputcsv($handle, ['id','nombre','email','rol','fecha_alta','avatar']);
    foreach ($users as $user) {
        fputcsv($handle, [
            $user['id'],
            $user['nombre'],
            $user['email'],
            $user['rol'],
            $user['fecha_alta'],
            $user['avatar']
        ]);
    }
    fclose($handle);
}

function obtenerUsuarioPorId($id) {
    foreach (leerUsuarios() as $user) {
        if ($user['id'] == $id) return $user;
    }
    return null;
}

function crearUsuario($nombre, $email, $rol, $avatarFile) {
    $users = leerUsuarios();
    $nextId = empty($users) ? 1 : max(array_column($users, 'id')) + 1;
    $fecha_alta = date('Y-m-d');
    $avatar = subirAvatar($avatarFile);

    $users[] = [
        'id' => $nextId,
        'nombre' => $nombre,
        'email' => $email,
        'rol' => $rol,
        'fecha_alta' => $fecha_alta,
        'avatar' => $avatar
    ];

    guardarUsuarios($users);
}

function actualizarUsuario($id, $nombre, $email, $rol, $fecha_alta, $avatarFile = null) {
    $users = leerUsuarios();
    foreach ($users as &$user) {
        if ($user['id'] == $id) {
            $user['nombre'] = $nombre;
            $user['email'] = $email;
            $user['rol'] = $rol;
            $user['fecha_alta'] = $fecha_alta;

            if ($avatarFile && $avatarFile['size'] > 0) {
                $user['avatar'] = subirAvatar($avatarFile);
            }
            break;
        }
    }
    guardarUsuarios($users);
}

function eliminarUsuario($id) {
    $users = array_filter(leerUsuarios(), fn($u) => $u['id'] != $id);
    guardarUsuarios($users);
}

function subirAvatar($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return 'default.png';
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nombreArchivo = 'avatar_' . uniqid() . '.' . $ext;
    $rutaDestino = UPLOAD_DIR . $nombreArchivo;

    move_uploaded_file($file['tmp_name'], $rutaDestino);
    return $nombreArchivo;
}

//logica de presentacion
function renderHeader($titulo) {
    return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>$titulo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
HTML;
}

function renderFooter() {
    return "</body></html>";
}

function renderUserCard($user) {
    $avatarPath = "../uploads/" . htmlspecialchars($user['avatar']);
    return <<<HTML
<div class="card mb-3" style="width: 18rem;">
  <img src="$avatarPath" class="card-img-top" alt="Avatar de {$user['nombre']}">
  <div class="card-body">
    <h5 class="card-title">{$user['nombre']}</h5>
    <p class="card-text">{$user['email']}<br><strong>{$user['rol']}</strong></p>
  </div>
</div>
HTML;
}
?>
