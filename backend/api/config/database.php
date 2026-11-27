<?php
// Conexión a MySQL/MariaDB mediante PDO.
require_once __DIR__ . '/helpers.php';

$archivoCredenciales = __DIR__ . '/credenciales.php';
if (!file_exists($archivoCredenciales)) {
    responder(false, 'Falta el archivo config/credenciales.php', [], 500);
}
$cred = require $archivoCredenciales;

try {
    $pdo = new PDO(
        "mysql:host={$cred['host']};dbname={$cred['db']};charset=utf8mb4",
        $cred['user'],
        $cred['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // errores como excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // filas como arreglos asociativos
            PDO::ATTR_EMULATE_PREPARES => false,              // sentencias preparadas reales
        ]
    );
} catch (PDOException $e) {
    error_log('Error de conexión: ' . $e->getMessage());
    responder(false, 'Error de conexión a la base de datos', [], 500);
}
