
<?php

if (isset($_GET['phpcheck'])) {
    echo '<h2>AIS PHP Configuration Check</h2>';

    echo 'PHP Version: ' . PHP_VERSION . '<br>';
    echo 'PHP Binary: ' . PHP_BINARY . '<br>';
    echo 'Loaded php.ini: ' . php_ini_loaded_file() . '<br>';

    echo 'mbstring enabled: ';
    var_dump(extension_loaded('mbstring'));

    echo '<br>mb_internal_encoding available: ';
    var_dump(function_exists('mb_internal_encoding'));

    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '/app/Core/Router.php';

// Load registered routes
$router = require __DIR__ . '/routes/web.php';

// Dispatch the current request
$router->dispatch(
    $_SERVER['REQUEST_URI'],
    $_SERVER['REQUEST_METHOD']
);

