<?php
// Prueba rápida: el API responde, CORS funciona y la conexión PDO a la base de datos está activa.
require_once __DIR__ . '/config/cors.php';
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->prepare('SELECT DATABASE() AS base, VERSION() AS version');
$stmt->execute();
$bd = $stmt->fetch();

responder(true, 'API funcionando', [
    'php' => PHP_VERSION,
    'base_de_datos' => 'conectada',
    'motor' => $bd['version'],
    'hora' => date('c'),
]);
