<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Вход в системата</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

	<form method="POST" action="check_login.php">
		<table>
			<tr>
				<td>Име:</td>
				<td><input type="text" name="user" class="kutii" required autocomplete="username" /></td>
			</tr>
			<tr>
				<td>Парола:</td>
				<td><input type="password" name="pass" class="kutii" required autocomplete="current-password" /></td>
			</tr>
			<tr>
				<td></td>
				<td style="text-align: left; padding: 15px 0;">
					<input type="checkbox" name="remember_me" id="remember_me">
					<label for="remember_me">Запомни ме</label>
				</td>
			</tr>
			<tr>
				<td></td>
				<td style="text-align: right; padding-top: 10px;">
					<input type="submit" value="Вход" />
				</td>
			</tr>
		</table>
	</form>

	<?php
	if (isset($_GET['err'])) {
		$err_code = (int)$_GET['err'];
		echo '<div style="max-width: 400px; margin: 20px auto; text-align: center;">';
		switch ($err_code) {
			case 1:
				echo '<img src="police.jpg" alt="Грешка" />';
				echo '<p style="color: white; background: rgba(255, 0, 0, 0.3); padding: 15px; border-radius: 5px;">Грешно потребителско име и/или парола!</p>';
				break;
			case 2:
				echo '<p style="color: white; background: rgba(0, 255, 0, 0.3); padding: 15px; border-radius: 5px;">Излязохте успешно от системата</p>';
				break;
			default:
				echo '<p style="color: white; background: rgba(255, 165, 0, 0.3); padding: 15px; border-radius: 5px;">Възникна неочаквана грешка!</p>';
		}
		echo '</div>';
	}
	?>
</body>
</html>
