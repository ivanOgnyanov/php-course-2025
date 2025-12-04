<?php
/**
 * Login форма
 * ЗАБЕЛЕЖКА: Този файл демонстрира CSRF защита
 */

include_once('db.php');
session_start();

// Ако потребителят вече е логнат, пренасочи го към index
if (isset($_SESSION['valid_user'])) {
	$host = $_SERVER['HTTP_HOST'];
	$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
	$extra = 'index.php';
	header("Location: http://$host$uri/$extra");
	exit;
}

// Генериране на CSRF token за формата
$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Вход | Instagram</title>
	<link rel="stylesheet" href="style2.css" type="text/css">
</head>
<body>
	<form method="POST" action="check_login.php">
		<!-- CSRF Token - ЗАБЕЛЕЖКА: Този скрит input защитава от CSRF атаки -->
		<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">

		<table align="center">
			<tr>
				<td align="left">Име: </td>
				<td><input type="text" name="user" class="kutii" required /></td>
			</tr>

			<tr>
				<td align="left">Парола: </td>
				<td><input type="password" name="pass" class="kutii" required /></td>
			</tr>

			<tr>
				<td align="left">&nbsp;</td>
				<td align="left">
					<input type="checkbox" name="remember_me" id="remember_me">
					<label for="remember_me">Запомни ме</label>
				</td>
			</tr>

			<tr>
				<td>&nbsp;</td>
				<td align="right"><input type="submit" value="Вход" /></td>
			</tr>
		</table>
	</form>

	<?php
	if (isset($_GET['err'])) {
		$err_code = intval($_GET['err']); // Валидация на input

		switch ($err_code) {
			case 1:
				echo '<img src="police.jpg" alt="Error" />Грешно потребителско име и/или парола';
				break;
			case 2:
				echo 'Излязохте успешно от системата';
				break;
			default:
				echo 'Възникна неочаквана грешка!';
		}
	}
	?>
</body>
</html>
