<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

/**
 * Base exception for domain errors.
 *
 * Clean Code: Exception hierarchy for different error types
 */
abstract class DomainException extends Exception
{
    protected function __construct(
        string $message,
        protected readonly string $userMessage,
        int $code = 0,
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function getUserMessage(): string
    {
        return $this->userMessage;
    }
}
