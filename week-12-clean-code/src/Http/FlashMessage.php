<?php

declare(strict_types=1);

namespace App\Http;

/**
 * Flash message helper for one-time session messages.
 *
 * Clean Code: Encapsulates flash message logic
 */
final class FlashMessage
{
    private const SESSION_KEY = 'flash_messages';

    public static function success(string $message): void
    {
        self::add('success', $message);
    }

    public static function error(string $message): void
    {
        self::add('error', $message);
    }

    public static function info(string $message): void
    {
        self::add('info', $message);
    }

    public static function get(): ?array
    {
        self::ensureSessionStarted();

        $message = $_SESSION[self::SESSION_KEY] ?? null;
        unset($_SESSION[self::SESSION_KEY]);

        return $message;
    }

    public static function has(): bool
    {
        self::ensureSessionStarted();

        return isset($_SESSION[self::SESSION_KEY]);
    }

    private static function add(string $type, string $message): void
    {
        self::ensureSessionStarted();

        $_SESSION[self::SESSION_KEY] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private static function ensureSessionStarted(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
