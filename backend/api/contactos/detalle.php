<?php
// GET /api/contactos/detalle.php?id=  (requiere token)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/validacion.php';

exigirMetodo('GET');
$usuario = usuarioAutenticado($pdo);
$id = validarId($_GET['id'] ?? null);

// buscarContacto filtra por usuario_id: no se puede ver el contacto de otro usuario.
$contacto = buscarContacto($pdo, $id, (int) $usuario['id']);

responder(true, 'Contacto obtenido correctamente', ['contacto' => formatoContacto($contacto)]);
