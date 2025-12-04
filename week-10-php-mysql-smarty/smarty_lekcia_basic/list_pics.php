<?php
session_start();
if(!isset($_SESSION['valid_user'])) {	
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra"); //пренасочване към логин форма
		exit;
}

include('db.php'); //включване на кода за връзка с базата данни от db.php
$sqlQuery= 'SELECT * FROM users_pics
where id_user='.$_SESSION['valid_user_id'];
//die ($sqlQuery);
$result = mysqli_query($link, $sqlQuery) or die(mysqli_error($link));
if($result) {
				while ($row = mysqli_fetch_array($result)) {
					//echo "<img src='{$row["pic_src"]}' /> <br> \n"; вместо да извеждаме чрез Php снимките, се създава масив (ще бъде записан и като Smarty променлива), който да бъде обработен в list_pics.tpl файла				  
					$snimki[] = $row;
				}
			}
mysqli_close ($link );



require 'vendor/autoload.php'; //път до библиотеката на Smarty
$smarty= new Smarty();//създава се обект
$smarty->assign("count",'1');
$smarty->assign("scripts",'');
$smarty->assign("header",$smarty->fetch("header.tpl"));
$smarty->assign("menu",$smarty->fetch("menu.tpl"));
$smarty->assign('snimkinapotrebiteli',$snimki);//създава се Smarty променлива 'snimki', съдържаща масива със снимките. Тази променлива ще се използва в List_pics.tpl и за това трябва да се дефинира преди използването на темплейта 
$smarty->assign("maincontent",$smarty->fetch("list_pics.tpl"));
$smarty->assign("footer",$smarty->fetch("footer.tpl"));
$smarty->display('index.tpl');
?>