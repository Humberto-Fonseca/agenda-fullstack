<?php
// Validación y formato de contactos (compartido por crear y actualizar).
require_once __DIR__ . '/../config/helpers.php';

/**
 * Valida los campos del contacto. Devuelve los datos limpios o responde con error 400.
 */
function validarContacto(array $datos): array
{
    $c = [
        'nombre'    => campo($datos, 'nombre'),
        'apellido'  => campo($datos, 'apellido'),
        'telefono'  => campo($datos, 'telefono'),
        'email'     => campo($datos, 'email'),
        'direccion' => campo($datos, 'direccion'),
        'notas'     => campo($datos, 'notas'),
    ];

    if ($c['nombre'] === '' || mb_strlen($c['nombre']) > 100) {
        responder(false, 'El nombre es obligatorio (máximo 100 caracteres)', [], 400);
    }
    if (mb_strlen($c['apellido']) > 100) {
        responder(false, 'El apellido no debe superar 100 caracteres', [], 400);
    }
    if (!preg_match('/^\+?[0-9\s()-]{7,20}$/', $c['telefono'])) {
        responder(false, 'Teléfono inválido (7 a 20 dígitos, puede incluir +, espacios, guiones o paréntesis)', [], 400);
    }
    if ($c['email'] !== '' && (mb_strlen($c['email']) > 120 || !filter_var($c['email'], FILTER_VALIDATE_EMAIL))) {
        responder(false, 'El correo electrónico no es válido', [], 400);
    }
    if (mb_strlen($c['direccion']) > 255) {
        responder(false, 'La dirección no debe superar 255 caracteres', [], 400);
    }
    if (mb_strlen($c['notas']) > 2000) {
        responder(false, 'Las notas no deben superar 2000 caracteres', [], 400);
    }

    // Los campos opcionales vacíos se guardan como NULL.
    foreach (['apellido', 'email', 'direccion', 'notas'] as $opcional) {
        if ($c[$opcional] === '') {
            $c[$opcional] = null;
        }
    }
    return $c;
}

/**
 * Valida que el id sea un entero positivo.
 */
function validarId($valor): int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        responder(false, 'Id de contacto inválido', [], 400);
    }
    return $id;
}

/**
 * Busca un contacto que pertenezca al usuario autenticado, o responde 404.
 */
function buscarContacto(PDO $pdo, int $id, int $usuarioId): array
{
    $stmt = $pdo->prepare('SELECT * FROM contactos WHERE id = ? AND usuario_id = ? LIMIT 1');
    $stmt->execute([$id, $usuarioId]);
    $contacto = $stmt->fetch();
    if (!$contacto) {
        responder(false, 'Contacto no encontrado', [], 404);
    }
    return $contacto;
}

/**
 * Formato de salida del contacto: textos sanitizados y URL completa de la foto.
 */
function formatoContacto(array $c): array
{
    return [
        'id'             => (int) $c['id'],
        'nombre'         => limpiar($c['nombre']),
        'apellido'       => limpiar($c['apellido']),
        'telefono'       => limpiar($c['telefono']),
        'email'          => limpiar($c['email']),
        'direccion'      => limpiar($c['direccion']),
        'notas'          => limpiar($c['notas']),
        'foto'           => urlImagen($c['foto']),
        'fecha_creacion' => $c['fecha_creacion'],
    ];
}
