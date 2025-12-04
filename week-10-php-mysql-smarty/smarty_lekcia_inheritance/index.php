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
$smarty = new Smarty(); //създава се обект
//$smarty->debugging = true;
$smarty->display('home.tpl'); // показва се резултата с template inheritance

?>