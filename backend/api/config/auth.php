<?php
// Validación del token propietario enviado en "Authorization: Bearer TOKEN".
require_once __DIR__ . '/helpers.php';

/**
 * Obtiene el token del header Authorization.
 * Algunos servidores Apache no pasan el header a getallheaders(),
 * por eso también se revisan las variables de $_SERVER (ver api/.htaccess).
 */
function obtenerToken(): ?string
{
    $header = null;

    if (function_exists('getallheaders')) {
        foreach (getallheaders() as $nombre => $valor) {
            if (strtolower($nombre) === 'authorization') {
                $header = $valor;
            }
        }
    }
    if (!$header) {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null;
    }
    if (!$header) {
        return null;
    }

    $token = trim(str_ireplace('Bearer ', '', $header));
    return $token !== '' ? $token : null;
}

/**
 * Devuelve el usuario dueño del token o responde con error 401.
 */
function usuarioAutenticado(PDO $pdo): array
{
    $token = obtenerToken();
    if (!$token) {
        responder(false, 'Token requerido', [], 401);
    }

    $stmt = $pdo->prepare(
        'SELECT id, nombre_de_usuario, password, foto, fecha_registro,
                (token_expiracion > NOW()) AS vigente
         FROM usuarios WHERE token = ? LIMIT 1'
    );
    $stmt->execute([$token]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        responder(false, 'Token inválido', [], 401);
    }
    if (!$usuario['vigente']) {
        responder(false, 'Token expirado, inicie sesión de nuevo', [], 401);
    }

    return $usuario;
}
