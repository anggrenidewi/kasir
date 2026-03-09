<?php

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Sistem Kasir');
}

if (!defined('APP_VERSION')) {
    define('APP_VERSION', '1.0.0');
}

if (!defined('APP_URL')) {
    define('APP_URL', 'http://localhost/kasir');
}

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

if (!defined('VIEWS_PATH')) {
    define('VIEWS_PATH', BASE_PATH . '/views');
}

if (!defined('SESSION_LIFETIME')) {
    define('SESSION_LIFETIME', 3600);
}

if (!defined('MAX_DISKON')) {
    define('MAX_DISKON', 50);
}

date_default_timezone_set('Asia/Jakarta');

error_reporting(E_ALL);
ini_set('display_errors', 1);