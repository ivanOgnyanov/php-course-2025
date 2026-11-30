<?php
// Упражнение 9
require_once __DIR__ . '/lab.php';
requireLogin();

// ❌ A01: не се проверява CSRF токен - заявката може да дойде от всяка страница
// ❌ $_REQUEST приема и GET - достатъчен е линк или <img src="change_email.php?email=...">
$newEmail = $_REQUEST['email'] ?? '';

$mysqli->execute_query('UPDATE users SET email = ? WHERE id = ?', [$newEmail, $_SESSION['user_id']]);

header('Location: profile.php?changed=1');
exit;
