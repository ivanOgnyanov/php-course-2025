<?php
// Упражнения 1 и 2
require_once __DIR__ . '/lab.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ❌ A05: стойностите от формата са слепени в SQL заявката
    // ❌ A04: паролите се пазят и сравняват в явен вид
    $user = $mysqli->query(
        "SELECT id, username, role FROM users WHERE username = '$username' AND password = '$password'"
    )->fetch_assoc();

    // ❌ A07: отделна проверка за името - различните съобщения издават кои потребители съществуват
    $userExists = $mysqli->query("SELECT id FROM users WHERE username = '$username'")->num_rows > 0;

    if ($user !== null) {
        // ❌ A07: без session_regenerate_id(true) и без ограничение на неуспешните опити
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php');
        exit;
    }

    $error = $userExists ? 'Грешна парола.' : 'Няма потребител с такова име.';
}

pageHeader('Вход', 'Упражнения 1 и 2');
?>
<form method="POST" class="lab-form stacked">
    <input type="text" name="username" placeholder="Потребителско име" required>
    <input type="text" name="password" placeholder="Парола" required>
    <button type="submit">Вход</button>
</form>
<p class="hint">Полето за паролата е нарочно с <code>type="text"</code> - за да виждате какво въвеждате.</p>

<?php if ($error !== ''): ?>
    <div class="message message-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php pageFooter();
