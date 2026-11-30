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

	// Използване на prepared statement за защита от SQL injection
	$sqlQuery = 'SELECT id, MD5(upass) AS pass_hash, MD5(uname) AS uname_hash 
	FROM users 
	WHERE uname = ? AND upass = ?';

	try {
		$stmt = mysqli_prepare($link, $sqlQuery);
		mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);	

		if (mysqli_num_rows($result) == 1) {
			$row = mysqli_fetch_array($result);
			set_session($username, $row['id']);

			if (isset($_POST['remember_me'])) {
				// Запазване на MD5 хешовете в cookie-тата (httpOnly за сигурност)
				setcookie('username', $row['uname_hash'], time() + 60*60*24*7, '', '', false, true);
				setcookie('password', $row['pass_hash'], time() + 60*60*24*7, '', '', false, true);
			}
		}

		mysqli_stmt_close($stmt);
	} catch (mysqli_sql_exception $e) {
		if (ini_get('display_errors') == 1) {
			die('Query Error: ' . $e->getMessage());
		} else {
			die('An error occurred. Please try again later.');
		}
	}
}

if (isset($_COOKIE['username']) && isset($_COOKIE['password']) && empty($_SESSION['valid_user'])) {
	$c_username = $_COOKIE['username'];
	$c_password = $_COOKIE['password'];

	// Използване на prepared statement за проверка на cookie данни
	$sqlQuery = 'SELECT id, uname FROM users WHERE MD5(uname) = ? AND MD5(upass) = ?';

	try {
		$stmt = mysqli_prepare($link, $sqlQuery);
		mysqli_stmt_bind_param($stmt, 'ss', $c_username, $c_password);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);

		if (mysqli_num_rows($result) == 1) {
			$row = mysqli_fetch_array($result);
			set_session($row['uname'], $row['id']);
		}

		mysqli_stmt_close($stmt);
	} catch (mysqli_sql_exception $e) {
		if (ini_get('display_errors') == 1) {
			die('Query Error: ' . $e->getMessage());
		} else {
			die('An error occurred. Please try again later.');
		}
	}
}

if (!empty($_SESSION['valid_user'])){ //проверява дали е създадена сесийната променлива т.е. дали проверката е премината успешно

$host  = $_SERVER['HTTP_HOST'];//името на хоста от глобалния асоциативен масив $_SERVER
$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');//името на директорията от глобалния асоциативен масив $_SERVER
$extra = 'add_img.php';//файл към който да се извърши пренасочването
header("Location: http://$host$uri/$extra"); //пренасочване към скрипта за качване на файлове
exit;
}else
  {
    if (isset($username)) //ако е зададено име, но комбинацията име и парола е грешно
    {      
		$host  = $_SERVER['HTTP_HOST']; //името на хоста от глобалния асоциативен масив $_SERVER
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\'); //името на текущата директория
		$extra = 'login_forma.php?err=1'; //файл към който да се извърши пренасочването, като get параметър е подаден err със стойност 1		
		header("Location: http://$host$uri/$extra"); //пренасочване към login форма и код за грешка
		exit;	  
      
    }
    else
    {
      //при опит за директен достъп до тази страница се извършва пренасочване към формата за логин
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra"); //пренасочване към логин форма
		exit;	  
    }
  }


?>