<?php
session_start();
if(!isset($_SESSION['valid_user'])) {	
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra"); //пренасочване към логин форма
		exit;
} 

require 'vendor/autoload.php'; //път до библиотеката на Smarty
$smarty= new Smarty();//създава се обект

if (!empty($_FILES)){
  $valid=1;//ако някоя от проверките е неуспешна, променливата ще се приравни на 0 (нула)
  $userfile = $_FILES['mainpic']['tmp_name'];
  $userfile_name = $_FILES['mainpic']['name'];
  $userfile_size = $_FILES['mainpic']['size'];
  $userfile_type = $_FILES['mainpic']['type'];
  $userfile_error = $_FILES['mainpic']['error'];
  if ($userfile_error > 0 && $userfile_error<=7)
  {
    switch ($userfile_error)
    {
	  case 1: 
      case 2: $smarty->assign('result','Mаксимално допустимия размер  10 мб'); break;
      case 3:  $smarty->assign('result','Файлът е частино качен'); break;
      case 4:  $smarty->assign('result','Файлът не е качен'); break;
	case 6:  $smarty->assign('result','Файлът не е качен. Проблем при достъпа до временната директория'); break;
	  case 7:   $smarty->assign('result','Файлът не е качен. Проблем при запис на диска.'); break;
    }
    $valid=0;
  }

if ($userfile_size>10*1024*1024){
$smarty->assign('result','Mаксимално допустимия размер  10 мб');
$valid=0;
}

if ($userfile_type!='image/jpeg' && $userfile_type!='image/pjpeg' 
&& $userfile_type!='image/x-png' && $userfile_type!='image/png' 
&& $userfile_type!='image/gif'){
	$smarty->assign('result','Разрешено е качване само на снимки');
	$valid=0;
	}
	
if ($valid) {	
	// поставяме файла в директория pics
	$today = date('jnYHis'); //днешна дата с точност до секундата
	$userfile_name = str_replace(" ", "_", $userfile_name); //премахват се интервали от името на файла
	$upfile = "pics/$today$userfile_name"; //новото име на файла ще бъде комбинация от датата с точност до секундата и потребителското име
			

	if (!move_uploaded_file($userfile, $upfile)) //премества временния файл в зададената директория и го преименува
		{
		$smarty->assign('result','Проблем при запис');
		} else 
		 {
		include('db.php'); //включване на кода за връзка с базата данни от db.php
		 $sqlQuery= "INSERT INTO `users_pics` (
		`id_user` ,
		`pic_src` 
		)
		VALUES (
		'{$_SESSION['valid_user_id']}', '$upfile'
		);
		";

		$result = mysqli_query($link, $sqlQuery) or die(mysqli_error($link));
		$smarty->assign('result',"$userfile_name беше качен успешно");
		chmod("$upfile", 0777); //даване на пълни права за достъп до файла

mysqli_close ($link );
		}	


}
}
//$smarty->error_reporting = 0;
$smarty->assign("scripts",'');
$smarty->assign("header",$smarty->fetch("header.tpl"));
$smarty->assign("menu",$smarty->fetch("menu.tpl"));

$smarty->assign("maincontent",$smarty->fetch("add_img.tpl"));
$smarty->assign("footer",$smarty->fetch("footer.tpl"));
$smarty->display('index.tpl');
?>