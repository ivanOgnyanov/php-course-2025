<?php
session_start();
require_once __DIR__ . '/db.php';        // създава $mysqli
require_once __DIR__ . '/remember.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$user = $mysqli->execute_query(
    'SELECT id, uname, password_hash FROM users WHERE uname = ?',
    [$username]
)->fetch_assoc();

// password_hash е NULL за стари потребители без хеширана парола - password_verify изисква низ
if ($user === null || !password_verify($password, $user['password_hash'] ?? '')) {
    header('Location: login_forma.php?err=1');
    exit;
}

session_regenerate_id(true);   // нов идентификатор на сесията след вход
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['uname'];

if (isset($_POST['remember_me'])) {
    issueRememberToken($mysqli, (int) $user['id']);
}

header('Location: index.php');
exit;
