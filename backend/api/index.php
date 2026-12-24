<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

$tmpStorage = '/tmp/storage';
foreach ([
    "$tmpStorage/framework/views",
    "$tmpStorage/framework/cache/data",
    "$tmpStorage/framework/sessions",
    "$tmpStorage/logs",
    '/tmp/bootstrap/cache',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$srcDb = __DIR__ . '/../database/database.sqlite';
$tmpDb = '/tmp/database.sqlite';
if (file_exists($srcDb) && ! file_exists($tmpDb)) {
    copy($srcDb, $tmpDb);
}

$rawKey = getenv('APP_KEY');
if ($rawKey === false || $rawKey === '') {
    $rawKey = $_SERVER['APP_KEY'] ?? $_ENV['APP_KEY'] ?? '';
}
if ($rawKey !== '') {
    $cleanKey = trim((string) $rawKey);
    putenv("APP_KEY=$cleanKey");
    $_ENV['APP_KEY'] = $cleanKey;
    $_SERVER['APP_KEY'] = $cleanKey;
}

$defaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'VIEW_COMPILED_PATH' => "$tmpStorage/framework/views",
    'APP_CONFIG_CACHE' => '/tmp/bootstrap/cache/config.php',
    'APP_ROUTES_CACHE' => '/tmp/bootstrap/cache/routes.php',
    'APP_EVENTS_CACHE' => '/tmp/bootstrap/cache/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/bootstrap/cache/packages.php',
    'APP_SERVICES_CACHE' => '/tmp/bootstrap/cache/services.php',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'LOG_CHANNEL' => 'stderr',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => $tmpDb,
];

foreach ($defaults as $key => $val) {
    if (getenv($key) === false || getenv($key) === '') {
        putenv("$key=$val");
        $_ENV[$key] = $val;
        $_SERVER[$key] = $val;
    }
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$app->handleRequest(Request::capture());