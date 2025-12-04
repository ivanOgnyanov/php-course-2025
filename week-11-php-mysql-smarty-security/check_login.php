<?php
/**
 * Login Processing
 * ЗАБЕЛЕЖКА: Виждайте многослойната защита!
 */

define('APP_RUNNING', true);
require_once 'bootstrap.php';

use App\Auth\Auth;
use App\Security\CSRF;

// Само POST заявки
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login_forma.php');
}

// CSRF валидация
if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
    error_log('CSRF token validation failed for login attempt');
    redirect('login_forma.php?err=3');
}

// Input валидация
if (!isset($_POST['user']) || !isset($_POST['pass'])) {
    redirect('login_forma.php?err=1');
}

$username = trim($_POST['user']);
$password = $_POST['pass'];

// Базова валидация
if (empty($username) || empty($password)) {
    redirect('login_forma.php?err=1');
}

// Rate limiting би трябвало да се имплементира тук
// За учебни цели е опростено

$auth = new Auth();
$user = $auth->login($username, $password);

if ($user === false) {
    // Generic error съобщение
    redirect('login_forma.php?err=1');
}

// Success - redirect
redirect('index.php');
