<?php

date_default_timezone_set('UTC');
ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('inventory_mvc');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
if (isset($_SESSION['last_active']) && time() - $_SESSION['last_active'] > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['last_active'] = time();
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; img-src 'self' data:; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
require __DIR__.'/Database.php';
require __DIR__.'/Model.php';
require __DIR__.'/helpers.php';
