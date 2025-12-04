<?php

declare(strict_types=1);

namespace App\Entities;

/**
 * User entity representing a domain user.
 *
 * Clean Code Principles Applied:
 * - Immutable where possible (readonly properties)
 * - Meaningful property names
 * - Encapsulation - no public setters, use factory methods
 */
final class User
{
    public function __construct(
        private readonly int $id,
        private readonly string $username,
        private readonly string $passwordHash,
        private readonly ?string $email = null,
    ) {
    }

    public static function create(
        int $id,
        string $username,
        string $passwordHash,
        ?string $email = null
    ): self {
        return new self($id, $username, $passwordHash, $email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function verifyPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->passwordHash);
    }
}
