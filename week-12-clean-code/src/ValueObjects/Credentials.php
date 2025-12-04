<?php

declare(strict_types=1);

namespace App\ValueObjects;

use App\Exceptions\ValidationException;

/**
 * Value Object for login credentials.
 *
 * Clean Code: Validates on construction, guarantees valid state
 */
final readonly class Credentials
{
    private const MIN_USERNAME_LENGTH = 3;
    private const MAX_USERNAME_LENGTH = 50;
    private const MIN_PASSWORD_LENGTH = 6;

    private function __construct(
        private string $username,
        private string $password,
    ) {
    }

    /**
     * @throws ValidationException
     */
    public static function fromInput(string $username, string $password): self
    {
        $username = trim($username);

        self::validateUsername($username);
        self::validatePassword($password);

        return new self($username, $password);
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * @throws ValidationException
     */
    private static function validateUsername(string $username): void
    {
        $length = mb_strlen($username);

        if ($length < self::MIN_USERNAME_LENGTH || $length > self::MAX_USERNAME_LENGTH) {
            throw ValidationException::invalidUsername();
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            throw ValidationException::invalidUsernameFormat();
        }
    }

    /**
     * @throws ValidationException
     */
    private static function validatePassword(string $password): void
    {
        if (mb_strlen($password) < self::MIN_PASSWORD_LENGTH) {
            throw ValidationException::invalidPassword();
        }
    }
}
