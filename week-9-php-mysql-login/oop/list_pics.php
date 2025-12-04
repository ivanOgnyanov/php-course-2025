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
$stmt = $link->prepare($sqlQuery);
$stmt->bind_param('i', $_SESSION['valid_user_id']);
$stmt->execute();
$result = $stmt->get_result();

if($result) {
	while ($row = $result->fetch_array()) {
		echo "<img src='{$row["pic_src"]}' style='width:250px;border-radius:10%;'/> <br> \n";
	}
}

$stmt->close();
?>
<br/><a href="logout.php">Изход</a><br/>
</head>
</html>
