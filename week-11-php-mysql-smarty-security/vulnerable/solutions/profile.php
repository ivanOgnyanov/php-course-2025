<?php
// Решение на упражнение 9 - формата и обработката в един файл
require_once __DIR__ . '/../lab.php';
require_once __DIR__ . '/csrf.php';
requireLogin();

$error = '';

// ✅ промяната се приема само с POST ($_POST, а не $_REQUEST) и с валиден CSRF токен
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();

    $newEmail = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if ($newEmail === false) {
        $error = 'Невалиден имейл адрес.';
    } else {
        $mysqli->execute_query('UPDATE users SET email = ? WHERE id = ?', [$newEmail, $_SESSION['user_id']]);
        header('Location: profile.php?changed=1');
        exit;
    }
}

$email = $mysqli->execute_query('SELECT email FROM users WHERE id = ?', [$_SESSION['user_id']])->fetch_row()[0];

pageHeader('Профил', 'Решение на упражнение 9');
?>
<p>Текущ имейл: <strong><?= htmlspecialchars($email) ?></strong></p>

<?php if (isset($_GET['changed'])): ?>
    <div class="message message-success">Имейлът е сменен.</div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="message message-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="lab-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
    <input type="email" name="email" placeholder="Нов имейл" required>
    <button type="submit">Смени имейла</button>
</form>
<p class="hint">В истинско приложение смяната на имейла изисква и текущата парола или потвърждение от стария адрес.</p>
<?php pageFooter();
