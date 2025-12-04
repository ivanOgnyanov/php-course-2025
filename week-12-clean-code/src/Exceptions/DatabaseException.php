<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Exception for database failures.
 *
 * Clean Code: Hides technical details from user
 */
final class DatabaseException extends DomainException
{
    public static function connectionFailed(string $technicalMessage): self
    {
        error_log("Database connection failed: {$technicalMessage}");

        return new self(
            $technicalMessage,
            'Грешка при връзката с базата данни. Моля, опитайте по-късно.'
        );
    }

    public static function queryFailed(string $technicalMessage): self
    {
        error_log("Database query failed: {$technicalMessage}");

        return new self(
            $technicalMessage,
            'Грешка при обработка на заявката. Моля, опитайте по-късно.'
        );
    }
}
