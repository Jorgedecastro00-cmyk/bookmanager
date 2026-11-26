<?php
/**
 * Arranque común de la aplicación: sesión, constantes y helpers.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ruta absoluta a la raíz del proyecto
define('ROOT_PATH', dirname(__DIR__));

// URL base calculada automáticamente (funciona en XAMPP /bookmanager/ y en InfinityFree /)
if (!defined('BASE_URL')) {
    $docRoot  = str_replace('\\', '/', rtrim(realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '', '/'));
    $rootPath = str_replace('\\', '/', realpath(ROOT_PATH) ?: ROOT_PATH);
    $base     = ($docRoot !== '' && str_starts_with($rootPath, $docRoot))
        ? substr($rootPath, strlen($docRoot))
        : '';
    define('BASE_URL', rtrim($base, '/') . '/');
}

require_once __DIR__ . '/database.php';
require_once ROOT_PATH . '/includes/helpers.php';
