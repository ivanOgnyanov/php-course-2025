<?php
// Решение на упражнения 1 и 2
require_once __DIR__ . '/../lab.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ✅ prepared statement - въведеното остава данни и не променя заявката
    $user = $mysqli->execute_query(
        'SELECT id, username, password_hash, role FROM users WHERE username = ?',
        [$username]
    )->fetch_assoc();

    // ✅ паролата се сравнява с хеша (password_verify), а не в явен вид
    if ($user !== null && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);   // ✅ нов идентификатор на сесията след вход
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: ../index.php');
        exit;
    }

    // ✅ едно и също съобщение - не издава дали потребителят съществува
    $error = 'Грешно потребителско име или парола.';
}

// Срещу brute force (упражнение 2) липсва още ограничаването на опитите -
// вижте ../../secure/src/login_attempts.php и ../../secure/public/check_login.php

pageHeader('Вход', 'Решение на упражнения 1 и 2');
?>
<form method="POST" class="lab-form stacked">
    <input type="text" name="username" placeholder="Потребителско име" required>
    <input type="password" name="password" placeholder="Парола" required>
    <button type="submit">Вход</button>
</form>

<?php if ($error !== ''): ?>
    <div class="message message-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php pageFooter();
