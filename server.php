<?php

// Router for PHP's built-in server:  php -S localhost:8000 server.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path !== '/' && is_file(__DIR__ . '/public' . $path)) {
    return false; // let PHP serve existing files
}

require __DIR__ . '/public/index.php';
