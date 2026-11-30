<?php
// Помощни функции за „Запомни ме“
const REMEMBER_LIFETIME = 60 * 60 * 24 * 30;   // 30 дни

function setRememberCookie(string $value, int $expires): void
{
    setcookie('remember_token', $value, [
        'expires' => $expires, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax',
    ]);
}

function issueRememberToken(mysqli $mysqli, int $userId): void
{
    $token   = bin2hex(random_bytes(32));   // 64 шестнадесетични символа, криптографски случайни
    $expires = time() + REMEMBER_LIFETIME;

    $mysqli->execute_query(
        'INSERT INTO remember_tokens (user_id, token_hash, expires_at, user_agent)
         VALUES (?, ?, FROM_UNIXTIME(?), ?)',
        [$userId, hash('sha256', $token), $expires, substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]
    );

    setRememberCookie($token, $expires);
}
