<?php
// POST /api/auth/registrar.php  (multipart/form-data o JSON)
// Campos: nombre_de_usuario, password, foto (archivo, opcional)
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/upload.php';

exigirMetodo('POST');
$datos = leerEntrada();
$nombre = campo($datos, 'nombre_de_usuario');
$password = (string) ($datos['password'] ?? '');

if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $nombre)) {
    responder(false, 'El usuario debe tener de 3 a 50 caracteres (letras, números, punto, guion o guion bajo)', [], 400);
}
if (strlen($password) < 6) {
    responder(false, 'La contraseña debe tener al menos 6 caracteres', [], 400);
}

$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre_de_usuario = ?');
$stmt->execute([$nombre]);
if ($stmt->fetch()) {
    responder(false, 'El nombre de usuario ya está registrado', [], 409);
}

$foto = subirImagen('foto', 'usuarios');

$stmt = $pdo->prepare('INSERT INTO usuarios (nombre_de_usuario, password, foto) VALUES (?, ?, ?)');
$stmt->execute([$nombre, password_hash($password, PASSWORD_DEFAULT), $foto]);

responder(true, 'Usuario registrado correctamente', [
    'usuario' => datosUsuario([
        'id' => $pdo->lastInsertId(),
        'nombre_de_usuario' => $nombre,
        'foto' => $foto,
    ]),
], 201);
