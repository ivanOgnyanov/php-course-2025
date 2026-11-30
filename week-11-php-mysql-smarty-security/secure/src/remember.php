<?php
// „Запомни ме“: в бисквитката е случаен токен, а в базата - неговият SHA-256 хеш
const REMEMBER_COOKIE = 'secure_gallery_remember';
const REMEMBER_LIFETIME = 60 * 60 * 24 * 30;   // 30 дни

function setRememberCookie(string $value, int $expires): void
{
    setcookie(REMEMBER_COOKIE, $value, [
        'expires' => $expires, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax',
    ]);
}

function issueRememberToken(mysqli $mysqli, int $userId): void
{
    $token = bin2hex(random_bytes(32));
    $expires = time() + REMEMBER_LIFETIME;

    $mysqli->execute_query(
        'INSERT INTO remember_tokens (user_id, token_hash, expires_at, user_agent)
         VALUES (?, ?, FROM_UNIXTIME(?), ?)',
        [$userId, hash('sha256', $token), $expires, substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]
    );

    setRememberCookie($token, $expires);
}

function loginFromRememberCookie(mysqli $mysqli): void
{
    $token = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (!is_string($token) || $token === '') {
        return;
    }

    $row = $mysqli->execute_query(
        'SELECT rt.id AS token_id, u.id, u.username, u.role
         FROM remember_tokens rt
         JOIN users u ON u.id = rt.user_id
         WHERE rt.token_hash = ? AND rt.expires_at > NOW()',
        [hash('sha256', $token)]
    )->fetch_assoc();

    if ($row === null) {
        setRememberCookie('', time() - 3600);   // невалиден или изтекъл токен - изтриваме бисквитката
        return;
    }

    loginUser($row);
    // всеки токен се използва само веднъж - заменя се с нов
    $mysqli->execute_query('DELETE FROM remember_tokens WHERE id = ?', [$row['token_id']]);
    issueRememberToken($mysqli, (int) $row['id']);
}

function forgetRememberToken(mysqli $mysqli): void
{
    $token = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (is_string($token) && $token !== '') {
        $mysqli->execute_query('DELETE FROM remember_tokens WHERE token_hash = ?', [hash('sha256', $token)]);
    }
    setRememberCookie('', time() - 3600);
}
