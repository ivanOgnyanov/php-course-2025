<?php
/**
 * Authentication Class
 * ЗАБЕЛЕЖКА: Този клас демонстрира модерна автентикация с password_hash()
 */

namespace App\Auth;

use App\Database\Connection;
use PDO;

class Auth
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance()->getPdo();
    }

    /**
     * Login user
     * ЗАБЕЛЕЖКА: Използваме password_verify() вместо MD5!
     *
     * @param string $username
     * @param string $password
     * @return bool|array False при грешка, array с user data при успех
     */
    public function login(string $username, string $password): bool|array
    {
        // Input validation
        if (strlen($username) < 3 || strlen($username) > 50) {
            error_log('Invalid username length: ' . $username);
            return false;
        }

        // Fetch user with prepared statement
        $stmt = $this->pdo->prepare('SELECT id, uname, upassenc FROM users WHERE uname = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user) {
            error_log('Login failed - user not found: ' . $username);
            return false;
        }

        // Verify password with bcrypt
        if (!password_verify($password, $user['upassenc'])) {
            error_log('Login failed - incorrect password for user: ' . $username);
            return false;
        }

        // Success - set session and regenerate ID
        $this->setSession($user);

        return $user;
    }

    /**
     * Set session variables
     * ЗАБЕЛЕЖКА: session_regenerate_id() предотвратява session fixation
     */
    private function setSession(array $user): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Регенериране на session ID за защита от session fixation
        session_regenerate_id(true);

        $_SESSION['valid_user'] = $user['uname'];
        $_SESSION['valid_user_id'] = $user['id'];
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['valid_user'])) {
            return false;
        }

        // Проверка за session timeout (2 часа по подразбиране)
        $sessionLifetime = $_ENV['SESSION_LIFETIME'] ?? 7200;
        if (isset($_SESSION['last_activity']) &&
            (time() - $_SESSION['last_activity']) > $sessionLifetime) {
            $this->logout();
            return false;
        }

        // Обновяване на last activity
        $_SESSION['last_activity'] = time();

        return true;
    }

    /**
     * Require authentication - redirect if not logged in
     */
    public function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            header('Location: login_forma.php');
            exit;
        }
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Изчистваме всички session данни
        $_SESSION = [];

        // Изтриваме session cookie
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Унищожаваме session
        session_destroy();
    }

    /**
     * Get current user ID
     */
    public function getUserId(): ?int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['valid_user_id'] ?? null;
    }

    /**
     * Get current username
     */
    public function getUsername(): ?string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['valid_user'] ?? null;
    }
}
