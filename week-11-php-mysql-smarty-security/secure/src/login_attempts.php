<?php
// Ограничаване на опитите за вход (brute force)
const MAX_LOGIN_ATTEMPTS = 5;
const ATTEMPT_WINDOW_MINUTES = 15;

/**
 * Броят се неуспешните опити от IP адреса, а не за потребителското име - иначе всеки би могъл
 * умишлено да заключи чужд акаунт с 5 грешни пароли.
 */
function isLoginBlocked(mysqli $mysqli, string $ipAddress): bool
{
    $failedAttempts = $mysqli->execute_query(
        'SELECT COUNT(*) FROM login_attempts
         WHERE ip_address = ? AND attempted_at > NOW() - INTERVAL ? MINUTE',
        [$ipAddress, ATTEMPT_WINDOW_MINUTES]
    )->fetch_row()[0];

    return $failedAttempts >= MAX_LOGIN_ATTEMPTS;
}

/**
 * Записва неуспешен опит. Успешният вход не изтрива опитите - иначе нападател със собствен
 * акаунт би нулирал брояча, като влиза в него след всеки 4 опита за чужд акаунт.
 */
function recordFailedLogin(mysqli $mysqli, string $username, string $ipAddress): void
{
    $mysqli->execute_query(
        'INSERT INTO login_attempts (username, ip_address) VALUES (?, ?)',
        [mb_substr($username, 0, 50), $ipAddress]
    );
}
