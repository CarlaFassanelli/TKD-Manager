<?php
/**
 * Router para el servidor integrado de PHP (php -S)
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$filePath = __DIR__ . $uri;

// Si el archivo físico existe (CSS, JS, imágenes, fuentes) y no es un directorio, servirlo
if ($uri !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
