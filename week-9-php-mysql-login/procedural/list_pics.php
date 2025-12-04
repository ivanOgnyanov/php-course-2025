<?php
session_start();
if(!isset($_SESSION['valid_user'])) {
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra"); //пренасочване към логин форма
		exit;
}
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<?php
require_once('db.php'); //включване на кода за връзка с базата данни от db.php

$sqlQuery = 'SELECT * FROM users_pics WHERE id_user = ?';
$stmt = mysqli_prepare($link, $sqlQuery);
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['valid_user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if($result) {
	while ($row = mysqli_fetch_array($result)) {
		echo "<img src='{$row["pic_src"]}' style='width:250px;border-radius:10%;'/> <br> \n";
	}
}

mysqli_stmt_close($stmt);
?>
<br/><a href="logout.php">Изход</a><br/>
</head>
</html>
