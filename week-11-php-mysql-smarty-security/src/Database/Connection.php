<?php
/**
 * Database Connection Class
 * ЗАБЕЛЕЖКА: Този клас демонстрира Singleton pattern и правилно управление на PDO връзка
 */

namespace App\Database;

use PDO;
use PDOException;

class Connection
{
    private static ?Connection $instance = null;
    private ?PDO $pdo = null;

    /**
     * Private constructor - Singleton pattern
     * ЗАБЕЛЕЖКА: Конструкторът е private, за да предотврати директно инстанциране
     */
    private function __construct()
    {
        $this->connect();
    }

    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}

    /**
     * Prevent unserialization of the instance
     */
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }

    /**
     * Get singleton instance
     * ЗАБЕЛЕЖКА: Използваме Singleton, за да имаме само една връзка към базата
     *
     * @return Connection
     */
    public static function getInstance(): Connection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Establish database connection
     * ЗАБЕЛЕЖКА: Вижте как използваме PDO с правилни настройки за сигурност
     *
     * @throws PDOException
     */
    private function connect(): void
    {
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $dbname = $_ENV['DB_NAME'] ?? 'lekcii';
        $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';
        $username = $_ENV['DB_USER'] ?? 'root';
        $password = $_ENV['DB_PASS'] ?? '';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

        $options = [
            // ВАЖНО: Използваме prepared statements и забраняваме emulated prepares
            PDO::ATTR_EMULATE_PREPARES => false,

            // Хвърляме exceptions при грешки вместо тихо да ги игнорираме
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Fetch mode по подразбиране - associative array
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            // Използваме native prepared statements на MySQL
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            // ЗАБЕЛЕЖКА: Не показваме детайли за грешката на потребителя!
            error_log('Database connection failed: ' . $e->getMessage());
            throw new PDOException('Database connection error. Please contact administrator.');
        }
    }

    /**
     * Get PDO connection
     * ЗАБЕЛЕЖКА: Това е единственият начин да получите PDO обекта
     *
     * @return PDO
     */
    public function getPdo(): PDO
    {
        if ($this->pdo === null) {
            $this->connect();
        }

        return $this->pdo;
    }

    /**
     * Execute a query with parameters
     * ЗАБЕЛЕЖКА: Удобен метод за изпълнение на prepared statements
     *
     * @param string $sql SQL заявка с placeholders
     * @param array $params Параметри за prepared statement
     * @return \PDOStatement
     */
    public function query(string $sql, array $params = []): \PDOStatement
    {
        try {
            $stmt = $this->getPdo()->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log('Query failed: ' . $e->getMessage() . ' | SQL: ' . $sql);
            throw new PDOException('Database query error. Please try again later.');
        }
    }

    /**
     * Begin transaction
     * ЗАБЕЛЕЖКА: Използвайте транзакции за операции, които трябва да са атомарни
     */
    public function beginTransaction(): bool
    {
        return $this->getPdo()->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit(): bool
    {
        return $this->getPdo()->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback(): bool
    {
        return $this->getPdo()->rollBack();
    }

    /**
     * Get last insert ID
     */
    public function lastInsertId(): string
    {
        return $this->getPdo()->lastInsertId();
    }

    /**
     * Close connection
     */
    public function close(): void
    {
        $this->pdo = null;
    }
}
