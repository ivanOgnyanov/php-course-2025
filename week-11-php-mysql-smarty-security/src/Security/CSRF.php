<?php
/**
 * CSRF Protection Class
 * ЗАБЕЛЕЖКА: Cross-Site Request Forgery защита
 */

namespace App\Security;

class CSRF
{
    private const TOKEN_LENGTH = 32;

    /**
     * Generate CSRF token
     * ЗАБЕЛЕЖКА: Използваме cryptographically secure random_bytes()
     */
    public static function generateToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $token = bin2hex(random_bytes(self::TOKEN_LENGTH));
        $_SESSION['csrf_token'] = $token;
        $_SESSION['csrf_token_time'] = time();

        return $token;
    }

    /**
     * Validate CSRF token
     * ЗАБЕЛЕЖКА: Използваме hash_equals() за защита от timing attacks
     */
    public static function validateToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }

        // Проверка за изтекъл токен (1 час)
        $tokenLifetime = $_ENV['CSRF_TOKEN_LIFETIME'] ?? 3600;
        if (isset($_SESSION['csrf_token_time']) &&
            (time() - $_SESSION['csrf_token_time']) > $tokenLifetime) {
            return false;
        }

        // Timing-safe сравнение
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Get token HTML input field
     */
    public static function getTokenField(): string
    {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}
