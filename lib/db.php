<?php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'usuariosdb';
$DB_USER = 'usuariosdb';
$DB_PASS = 'usuariosdb';
$DB_DSN = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";

try {
    $pdo = new PDO($DB_DSN, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Si ocurre un error la app no puede continuar.
    die('Error al conectar con la base de datos: ' . $e->getMessage());
}
?>