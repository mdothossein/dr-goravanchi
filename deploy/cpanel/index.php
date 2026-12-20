<?php

/*
 * Front controller for the cPanel document root.
 *
 * The host forces document roots inside public_html and LiteSpeed does not
 * follow a symlinked document root, so .cpanel.yml copies public/ into the
 * document root and puts this file there as index.php. The code, .env and
 * the SQLite database stay in APP_BASE, outside the web folder.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

const APP_BASE = '/home/drgoravanchicom/apps/dr-goravanchi';

if (file_exists($maintenance = APP_BASE.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require APP_BASE.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once APP_BASE.'/bootstrap/app.php';

// public_path() and asset versioning must point at this folder, not APP_BASE/public
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
