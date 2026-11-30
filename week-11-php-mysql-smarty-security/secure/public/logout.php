<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/remember.php';

// Изходът е POST с CSRF токен (бутон във формата в менюто), а не линк:
// иначе чужд сайт би могъл да изкара потребителя от системата с <img src=".../logout.php">
requirePostRequest();
requireValidCsrfToken();

forgetRememberToken($mysqli);

$_SESSION = [];
session_destroy();
setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/']);

header('Location: login_forma.php?err=2');
exit;
