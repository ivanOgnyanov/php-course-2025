<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AuthenticatorInterface;
use App\Contracts\UserRepositoryInterface;
use App\Entities\User;
use App\Exceptions\AuthenticationException;
use App\ValueObjects\Credentials;

/**
 * Authentication service handling login/logout.
 *
 * Clean Code Principles:
 * - Single Responsibility: Only authentication logic
 * - Dependency Injection: Repositories injected
 * - Small methods with meaningful names
 * - No side effects in getters
 */
final class AuthenticationService implements AuthenticatorInterface
{
    private const SESSION_USER_KEY = 'authenticated_user';
    private const SESSION_LOGIN_TIME = 'login_time';
    private const SESSION_LAST_ACTIVITY = 'last_activity';

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly int $sessionLifetime = 7200
    ) {
    }

    /**
     * Authenticate user with credentials.
     *
     * @throws AuthenticationException
     */
    public function authenticate(string $username, string $password): ?User
    {
        $credentials = Credentials::fromInput($username, $password);
        $user = $this->userRepository->findByUsername($credentials->getUsername());

        if ($user === null || !$user->verifyPassword($credentials->getPassword())) {
            throw AuthenticationException::invalidCredentials();
        }

        $this->createSession($user);

        return $user;
    }

    public function logout(): void
    {
        $this->ensureSessionStarted();
        $this->destroySession();
    }

    public function isAuthenticated(): bool
    {
        $this->ensureSessionStarted();

        if (!$this->hasValidSession()) {
            return false;
        }

        if ($this->isSessionExpired()) {
            $this->destroySession();
            return false;
        }

        $this->updateLastActivity();

        return true;
    }

    public function getCurrentUser(): ?User
    {
        if (!$this->isAuthenticated()) {
            return null;
        }

        $userId = $_SESSION[self::SESSION_USER_KEY]['id'] ?? null;

        return $userId ? $this->userRepository->findById($userId) : null;
    }

    /**
     * Require authentication or throw.
     *
     * @throws AuthenticationException
     */
    public function requireAuthentication(): User
    {
        $user = $this->getCurrentUser();

        if ($user === null) {
            throw AuthenticationException::notAuthenticated();
        }

        return $user;
    }

    private function createSession(User $user): void
    {
        $this->ensureSessionStarted();
        $this->regenerateSessionId();

        $_SESSION[self::SESSION_USER_KEY] = [
            'id' => $user->getId(),
            'username' => $user->getUsername(),
        ];
        $_SESSION[self::SESSION_LOGIN_TIME] = time();
        $_SESSION[self::SESSION_LAST_ACTIVITY] = time();
    }

    private function destroySession(): void
    {
        $_SESSION = [];

        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        session_destroy();
    }

    private function hasValidSession(): bool
    {
        return isset($_SESSION[self::SESSION_USER_KEY]['id']);
    }

    private function isSessionExpired(): bool
    {
        $lastActivity = $_SESSION[self::SESSION_LAST_ACTIVITY] ?? 0;

        return (time() - $lastActivity) > $this->sessionLifetime;
    }

    private function updateLastActivity(): void
    {
        $_SESSION[self::SESSION_LAST_ACTIVITY] = time();
    }

    private function ensureSessionStarted(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function regenerateSessionId(): void
    {
        session_regenerate_id(true);
    }
}
