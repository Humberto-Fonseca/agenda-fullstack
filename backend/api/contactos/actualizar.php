<?php
// POST /api/contactos/actualizar.php  (requiere token, multipart/form-data)
// Campos: id*, nombre*, apellido, telefono*, email, direccion, notas, foto (archivo, opcional)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/upload.php';
require_once __DIR__ . '/validacion.php';

exigirMetodo('POST');
$usuario = usuarioAutenticado($pdo);
$datos = leerEntrada();
$id = validarId($datos['id'] ?? null);

// Verifica que el contacto exista y sea del usuario antes de modificarlo.
$anterior = buscarContacto($pdo, $id, (int) $usuario['id']);
$c = validarContacto($datos);

// Si no se envía una foto nueva se conserva la anterior.
$fotoNueva = subirImagen('foto', 'contactos');
$foto = $fotoNueva ?: $anterior['foto'];

$stmt = $pdo->prepare(
    'UPDATE contactos
     SET nombre = ?, apellido = ?, telefono = ?, email = ?, direccion = ?, notas = ?, foto = ?
     WHERE id = ? AND usuario_id = ?'
);
$stmt->execute([
    $c['nombre'], $c['apellido'], $c['telefono'], $c['email'],
    $c['direccion'], $c['notas'], $foto, $id, $usuario['id'],
]);

if ($fotoNueva) {
    borrarImagen($anterior['foto']);
}

$contacto = buscarContacto($pdo, $id, (int) $usuario['id']);

responder(true, 'Contacto actualizado correctamente', ['contacto' => formatoContacto($contacto)]);
