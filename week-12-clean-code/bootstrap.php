<?php

declare(strict_types=1);

/**
 * Application Bootstrap
 *
 * Clean Code Principles:
 * - Single entry point for configuration
 * - Environment-based configuration
 * - Dependency container initialization
 */

if (!defined('APP_ROOT')) {
    define('APP_ROOT', __DIR__);
}

// Composer autoload
require_once APP_ROOT . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(APP_ROOT);
if (file_exists(APP_ROOT . '/.env')) {
    $dotenv->load();
}

// Environment-based error reporting
configureErrorReporting();

// Session configuration
configureSession();

// Timezone
date_default_timezone_set('Europe/Sofia');

/**
 * Configure error reporting based on environment.
 */
function configureErrorReporting(): void
{
    $isDevelopment = ($_ENV['APP_ENV'] ?? 'production') === 'development';

    error_reporting(E_ALL);

    if ($isDevelopment) {
        ini_set('display_errors', '1');
    } else {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
    }
}

/**
 * Configure session with secure defaults.
 */
function configureSession(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_secure', $_ENV['SESSION_SECURE'] ?? '0');
    ini_set('session.cookie_samesite', $_ENV['SESSION_SAMESITE'] ?? 'Strict');
    ini_set('session.use_strict_mode', '1');

    session_name($_ENV['SESSION_NAME'] ?? 'CLEAN_CODE_SESSION');
    session_start();
}

/**
 * Helper function to get environment variable.
 */
function env(string $key, mixed $default = null): mixed
{
    return $_ENV[$key] ?? $default;
}

/**
 * Helper function for redirects.
 */
function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}
