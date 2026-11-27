<?php
// GET /api/auth/perfil.php  (requiere token)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

exigirMetodo('GET');
$usuario = usuarioAutenticado($pdo);

$stmt = $pdo->prepare('SELECT COUNT(*) FROM contactos WHERE usuario_id = ?');
$stmt->execute([$usuario['id']]);

responder(true, 'Perfil obtenido correctamente', [
    'usuario' => datosUsuario($usuario) + [
        'fecha_registro' => $usuario['fecha_registro'],
        'total_contactos' => (int) $stmt->fetchColumn(),
    ],
]);
