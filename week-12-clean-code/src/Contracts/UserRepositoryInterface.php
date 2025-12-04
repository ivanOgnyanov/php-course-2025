<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Entities\User;

/**
 * Contract for user data access.
 *
 * Clean Code: Repository Pattern + Dependency Inversion
 * - Abstracts data access from business logic
 * - Easy to swap implementations (MySQL, PostgreSQL, etc.)
 */
interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findByUsername(string $username): ?User;

    public function save(User $user): bool;
}
