<?php
declare(strict_types=1);

$appConfig = require dirname(__DIR__) . '/config/app.php';
define('APP_NAME', $appConfig['name']);
define('APP_BASE_PATH', rtrim($appConfig['base_path'], '/'));
define('APP_URL', rtrim($appConfig['base_url'], '/'));
date_default_timezone_set($appConfig['timezone']);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('NEXORA_SESSID');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => APP_BASE_PATH . '/',
    ]);
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once dirname(__DIR__) . '/app/autoload.php';

try {
    $pdo = db();
    (new \Nexora\DAO\SchemaDAO($pdo))->assertApplicationSchema();
} catch (Throwable $exception) {
    http_response_code(503);
    require __DIR__ . '/database-required.php';
    exit;
}
