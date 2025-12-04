<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Contract for security token generation.
 *
 * Clean Code: Single Responsibility
 * - Only responsible for token operations
 */
interface TokenGeneratorInterface
{
    public function generate(): string;

    public function validate(string $token): bool;
}
