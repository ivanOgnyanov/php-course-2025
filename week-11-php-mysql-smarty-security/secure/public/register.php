<?php
// Регистрация на нов потребител - паролата се записва само като хеш
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/passwords.php';

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();

    $username = postedString('username');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if (!is_string($password) || !is_string($confirm)) {
        $password = $confirm = '';
    }

    if (!preg_match('/^[\p{L}\p{N}_.-]{3,50}$/u', $username)) {
        $errors[] = 'Името трябва да е между 3 и 50 символа - букви, цифри, точка, тире и долна черта.';
    }
    $errors = array_merge($errors, validateNewPassword($password, $username));
    if ($password !== $confirm) {
        $errors[] = 'Двете пароли не съвпадат.';
    }

    if (!$errors) {
        // При регистрация съобщението „заето име“ е неизбежно. Срещу масово проверяване на имена
        // помагат ограничаването на заявките и CAPTCHA (вж. лекцията).
        $exists = $mysqli->execute_query('SELECT 1 FROM users WHERE username = ?', [$username])->num_rows > 0;
        if ($exists) {
            $errors[] = 'Това име вече е заето.';
        }
    }

    if (!$errors) {
        $mysqli->execute_query(
            'INSERT INTO users (username, password_hash) VALUES (?, ?)',   // ролята е 'user' по подразбиране
            [$username, password_hash($password, PASSWORD_DEFAULT)]
        );
        logSecurityEvent('user_registered', ['username' => $username]);

        header('Location: login_forma.php?err=3');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Регистрация</title>
	<link rel="stylesheet" href="login.css">
</head>
<body>
	<main class="auth-page">
		<form class="auth-form" method="POST">
			<h1>Регистрация</h1>
			<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

			<label for="username">Име</label>
			<input type="text" id="username" name="username" required maxlength="50" autocomplete="username"
				value="<?= htmlspecialchars($username) ?>">

			<label for="password">Парола (поне <?= MIN_PASSWORD_LENGTH ?> символа)</label>
			<input type="password" id="password" name="password" required
				minlength="<?= MIN_PASSWORD_LENGTH ?>" maxlength="<?= MAX_PASSWORD_LENGTH ?>" autocomplete="new-password">

			<label for="password_confirm">Повторете паролата</label>
			<input type="password" id="password_confirm" name="password_confirm" required
				minlength="<?= MIN_PASSWORD_LENGTH ?>" maxlength="<?= MAX_PASSWORD_LENGTH ?>" autocomplete="new-password">

			<p class="auth-hint">Дългата фраза („зелен-трамвай-пее-в-дъжда“) се помни по-лесно и се отгатва по-трудно от кратка парола със специални знаци.</p>

			<button type="submit">Регистрация</button>

			<p class="auth-link">Имате акаунт? <a href="login_forma.php">Вход</a></p>
		</form>

		<?php if ($errors): ?>
			<div class="message message-error">
				<ul>
					<?php foreach ($errors as $error): ?>
						<li><?= htmlspecialchars($error) ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</main>
</body>
</html>
