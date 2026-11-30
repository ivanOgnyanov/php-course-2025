<?php
// Вход, проверка за влязъл потребител и проверка на ролята
require_once __DIR__ . '/remember.php';

/**
 * Записва потребителя в сесията след успешен вход.
 */
function loginUser(array $user): void
{
    session_regenerate_id(true);   // нов идентификатор на сесията - защита от session fixation
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['started_at'] = time();
}

/**
 * В началото на всяка страница само за влезли потребители.
 * Без сесия се опитва вход с бисквитката „Запомни ме“, иначе пренасочва към формата за вход.
 */
function requireLogin(mysqli $mysqli): void
{
    if (!isset($_SESSION['user_id'])) {
        loginFromRememberCookie($mysqli);
    }

    if (!isset($_SESSION['user_id'])) {
        header('Location: login_forma.php');
        exit;
    }
}

/**
 * Спира заявката, ако влезлият потребител няма нужната роля.
 * Ролята се записва в сесията при вход (колоната users.role).
 */
function requireRole(string $role): void
{
    if (($_SESSION['role'] ?? '') !== $role) {
        logSecurityEvent('access_denied', ['page' => $_SERVER['SCRIPT_NAME'], 'required_role' => $role]);
        http_response_code(403);
        exit('Нямате достъп до тази страница.');
    }
}
