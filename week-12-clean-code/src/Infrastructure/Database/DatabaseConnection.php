<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Exceptions\DatabaseException;
use PDO;
use PDOException;
use PDOStatement;

/**
 * Database connection wrapper.
 *
 * Clean Code Principles:
 * - Single Responsibility: Only handles DB connection and queries
 * - Fail Fast: Throws exceptions immediately on errors
 * - No Magic Numbers: Uses named constants and env variables
 */
final class DatabaseConnection
{
    private static ?self $instance = null;
    private ?PDO $pdo = null;

    private function __construct()
    {
        $this->connect();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    public function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $statement = $this->pdo->prepare($sql);
            $statement->execute($params);

            return $statement;
        } catch (PDOException $e) {
            throw DatabaseException::queryFailed($e->getMessage());
        }
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    private function connect(): void
    {
        $dsn = $this->buildDsn();
        $options = $this->getConnectionOptions();

        try {
            $this->pdo = new PDO(
                $dsn,
                $this->getEnv('DB_USER', 'root'),
                $this->getEnv('DB_PASS', ''),
                $options
            );
        } catch (PDOException $e) {
            throw DatabaseException::connectionFailed($e->getMessage());
        }
    }

    private function buildDsn(): string
    {
        return sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $this->getEnv('DB_HOST', 'localhost'),
            $this->getEnv('DB_PORT', '3306'),
            $this->getEnv('DB_NAME', 'lekcii'),
            $this->getEnv('DB_CHARSET', 'utf8mb4')
        );
    }

    private function getConnectionOptions(): array
    {
        return [
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];
    }

    private function getEnv(string $key, string $default): string
    {
        return $_ENV[$key] ?? $default;
    }

    private function __clone()
    {
    }

    public function __wakeup()
    {
        throw new \RuntimeException('Cannot unserialize singleton');
    }
}
