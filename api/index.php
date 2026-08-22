<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(500);
        header('Content-Type: text/plain');
        echo "PHP FATAL ERROR:\n";
        echo $error['message'] . "\n";
        echo "in " . $error['file'] . " on line " . $error['line'] . "\n";
    }
});

// Ensure /tmp writable directories exist before Laravel boots
$storagePath = '/tmp/storage';
$directories = [
    $storagePath,
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
    $storagePath . '/bootstrap_cache',
    '/tmp/views',
];

foreach ($directories as $directory) {
    if (!is_dir($directory)) {
        @mkdir($directory, 0777, true);
    }
}

// Redirect all Laravel writable and cache paths to /tmp
putenv('APP_STORAGE=' . $storagePath);
putenv('APP_CONFIG_CACHE=' . $storagePath . '/bootstrap_cache/config.php');
putenv('APP_EVENTS_CACHE=' . $storagePath . '/bootstrap_cache/events.php');
putenv('APP_PACKAGES_CACHE=' . $storagePath . '/bootstrap_cache/packages.php');
putenv('APP_ROUTES_CACHE=' . $storagePath . '/bootstrap_cache/routes.php');
putenv('APP_SERVICES_CACHE=' . $storagePath . '/bootstrap_cache/services.php');
putenv('VIEW_COMPILED_PATH=' . $storagePath . '/framework/views');

// Ensure essential defaults if not supplied
if (empty(getenv('SESSION_DRIVER'))) {
    putenv('SESSION_DRIVER=cookie');
    $_ENV['SESSION_DRIVER'] = 'cookie';
    $_SERVER['SESSION_DRIVER'] = 'cookie';
}
if (empty(getenv('CACHE_STORE'))) {
    putenv('CACHE_STORE=array');
    $_ENV['CACHE_STORE'] = 'array';
    $_SERVER['CACHE_STORE'] = 'array';
}
if (empty(getenv('DB_CONNECTION'))) {
    putenv('DB_CONNECTION=mysql');
    $_ENV['DB_CONNECTION'] = 'mysql';
    $_SERVER['DB_CONNECTION'] = 'mysql';
}

$_ENV['APP_STORAGE'] = $storagePath;
$_SERVER['APP_STORAGE'] = $storagePath;

try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain');
    echo "LARAVEL EXCEPTION:\n";
    echo $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo $e->getTraceAsString();
}
