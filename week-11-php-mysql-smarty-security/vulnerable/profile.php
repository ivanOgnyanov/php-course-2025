<?php
// Упражнение 9 - формата изпраща към change_email.php
require_once __DIR__ . '/lab.php';
requireLogin();

$email = $mysqli->execute_query('SELECT email FROM users WHERE id = ?', [$_SESSION['user_id']])->fetch_row()[0];

pageHeader('Профил', 'Упражнение 9');
?>
<p>Текущ имейл: <strong><?= htmlspecialchars($email) ?></strong></p>
<p class="hint">Имейлът се използва за възстановяване на паролата. Който го смени, може да поеме акаунта.</p>

<?php if (isset($_GET['changed'])): ?>
    <div class="message message-success">Имейлът е сменен.</div>
<?php endif; ?>

<!-- ❌ A01: формата няма CSRF токен -->
<form method="POST" action="change_email.php" class="lab-form">
    <input type="email" name="email" placeholder="Нов имейл" required>
    <button type="submit">Смени имейла</button>
</form>
<?php pageFooter();
