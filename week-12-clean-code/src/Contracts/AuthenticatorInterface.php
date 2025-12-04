<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Entities\User;

/**
 * Contract for authentication services.
 *
 * Clean Code: Interface Segregation Principle (ISP)
 * - Small, focused interface with single responsibility
 * - Easy to implement and test
 */
interface AuthenticatorInterface
{
    public function authenticate(string $username, string $password): ?User;

    public function logout(): void;

    public function isAuthenticated(): bool;

    public function getCurrentUser(): ?User;
}
