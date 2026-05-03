<?php
// Router script for PHP built-in server to emulate .htaccess rewrites.

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$fullPath = __DIR__ . $path;

if ($path !== '/' && file_exists($fullPath) && !is_dir($fullPath)) {
    return false;
}

$_GET['url'] = ltrim($path, '/');
require __DIR__ . '/index.php';
