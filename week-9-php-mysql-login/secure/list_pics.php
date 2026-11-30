<?php
require_once __DIR__ . '/auth.php';

$pics = $mysqli->execute_query(
    'SELECT pic_src FROM users_pics WHERE id_user = ? ORDER BY id DESC',
    [$_SESSION['user_id']]
);
?>
<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Моите снимки</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<form>
		<?php foreach ($pics as $row): ?>
			<img src="<?= htmlspecialchars($row['pic_src']) ?>" alt="" style="width: 250px; border-radius: 10%;" /><br>
		<?php endforeach; ?>

		<?php if ($pics->num_rows === 0): ?>
			<p>Все още няма качени снимки.</p>
		<?php endif; ?>

		<br><p><a href="add_img.php">Качване на снимка</a> · <a href="index.php">Начало</a> · <a href="logout.php">Изход</a></p>
	</form>
</body>
</html>
