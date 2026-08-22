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

// Redirect writable and package cache paths to /tmp
putenv('APP_STORAGE=' . $storagePath);
putenv('APP_PACKAGES_CACHE=' . $storagePath . '/bootstrap_cache/packages.php');
putenv('APP_SERVICES_CACHE=' . $storagePath . '/bootstrap_cache/services.php');
putenv('VIEW_COMPILED_PATH=' . $storagePath . '/framework/views');

// Force HTTPS and driver defaults for serverless environment
$_SERVER['HTTPS'] = 'on';
$_SERVER['SERVER_PORT'] = 443;
$_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';

putenv('APP_MAINTENANCE_DRIVER=file');
putenv('SESSION_DRIVER=' . (getenv('SESSION_DRIVER') ?: 'database'));
putenv('CACHE_STORE=' . (getenv('CACHE_STORE') ?: 'array'));
putenv('DB_CONNECTION=' . (getenv('DB_CONNECTION') ?: 'mysql'));

$sslCa = getenv('MYSQL_ATTR_SSL_CA') ?: (file_exists('/etc/pki/tls/certs/ca-bundle.crt') ? '/etc/pki/tls/certs/ca-bundle.crt' : (file_exists('/etc/ssl/certs/ca-certificates.crt') ? '/etc/ssl/certs/ca-certificates.crt' : null));
if ($sslCa) {
    putenv('MYSQL_ATTR_SSL_CA=' . $sslCa);
    $_ENV['MYSQL_ATTR_SSL_CA'] = $sslCa;
    $_SERVER['MYSQL_ATTR_SSL_CA'] = $sslCa;
}

$_ENV['APP_MAINTENANCE_DRIVER'] = 'file';
$_ENV['SESSION_DRIVER'] = getenv('SESSION_DRIVER') ?: 'database';
$_ENV['CACHE_STORE'] = getenv('CACHE_STORE') ?: 'array';
$_ENV['DB_CONNECTION'] = getenv('DB_CONNECTION') ?: 'mysql';
$_ENV['APP_STORAGE'] = $storagePath;

$_SERVER['APP_MAINTENANCE_DRIVER'] = 'file';
$_SERVER['SESSION_DRIVER'] = $_ENV['SESSION_DRIVER'];
$_SERVER['CACHE_STORE'] = $_ENV['CACHE_STORE'];
$_SERVER['DB_CONNECTION'] = $_ENV['DB_CONNECTION'];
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
