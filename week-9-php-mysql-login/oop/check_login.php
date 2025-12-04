<?php
require_once('db.php');
function set_session($username,$id_user){
		session_start();
		$_SESSION['valid_user'] = $username;
		$_SESSION['valid_user_id'] =$id_user;
}

if (isset($_POST['user']) && isset($_POST['pass'])) {
	$username = $_POST['user'];
	$password = $_POST['pass'];

	// Използване на OOP MySQLi prepared statement за защита от SQL injection
	$sqlQuery = 'SELECT id, MD5(upass) AS pass_hash, MD5(uname) AS uname_hash FROM users WHERE uname = ? AND upass = ?';

	$stmt = $link->prepare($sqlQuery);
	$stmt->bind_param('ss', $username, $password);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows == 1) {
		$row = $result->fetch_array();
		set_session($username, $row['id']);

		if (isset($_POST['remember_me'])) {
			setcookie('username', $row['uname_hash'], time() + 60*60*24*7, '', '', false, true);
			setcookie('password', $row['pass_hash'], time() + 60*60*24*7, '', '', false, true);
		}
	}

	$stmt->close();
}

if (isset($_COOKIE['username']) && isset($_COOKIE['password']) && empty($_SESSION['valid_user'])) {
	$c_username = $_COOKIE['username'];
	$c_password = $_COOKIE['password'];

	// Използване на OOP MySQLi prepared statement за проверка на cookie данни
	$sqlQuery = 'SELECT id, uname FROM users WHERE MD5(uname) = ? AND MD5(upass) = ?';

	$stmt = $link->prepare($sqlQuery);
	$stmt->bind_param('ss', $c_username, $c_password);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows == 1) {
		$row = $result->fetch_array();
		set_session($row['uname'], $row['id']);
	}

	$stmt->close();
}

if (!empty($_SESSION['valid_user'])){

$host  = $_SERVER['HTTP_HOST'];
$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$extra = 'add_img.php';
header("Location: http://$host$uri/$extra");
exit;
}else
  {
    if (isset($username))
    {
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php?err=1';
		header("Location: http://$host$uri/$extra");
		exit;

    }
    else
    {
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra");
		exit;
    }
  }


?>
