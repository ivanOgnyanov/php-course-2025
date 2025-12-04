<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Contracts\UserRepositoryInterface;
use App\Entities\User;
use App\Infrastructure\Database\DatabaseConnection;

/**
 * MySQL implementation of UserRepository.
 *
 * Clean Code Principles:
 * - Implements interface (Dependency Inversion)
 * - Single Responsibility: Only handles user persistence
 * - Small, focused methods
 */
final class MySqlUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly DatabaseConnection $database
    ) {
    }

    public function findById(int $id): ?User
    {
        $statement = $this->database->query(
            'SELECT id, uname, upassenc, email FROM users WHERE id = ?',
            [$id]
        );

        $row = $statement->fetch();

        return $row ? $this->hydrateUser($row) : null;
    }

    public function findByUsername(string $username): ?User
    {
        $statement = $this->database->query(
            'SELECT id, uname, upassenc, email FROM users WHERE uname = ?',
            [$username]
        );

        $row = $statement->fetch();

        return $row ? $this->hydrateUser($row) : null;
    }

    public function save(User $user): bool
    {
        $this->database->query(
            'INSERT INTO users (uname, upassenc, email) VALUES (?, ?, ?)',
            [
                $user->getUsername(),
                $user->getPasswordHash(),
                $user->getEmail(),
            ]
        );

        return true;
    }

    /**
     * Hydrate User entity from database row.
     *
     * Clean Code: Extract method for clarity
     */
    private function hydrateUser(array $row): User
    {
        return User::create(
            (int) $row['id'],
            $row['uname'],
            $row['upassenc'],
            $row['email'] ?? null
        );
    }
}
