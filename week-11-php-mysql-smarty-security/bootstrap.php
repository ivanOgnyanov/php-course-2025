<?php
/**
 * Application Bootstrap
 * ЗАБЕЛЕЖКА: Този файл се include-ва във всички страници
 */

// Prevent direct access
if (!defined('APP_RUNNING')) {
    die('Direct access not permitted');
}

// Composer autoload
require_once __DIR__ . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
if (file_exists(__DIR__ . '/.env')) {
    $dotenv->load();
}

// Error reporting based on environment
if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_secure', $_ENV['SESSION_SECURE'] ?? '0');
    ini_set('session.cookie_samesite', $_ENV['SESSION_SAMESITE'] ?? 'Strict');
    ini_set('session.use_strict_mode', '1');

    session_name($_ENV['SESSION_NAME'] ?? 'SECURE_GALLERY_SESSION');
    session_start();
}

// Timezone
date_default_timezone_set('Europe/Sofia');

// Helper functions
if (!function_exists('env')) {
    function env(string $key, $default = null) {
        return $_ENV[$key] ?? $default;
    }
}

if (!function_exists('dd')) {
    function dd(...$vars) {
        foreach ($vars as $var) {
            var_dump($var);
        }
        die();
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $code = 302): void {
        header("Location: $url", true, $code);
        exit;
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = '') {
        return $_SESSION['old'][$key] ?? $default;
    }
}
