<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/auth.php';
require_once APP_ROOT . '/src/login_attempts.php';

requirePostRequest();
requireValidCsrfToken();

// Хеш на произволна парола. Използва се, когато потребителят не съществува, за да отнеме проверката
// същото време - иначе по по-бързия отговор нападателят би разбрал кои имена са регистрирани.
const DUMMY_PASSWORD_HASH = '$2y$10$a8Rd.bpUDExXeOhhygNBo.1ZkvxswMl5y9ov460B77K7mxPIep2Qe';

$ipAddress = $_SERVER['REMOTE_ADDR'];

if (isLoginBlocked($mysqli, $ipAddress)) {
    logSecurityEvent('login_blocked');
    header('Location: login_forma.php?err=4');
    exit;
}

$username = postedString('username');
$password = $_POST['password'] ?? '';
$password = is_string($password) ? $password : '';   // паролата не се trim-ва - интервалите са част от нея

$user = $mysqli->execute_query(
    'SELECT id, username, password_hash, role FROM users WHERE username = ?',
    [$username]
)->fetch_assoc();

$isPasswordCorrect = password_verify($password, $user['password_hash'] ?? DUMMY_PASSWORD_HASH);

if ($user === null || !$isPasswordCorrect) {
    recordFailedLogin($mysqli, $username, $ipAddress);
    logSecurityEvent('login_failed', ['username' => $username]);   // името - да, паролата - никога
    header('Location: login_forma.php?err=1');                     // едно съобщение и в двата случая
    exit;
}

// PHP е сменил алгоритъма или cost по подразбиране - хешът се обновява, докато паролата е налична
if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
    $mysqli->execute_query(
        'UPDATE users SET password_hash = ? WHERE id = ?',
        [password_hash($password, PASSWORD_DEFAULT), $user['id']]
    );
}

loginUser($user);
logSecurityEvent('login_success', ['username' => $user['username']]);

if (isset($_POST['remember_me'])) {
    issueRememberToken($mysqli, (int) $user['id']);
}

header('Location: index.php');
exit;
