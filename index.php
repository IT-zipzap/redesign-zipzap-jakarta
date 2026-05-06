<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Cek Maintenance Mode...
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Register Global Autoloader...
require __DIR__.'/vendor/autoload.php';

// 3. Masuk ke Aplikasi Laravel...
/** @var Application $app */
$app = require_once __DIR__.'/bootstrap/app.php';

// PENTING: Paksa Laravel untuk menggunakan folder ini sebagai folder 'public'
$app->usePublicPath(__DIR__);

// 4. Handle Request...
$app->handleRequest(Request::capture());
