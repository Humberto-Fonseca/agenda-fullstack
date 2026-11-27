<?php
// GET /api/contactos/index.php[?buscar=texto]  (requiere token)
// Lista solo los contactos del usuario autenticado.
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/validacion.php';

exigirMetodo('GET');
$usuario = usuarioAutenticado($pdo);
$buscar = trim((string) ($_GET['buscar'] ?? ''));

if ($buscar !== '') {
    $like = '%' . $buscar . '%';
    $stmt = $pdo->prepare(
        'SELECT * FROM contactos
         WHERE usuario_id = ?
           AND (nombre LIKE ? OR apellido LIKE ? OR telefono LIKE ? OR email LIKE ?)
         ORDER BY nombre, apellido'
    );
    $stmt->execute([$usuario['id'], $like, $like, $like, $like]);
} else {
    $stmt = $pdo->prepare('SELECT * FROM contactos WHERE usuario_id = ? ORDER BY nombre, apellido');
    $stmt->execute([$usuario['id']]);
}

$contactos = array_map('formatoContacto', $stmt->fetchAll());

responder(true, 'Contactos obtenidos correctamente', ['contactos' => $contactos]);
