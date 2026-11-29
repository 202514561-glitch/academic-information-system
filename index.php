<?php

require_once __DIR__ . '/app/Core/Router.php';

// Load registered routes
$router = require __DIR__ . '/routes/web.php';

// Dispatch the current request
$router->dispatch(
    $_SERVER['REQUEST_URI'],
    $_SERVER['REQUEST_METHOD']
);
?>