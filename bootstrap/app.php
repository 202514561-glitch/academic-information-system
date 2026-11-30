<?php

/*
|--------------------------------------------------------------------------
| Bootstrap the application
|--------------------------------------------------------------------------
| Defines paths, loads Composer (dompdf) and registers a simple
| autoloader so classes under /app no longer need require_once.
*/

define('BASE_PATH', dirname(__DIR__));

// URL prefix the app is served under ('/AIS' on XAMPP, '' when the project is the web root)
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
define('BASE_URL', ($requestPath === '/AIS' || str_starts_with($requestPath, '/AIS/')) ? '/AIS' : '');

// Views and controllers use hard-coded "/AIS/..." links. When the app is not
// served under /AIS, rewrite them (HTML output and redirect headers) on the fly.
if (BASE_URL === '') {
    ob_start(fn(string $html) => preg_replace(
        ['#(["\'(=])/AIS/#', '#(["\'(=])/AIS(?=["\'\s)])#'],
        ['$1/', '$1/'],
        $html
    ));
    header_register_callback(function () {
        foreach (headers_list() as $h) {
            if (preg_match('#^Location:\s*/AIS(/.*)?$#i', $h, $m)) {
                header('Location: ' . ($m[1] ?? '/'), true);
            }
        }
    });
}

// Composer dependencies (run `composer install` if vendor/ is missing)
$composer = BASE_PATH . '/vendor/autoload.php';
if (!file_exists($composer)) {
    http_response_code(500);
    exit('Dependencies missing. Run "composer install" in the project root.');
}
require_once $composer;

// App classes live in the global namespace; find them by file name in /app
spl_autoload_register(function (string $class): void {
    static $map = null;

    if ($map === null) {
        $map = [];
        $it = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(BASE_PATH . '/app', FilesystemIterator::SKIP_DOTS)
        );
        foreach ($it as $file) {
            if ($file->getExtension() === 'php') {
                $map[$file->getBasename('.php')] = $file->getPathname();
            }
        }
    }

    $name = ltrim($class, '\\');
    if (isset($map[$name])) {
        require_once $map[$name];
    }
});
