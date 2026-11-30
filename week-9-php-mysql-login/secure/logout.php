<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/remember.php';

if (isset($_COOKIE['remember_token'])) {
    $mysqli->execute_query(
        'DELETE FROM remember_tokens WHERE token_hash = ?',
        [hash('sha256', $_COOKIE['remember_token'])]
    );
    setRememberCookie('', time() - 3600);
}

$_SESSION = [];
session_destroy();

header('Location: login_forma.php?err=2');
exit;
