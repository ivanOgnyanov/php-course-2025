<?php
// Включва се в началото на всяка страница, достъпна само за влезли потребители:
//   require_once __DIR__ . '/auth.php';
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/remember.php';

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $row = $mysqli->execute_query(
        'SELECT rt.id, u.id AS user_id, u.username
         FROM remember_tokens rt
         JOIN users u ON u.id = rt.user_id
         WHERE rt.token_hash = ? AND rt.expires_at > NOW()',
        [hash('sha256', $_COOKIE['remember_token'])]
    )->fetch_assoc();

    if ($row !== null) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $row['user_id'];
        $_SESSION['username'] = $row['username'];
        // token rotation
        $mysqli->execute_query('DELETE FROM remember_tokens WHERE id = ?', [$row['id']]);
        issueRememberToken($mysqli, (int) $row['user_id']);
    } else {
        setRememberCookie('', time() - 3600);   // невалиден токен - изтриваме бисквитката
    }
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login_forma.php');
    exit;
}
