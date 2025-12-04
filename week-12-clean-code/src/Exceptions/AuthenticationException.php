<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Exception for authentication failures.
 *
 * Clean Code: Named constructors for different scenarios
 * - More readable than error codes
 * - Self-documenting
 */
final class AuthenticationException extends DomainException
{
    public static function invalidCredentials(): self
    {
        return new self(
            'Authentication failed: invalid credentials',
            'Грешно потребителско име или парола'
        );
    }

    public static function sessionExpired(): self
    {
        return new self(
            'Authentication failed: session expired',
            'Сесията ви изтече. Моля, влезте отново.'
        );
    }

    public static function notAuthenticated(): self
    {
        return new self(
            'User is not authenticated',
            'Моля, влезте в системата'
        );
    }
}
