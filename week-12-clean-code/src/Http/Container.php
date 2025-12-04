<?php

declare(strict_types=1);

namespace App\Http;

use App\Contracts\AuthenticatorInterface;
use App\Contracts\FileUploaderInterface;
use App\Contracts\ImageRepositoryInterface;
use App\Contracts\TokenGeneratorInterface;
use App\Contracts\UserRepositoryInterface;
use App\Infrastructure\Database\DatabaseConnection;
use App\Infrastructure\Repositories\MySqlImageRepository;
use App\Infrastructure\Repositories\MySqlUserRepository;
use App\Services\AuthenticationService;
use App\Services\CsrfTokenService;
use App\Services\GalleryService;
use App\Services\ImageUploadService;

/**
 * Simple dependency container.
 *
 * Clean Code Principles:
 * - Dependency Injection: Centralizes object creation
 * - Lazy Loading: Creates instances only when needed
 * - Single Responsibility: Only handles dependency resolution
 *
 * Note: In production, use a proper DI container (PHP-DI, Symfony DI, etc.)
 */
final class Container
{
    private static ?self $instance = null;
    private array $services = [];

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getDatabase(): DatabaseConnection
    {
        return $this->resolve('database', fn() => DatabaseConnection::getInstance());
    }

    public function getUserRepository(): UserRepositoryInterface
    {
        return $this->resolve('user_repository', fn() => new MySqlUserRepository(
            $this->getDatabase()
        ));
    }

    public function getImageRepository(): ImageRepositoryInterface
    {
        return $this->resolve('image_repository', fn() => new MySqlImageRepository(
            $this->getDatabase()
        ));
    }

    public function getAuthenticator(): AuthenticatorInterface
    {
        return $this->resolve('authenticator', fn() => new AuthenticationService(
            $this->getUserRepository(),
            (int) ($_ENV['SESSION_LIFETIME'] ?? 7200)
        ));
    }

    public function getCsrfService(): TokenGeneratorInterface
    {
        return $this->resolve('csrf', fn() => new CsrfTokenService(
            (int) ($_ENV['CSRF_TOKEN_LIFETIME'] ?? 3600)
        ));
    }

    public function getImageUploader(): FileUploaderInterface
    {
        return $this->resolve('uploader', fn() => new ImageUploadService(
            $_ENV['UPLOAD_DIR'] ?? 'storage/uploads/',
            (int) ($_ENV['UPLOAD_MAX_SIZE'] ?? 10485760),
            $_ENV['ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,gif',
            $_ENV['ALLOWED_MIME_TYPES'] ?? 'image/jpeg,image/png,image/gif'
        ));
    }

    public function getGalleryService(): GalleryService
    {
        return $this->resolve('gallery', fn() => new GalleryService(
            $this->getImageRepository(),
            $this->getImageUploader()
        ));
    }

    private function resolve(string $key, callable $factory): mixed
    {
        if (!isset($this->services[$key])) {
            $this->services[$key] = $factory();
        }

        return $this->services[$key];
    }
}
