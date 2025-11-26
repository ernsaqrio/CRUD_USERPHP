<?php

require_once __DIR__ . '/db.php';

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);

function obtenerTodosUsuarios() {
    global $pdo;
    $stmt = $pdo->query("SELECT id,nombre,email,rol,fecha_alta,avatar FROM usuarios ORDER BY id ASC");
    return $stmt->fetchAll();
}

function obtenerUsuario($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id,nombre,email,rol,fecha_alta,avatar FROM usuarios WHERE id = ?");
    $stmt->execute([(int)$id]);
    return $stmt->fetch() ?: null;
}

function crearUsuarioBD($nombre, $email, $rol, $clavePlain, $avatarFilename = 'default.png') {
    global $pdo;
    $hash = password_hash($clavePlain, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre,email,rol,clave,fecha_alta,avatar) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$nombre, $email, $rol, $hash, date('Y-m-d'), $avatarFilename]);
    return $pdo->lastInsertId();
}

function actualizarUsuarioBD($id, $nombre, $email, $rol, $fecha_alta, $nuevoAvatar = null) {
    global $pdo;
    if ($nuevoAvatar !== null) {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, rol=?, fecha_alta=?, avatar=? WHERE id=?");
        return $stmt->execute([$nombre, $email, $rol, $fecha_alta, $nuevoAvatar, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, rol=?, fecha_alta=? WHERE id=?");
        return $stmt->execute([$nombre, $email, $rol, $fecha_alta, $id]);
    }
}

function actualizarClaveBD($id, $clavePlain) {
    global $pdo;
    $hash = password_hash($clavePlain, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE usuarios SET clave=? WHERE id=?");
    return $stmt->execute([$hash, $id]);
}

function eliminarUsuarioBD($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    return $stmt->execute([(int)$id]);
}

function procesarUploadAvatar($file) {

    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!in_array($file['type'], $allowed)) return null;

    if ($file['size'] > 2 * 1024 * 1024) return null;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safe = uniqid('avatar_') . '.' . strtolower($ext);
    $dest = UPLOAD_DIR . $safe;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $safe;
    }
    return null;
}
function renderHeader($title = 'Usuarios') {
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8">';
    echo "<title>" . htmlspecialchars($title) . "</title>";
    echo '<meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '</head><body class="container py-4">';
}

function renderFooter() {
    echo '</body></html>';
}

function avatarUrl($filename) {
    if (!$filename) return '../uploads/default.png';
    $path = __DIR__ . '/../uploads/' . $filename;
    if (file_exists($path)) return '../uploads/' . $filename;
    return '../uploads/default.png';
}

?>