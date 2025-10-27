<?php
include_once(__DIR__ . '/funciones.php');

$id = $_GET['id'] ?? null;
if ($id) eliminarUsuario($id);

header('Location: user_index.php');
exit;
?>
