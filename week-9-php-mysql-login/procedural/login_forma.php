<?php
// Съобщение според кода в адреса: login_forma.php?err=1
$messages = [
    1 => ['error', 'Грешно потребителско име и/или парола!'],
    2 => ['success', 'Излязохте успешно от системата.'],
];
[$messageType, $messageText] = $messages[(int) ($_GET['err'] ?? 0)] ?? [null, null];
?>
<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Вход в системата</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<main class="auth-page">
		<form class="auth-form" method="POST" action="check_login.php">
			<h1>Вход</h1>

			<label for="user">Име</label>
			<input type="text" id="user" name="user" required autocomplete="username">

			<label for="pass">Парола</label>
			<input type="password" id="pass" name="pass" required autocomplete="current-password">

			<label class="checkbox">
				<input type="checkbox" name="remember_me"> Запомни ме
			</label>

			<button type="submit">Вход</button>
		</form>

		<?php if ($messageType !== null): ?>
			<div class="message message-<?= $messageType ?>">
				<?php if ($messageType === 'error'): ?><img src="police.jpg" alt=""><?php endif; ?>
				<?= htmlspecialchars($messageText) ?>
			</div>
		<?php endif; ?>
	</main>
</body>
</html>
