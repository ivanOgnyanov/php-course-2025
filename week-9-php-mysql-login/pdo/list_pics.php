<?php
session_start();
if(!isset($_SESSION['valid_user'])) {
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra");
		exit;
}
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<?php
require_once('db.php');

$sqlQuery = 'SELECT * FROM users_pics WHERE id_user = ?';
$stmt = $pdo->prepare($sqlQuery);
$stmt->execute([$_SESSION['valid_user_id']]);

while ($row = $stmt->fetch()) {
	echo "<img src='{$row["pic_src"]}' style='width:250px;border-radius:10%;'/> <br> \n";
}
?>
<br/><a href="logout.php">Изход</a><br/>
</head>
</html>
