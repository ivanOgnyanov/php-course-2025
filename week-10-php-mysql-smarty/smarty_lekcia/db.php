<?php
/**
 * Конфигурация за връзка с базата данни
 * ЗАБЕЛЕЖКА: Credentials се зареждат от .env файл за сигурност!
 */

// Зареждане на .env файла (само ако Composer autoload е наличен)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';

    // Зареждане на environment variables от .env файл
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);

    // Зареждане само ако .env съществува
    if (file_exists(__DIR__ . '/.env')) {
        $dotenv->load();
    }
}

// Вземане на credentials от environment variables
$sql_host = $_ENV['DB_HOST'];
$sql_user = $_ENV['DB_USER'];
$sql_pass = $_ENV['DB_PASS'];
$sql_database = $_ENV['DB_NAME'];

// Създаване на връзка с базата данни
$link = mysqli_connect($sql_host, $sql_user, $sql_pass, $sql_database);

// Проверка за грешка при свързване
if (!$link) {
    // ЗАБЕЛЕЖКА: Никога не показвайте детайли за грешката на потребителите!
    error_log('Database connection failed: ' . mysqli_connect_error());
    die('Грешка при свързване с базата данни. Моля, опитайте по-късно.');
}

mysqli_set_charset($link, 'utf8');

/**
 * Конфигурация на сигурни session настройки
 * ЗАБЕЛЕЖКА: Тези настройки защитават от session hijacking и XSS атаки
 */
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);  // Защита от XSS атаки чрез JavaScript
    ini_set('session.cookie_secure', 0);     // За HTTPS (в production трябва да е 1)
    ini_set('session.cookie_samesite', 'Strict'); // Защита от CSRF атаки
    ini_set('session.use_strict_mode', 1);   // Защита от session fixation
}

/**
 * Генериране на CSRF token
 * ЗАБЕЛЕЖКА: CSRF токенът защитава от Cross-Site Request Forgery атаки
 *
 * @return string CSRF token
 */
if (!function_exists('generate_csrf_token')) {
    function generate_csrf_token() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

/**
 * Валидиране на CSRF token
 * ЗАБЕЛЕЖКА: Винаги валидирайте CSRF токена при POST заявки!
 *
 * @param string $token Токенът за проверка
 * @return bool Дали токенът е валиден
 */
if (!function_exists('validate_csrf_token')) {
    function validate_csrf_token($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }

        // Използваме hash_equals() за защита от timing attacks
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

/**
 * Валидиране на изображение
 * ЗАБЕЛЕЖКА: MIME type може да се подправи! Винаги проверявайте реалното съдържание!
 *
 * @param string $file_path Пътят до файла
 * @return bool Дали файлът е валидно изображение
 */
if (!function_exists('validate_image')) {
    function validate_image($file_path) {
        // Проверка на реалното съдържание на файла
        $image_info = @getimagesize($file_path);

        if ($image_info === false) {
            return false;
        }

        // Разрешени MIME types
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

        return in_array($image_info['mime'], $allowed_types);
    }
}

/**
 * Генериране на безопасно име на файл
 * ЗАБЕЛЕЖКА: Никога не използвайте директно потребителското име на файла!
 *
 * @param string $original_filename Оригиналното име на файла
 * @return string Безопасно име на файла
 */
if (!function_exists('generate_safe_filename')) {
    function generate_safe_filename($original_filename) {
        // Вземаме само разширението
        $extension = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));

        // Whitelist на разрешени разширения
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extension, $allowed_extensions)) {
            return false;
        }

        // Генериране на случайно име с timestamp
        $timestamp = date('YmdHis');
        $random = bin2hex(random_bytes(8));

        return "{$timestamp}_{$random}.{$extension}";
    }
}

?>