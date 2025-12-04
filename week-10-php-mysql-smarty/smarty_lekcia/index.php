<?php

session_start();
if (!isset($_SESSION['valid_user'])){

$host  = $_SERVER['HTTP_HOST'];
$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$extra = 'login_forma.php';
header("Location: http://$host$uri/$extra");
exit;
}



require 'vendor/autoload.php'; //път до библиотеката на Smarty

// Smarty 5.x използва namespace
use Smarty\Smarty;

$smarty = new Smarty(); //създава се обект
//$smarty->debugging = true;
$smarty->assign("count",1);
$smarty->assign("scripts",'');
$smarty->assign("header",$smarty->fetch("header.tpl")); //към променливата от Index.tpl с име header се присвоява съдържанието на файла header.tpl
$smarty->assign("menu",$smarty->fetch("menu.tpl"));//към променливата от Index.tpl с име menu се присвоява съдържанието на файла menu.tpl
$smarty->assign("maincontent",$smarty->fetch("home.tpl"));//към променливата от Index.tpl с име maincontent се присвоява съдържанието на файла home.tpl
$smarty->assign("footer",$smarty->fetch("footer.tpl"));
$smarty->display('index.tpl'); // показва се резултата

?>