<?php
// POST /api/auth/logout.php  (requiere token)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

exigirMetodo('POST');
$usuario = usuarioAutenticado($pdo);

// Al borrar el token, deja de ser válido para cualquier petición.
$stmt = $pdo->prepare('UPDATE usuarios SET token = NULL, token_expiracion = NULL WHERE id = ?');
$stmt->execute([$usuario['id']]);

responder(true, 'Sesión cerrada correctamente');
