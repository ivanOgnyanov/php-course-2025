<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\TokenGeneratorInterface;
use App\Exceptions\ValidationException;

/**
 * CSRF token service.
 *
 * Clean Code Principles:
 * - Single Responsibility: Only CSRF token operations
 * - No Magic Numbers: Constants for configuration
 * - Clear method names describing intent
 */
final class CsrfTokenService implements TokenGeneratorInterface
{
    private const TOKEN_LENGTH = 32;
    private const SESSION_TOKEN_KEY = 'csrf_token';
    private const SESSION_TOKEN_TIME = 'csrf_token_time';

    public function __construct(
        private readonly int $tokenLifetime = 3600
    ) {
    }

    public function generate(): string
    {
        $this->ensureSessionStarted();

        $token = bin2hex(random_bytes(self::TOKEN_LENGTH));

        $_SESSION[self::SESSION_TOKEN_KEY] = $token;
        $_SESSION[self::SESSION_TOKEN_TIME] = time();

        return $token;
    }

    public function validate(string $token): bool
    {
        $this->ensureSessionStarted();

        if (!$this->hasStoredToken() || empty($token)) {
            return false;
        }

        if ($this->isTokenExpired()) {
            return false;
        }

        return $this->tokensMatch($token);
    }

    /**
     * Validate token and throw on failure.
     *
     * @throws ValidationException
     */
    public function validateOrFail(string $token): void
    {
        if (!$this->validate($token)) {
            throw ValidationException::invalidCsrfToken();
        }
    }

    public function getHtmlField(): string
    {
        $token = htmlspecialchars($this->generate(), ENT_QUOTES, 'UTF-8');

        return sprintf(
            '<input type="hidden" name="csrf_token" value="%s">',
            $token
        );
    }

    private function hasStoredToken(): bool
    {
        return isset($_SESSION[self::SESSION_TOKEN_KEY]);
    }

    private function isTokenExpired(): bool
    {
        $tokenTime = $_SESSION[self::SESSION_TOKEN_TIME] ?? 0;

        return (time() - $tokenTime) > $this->tokenLifetime;
    }

    private function tokensMatch(string $token): bool
    {
        $storedToken = $_SESSION[self::SESSION_TOKEN_KEY];

        return hash_equals($storedToken, $token);
    }

    private function ensureSessionStarted(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
