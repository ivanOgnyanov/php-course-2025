<?php
require_once __DIR__ . '/auth.php';   // без вход - пренасочване към login_forma.php
?>
<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Начало</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<form>
		<p>Здравейте, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
		<br>
		<p><a href="add_img.php">Качване на снимка</a></p>
		<p><a href="list_pics.php">Списък снимки</a></p>
		<p><a href="logout.php">Изход</a></p>
	</form>
</body>
</html>
