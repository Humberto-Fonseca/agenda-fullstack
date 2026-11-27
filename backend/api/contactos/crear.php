<?php
// POST /api/contactos/crear.php  (requiere token, multipart/form-data)
// Campos: nombre*, apellido, telefono*, email, direccion, notas, foto* (archivo)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/upload.php';
require_once __DIR__ . '/validacion.php';

exigirMetodo('POST');
$usuario = usuarioAutenticado($pdo);
$c = validarContacto(leerEntrada());
$foto = subirImagen('foto', 'contactos', true);

$stmt = $pdo->prepare(
    'INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas, foto)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $usuario['id'], $c['nombre'], $c['apellido'], $c['telefono'],
    $c['email'], $c['direccion'], $c['notas'], $foto,
]);

$contacto = buscarContacto($pdo, (int) $pdo->lastInsertId(), (int) $usuario['id']);

responder(true, 'Contacto creado correctamente', ['contacto' => formatoContacto($contacto)], 201);
