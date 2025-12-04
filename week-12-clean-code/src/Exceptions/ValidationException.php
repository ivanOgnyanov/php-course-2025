<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Exception for validation failures.
 *
 * Clean Code: Descriptive named constructors
 */
final class ValidationException extends DomainException
{
    public static function invalidUsername(): self
    {
        return new self(
            'Invalid username length',
            'Потребителското име трябва да е между 3 и 50 символа'
        );
    }

    public static function invalidUsernameFormat(): self
    {
        return new self(
            'Invalid username format',
            'Потребителското име може да съдържа само букви, цифри и подчертавка'
        );
    }

    public static function invalidPassword(): self
    {
        return new self(
            'Invalid password',
            'Паролата трябва да е поне 6 символа'
        );
    }

    public static function invalidCsrfToken(): self
    {
        return new self(
            'Invalid CSRF token',
            'Невалидна заявка. Моля, опитайте отново.'
        );
    }
}
