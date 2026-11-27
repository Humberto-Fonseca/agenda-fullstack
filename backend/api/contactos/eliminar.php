<?php
// POST /api/contactos/eliminar.php  { id }  (requiere token)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/upload.php';
require_once __DIR__ . '/validacion.php';

exigirMetodo('POST');
$usuario = usuarioAutenticado($pdo);
$datos = leerEntrada();
$id = validarId($datos['id'] ?? ($_GET['id'] ?? null));

$contacto = buscarContacto($pdo, $id, (int) $usuario['id']);

$stmt = $pdo->prepare('DELETE FROM contactos WHERE id = ? AND usuario_id = ?');
$stmt->execute([$id, $usuario['id']]);

borrarImagen($contacto['foto']);

responder(true, 'Contacto eliminado correctamente');
