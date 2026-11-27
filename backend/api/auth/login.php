<?php
// POST /api/auth/login.php  { nombre_de_usuario, password }
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';

exigirMetodo('POST');
$datos = leerEntrada();
$nombre = campo($datos, 'nombre_de_usuario');
$password = (string) ($datos['password'] ?? '');

if ($nombre === '' || $password === '') {
    responder(false, 'Usuario y contraseña son obligatorios', [], 400);
}

$stmt = $pdo->prepare('SELECT id, nombre_de_usuario, password, foto FROM usuarios WHERE nombre_de_usuario = ? LIMIT 1');
$stmt->execute([$nombre]);
$usuario = $stmt->fetch();

// Mismo mensaje si no existe el usuario o si la contraseña es incorrecta.
if (!$usuario || !password_verify($password, $usuario['password'])) {
    responder(false, 'Usuario o contraseña incorrectos', [], 401);
}

// Token propietario aleatorio con expiración de 24 horas.
$token = bin2hex(random_bytes(32));
$stmt = $pdo->prepare('UPDATE usuarios SET token = ?, token_expiracion = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE id = ?');
$stmt->execute([$token, $usuario['id']]);

responder(true, 'Inicio de sesión correcto', [
    'token' => $token,
    'usuario' => datosUsuario($usuario),
]);
