<?php

/**
 * Laravel - public_html/index.php
 *
 * File ini menggantikan isi public/index.php bawaan Laravel.
 * Taruh file ini di: public_html/index.php
 *
 * Sesuaikan path di bawah dengan lokasi project Laravel Anda di server.
 * Contoh: jika project ada di /home/namacpanel/pusdig/
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Path ke folder project Laravel (SESUAIKAN INI)
$laravelBasePath = dirname(__DIR__) . '/pusdig';

// Maintenance mode check
if (file_exists($laravelBasePath . '/storage/framework/maintenance.php')) {
    require $laravelBasePath . '/storage/framework/maintenance.php';
}

// Load autoloader
require $laravelBasePath . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once $laravelBasePath . '/bootstrap/app.php';

// Handle the request
$app->handleRequest(Request::capture());
