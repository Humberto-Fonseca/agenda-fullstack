<?php
// Funciones comunes para todos los endpoints.

// Los errores de PHP no deben mezclarse con la respuesta JSON.
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Cualquier excepción no controlada (por ejemplo un error de SQL de PDO) se registra
// en el log del servidor y el cliente solo recibe un mensaje genérico en JSON:
// nunca se muestran consultas, tablas ni rutas internas.
set_exception_handler(function (Throwable $e) {
    error_log('[API] ' . get_class($e) . ': ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }
    responder(false, 'Error interno del servidor. Intente más tarde.', [], 500);
});

/**
 * Envía la respuesta JSON con el formato del contrato y termina la ejecución.
 */
function responder(bool $success, string $message, array $extra = [], int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode(
        array_merge(['success' => $success, 'message' => $message], $extra),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

/**
 * Permite solo el método HTTP indicado (GET o POST).
 */
function exigirMetodo(string $metodo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
        responder(false, "Método no permitido, use $metodo", [], 405);
    }
}

/**
 * Lee los datos de la petición: JSON en el cuerpo o campos de formulario
 * (application/x-www-form-urlencoded o multipart/form-data).
 */
function leerEntrada(): array
{
    $tipo = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($tipo, 'application/json') !== false) {
        $datos = json_decode(file_get_contents('php://input'), true);
        return is_array($datos) ? $datos : [];
    }
    return $_POST;
}

/**
 * Devuelve un campo de texto limpio (sin espacios extra ni etiquetas HTML).
 */
function campo(array $datos, string $nombre): string
{
    $valor = $datos[$nombre] ?? '';
    return is_string($valor) || is_numeric($valor) ? trim(strip_tags((string) $valor)) : '';
}

/**
 * Sanitiza un valor para la salida (evita XSS al mostrarse en HTML).
 */
function limpiar($valor)
{
    return $valor === null ? null : htmlspecialchars((string) $valor, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * URL base del API, por ejemplo https://equipo.free.nf/api
 */
function urlBase(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
    $esquema = $https ? 'https' : 'http';
    // SCRIPT_NAME = /api/auth/login.php  ->  /api
    $ruta = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
    return $esquema . '://' . $_SERVER['HTTP_HOST'] . $ruta;
}

/**
 * Convierte la ruta guardada en la BD (p. ej. usuarios/abc.jpg) en URL completa.
 */
function urlImagen(?string $ruta): ?string
{
    return $ruta ? urlBase() . '/uploads/' . $ruta : null;
}

/**
 * Datos públicos del usuario para las respuestas.
 */
function datosUsuario(array $u): array
{
    return [
        'id' => (int) $u['id'],
        'nombre_de_usuario' => limpiar($u['nombre_de_usuario']),
        'foto' => urlImagen($u['foto'] ?? null),
    ];
}
