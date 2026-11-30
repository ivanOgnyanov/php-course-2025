<?php
// Регистрация на нов потребител - паролата се записва само като хеш
require_once __DIR__ . '/db.php';

$errors   = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
        $errors[] = 'Името трябва да е между 3 и 50 символа.';
    }
    if (mb_strlen($password) < 8) {
        $errors[] = 'Паролата трябва да е поне 8 символа.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Двете пароли не съвпадат.';
    }

    if (!$errors) {
        $exists = $mysqli->execute_query('SELECT id FROM users WHERE username = ?', [$username])->num_rows > 0;
        if ($exists) {
            $errors[] = 'Това име вече е заето.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $mysqli->execute_query('INSERT INTO users (username, password_hash) VALUES (?, ?)', [$username, $hash]);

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

			<label for="username">Име</label>
			<input type="text" id="username" name="username" required autocomplete="username"
				value="<?= htmlspecialchars($username) ?>">

			<label for="password">Парола (поне 8 символа)</label>
			<input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">

			<label for="password_confirm">Повторете паролата</label>
			<input type="password" id="password_confirm" name="password_confirm" required minlength="8" autocomplete="new-password">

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
