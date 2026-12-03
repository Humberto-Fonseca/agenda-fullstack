<?php
// POST /api/auth/editar.php  (requiere token, multipart/form-data o JSON)
// Campos opcionales: nombre_de_usuario, password, foto (archivo).
// password_actual es opcional: si se envía, se verifica antes de cambiar la contraseña.
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/upload.php';

exigirMetodo('POST');
$usuario = usuarioAutenticado($pdo);
$datos = leerEntrada();

$nombre = campo($datos, 'nombre_de_usuario');
$passwordNueva = (string) ($datos['password'] ?? '');
$passwordActual = (string) ($datos['password_actual'] ?? '');

$campos = [];
$valores = [];

if ($nombre !== '' && $nombre !== $usuario['nombre_de_usuario']) {
    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $nombre)) {
        responder(false, 'El usuario debe tener de 3 a 50 caracteres (letras, números, punto, guion o guion bajo)', [], 400);
    }
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre_de_usuario = ? AND id <> ?');
    $stmt->execute([$nombre, $usuario['id']]);
    if ($stmt->fetch()) {
        responder(false, 'El nombre de usuario ya está registrado', [], 409);
    }
    $campos[] = 'nombre_de_usuario = ?';
    $valores[] = $nombre;
}

if ($passwordNueva !== '') {
    if ($passwordActual !== '' && !password_verify($passwordActual, $usuario['password'])) {
        responder(false, 'La contraseña actual es incorrecta', [], 400);
    }
    if (strlen($passwordNueva) < 6) {
        responder(false, 'La nueva contraseña debe tener al menos 6 caracteres', [], 400);
    }
    $campos[] = 'password = ?';
    $valores[] = password_hash($passwordNueva, PASSWORD_DEFAULT);
}

$fotoNueva = subirImagen('foto', 'usuarios');
if ($fotoNueva) {
    $campos[] = 'foto = ?';
    $valores[] = $fotoNueva;
}

if (!$campos) {
    responder(false, 'No se envió ningún cambio', [], 400);
}

$valores[] = $usuario['id'];
$stmt = $pdo->prepare('UPDATE usuarios SET ' . implode(', ', $campos) . ' WHERE id = ?');
$stmt->execute($valores);

if ($fotoNueva) {
    borrarImagen($usuario['foto']);
}

responder(true, 'Perfil actualizado correctamente', [
    'data' => datosUsuario([
        'id' => $usuario['id'],
        'nombre_de_usuario' => $nombre !== '' ? $nombre : $usuario['nombre_de_usuario'],
        'foto' => $fotoNueva ?: $usuario['foto'],
    ]),
]);
