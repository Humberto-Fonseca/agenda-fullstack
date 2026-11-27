<?php
// Prueba rápida de que el API responde y de que CORS funciona.
require_once __DIR__ . '/config/cors.php';

responder(true, 'API funcionando', ['php' => PHP_VERSION, 'hora' => date('c')]);
