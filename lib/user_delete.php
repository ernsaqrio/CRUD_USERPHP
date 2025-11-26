<?php
require_once __DIR__ . '/funciones.php';
$id = $_GET['id'] ?? null;
if ($id) {
    eliminarUsuarioBD($id);
}
header('Location: user_index.php');
exit;

?>