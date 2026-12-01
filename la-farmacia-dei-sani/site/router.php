<?php
/**
 * Router SOLO per il test in locale con il server integrato di PHP:
 *   php -S localhost:8000 router.php
 * Su Hostinger non serve: lì le stesse regole le applica il file .htaccess.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = __DIR__;

if (preg_match('#^/(app|data)(/|$)#', $path) || preg_match('#/\.#', $path)) {
    http_response_code(403);
    exit('Accesso negato');
}
if ($path === '/sitemap.xml') { require $root . '/sitemap.php'; return true; }
if ($path === '/robots.txt') { require $root . '/robots.php'; return true; }

$file = realpath($root . $path);
if ($file && str_starts_with($file, $root) && is_file($file)) {
    if (str_ends_with($file, '.php')) { chdir(dirname($file)); require $file; return true; }
    return false; // file statico: lo serve PHP direttamente
}
if ($file && is_dir($file) && is_file($file . '/index.php')) {
    chdir($file); require $file . '/index.php'; return true;
}
$clean = rtrim($path, '/');
if (preg_match('#^/[a-z0-9-]+$#', $clean) && is_file($root . $clean . '.php')) {
    require $root . $clean . '.php';
    return true;
}
require $root . '/404.php';
return true;
