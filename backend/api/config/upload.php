<?php
// Subida de imágenes (multipart/form-data) para usuarios y contactos.
require_once __DIR__ . '/helpers.php';

const IMAGEN_MAX_BYTES = 2 * 1024 * 1024; // 2 MB
const IMAGEN_TIPOS = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

/**
 * Valida y guarda la imagen recibida en $_FILES[$campo].
 * Devuelve la ruta relativa (p. ej. "contactos/ab12....jpg") o null si no se envió.
 */
function subirImagen(string $campo, string $carpeta, bool $obligatoria = false): ?string
{
    $archivo = $_FILES[$campo] ?? null;

    if (!$archivo || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        if ($obligatoria) {
            responder(false, 'La foto es obligatoria', [], 400);
        }
        return null;
    }
    if (in_array($archivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || $archivo['size'] > IMAGEN_MAX_BYTES) {
        responder(false, 'La imagen no debe pesar más de 2 MB', [], 400);
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        responder(false, 'Error al subir la imagen', [], 400);
    }

    // El tipo se valida por el contenido real del archivo, no por su extensión.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
    if (!isset(IMAGEN_TIPOS[$mime]) || @getimagesize($archivo['tmp_name']) === false) {
        responder(false, 'Formato no permitido. Use JPG, PNG o WEBP', [], 400);
    }

    $directorio = __DIR__ . '/../uploads/' . $carpeta;
    if (!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }

    // Nombre aleatorio: evita sobrescribir archivos y nombres maliciosos.
    $nombre = bin2hex(random_bytes(16)) . '.' . IMAGEN_TIPOS[$mime];
    if (!move_uploaded_file($archivo['tmp_name'], "$directorio/$nombre")) {
        responder(false, 'No se pudo guardar la imagen', [], 500);
    }

    return "$carpeta/$nombre";
}

/**
 * Elimina una imagen guardada (solo rutas generadas por subirImagen).
 */
function borrarImagen(?string $ruta): void
{
    if ($ruta && preg_match('#^(usuarios|contactos)/[a-f0-9]{32}\.(jpg|png|webp)$#', $ruta)) {
        $archivo = __DIR__ . '/../uploads/' . $ruta;
        if (is_file($archivo)) {
            unlink($archivo);
        }
    }
}
