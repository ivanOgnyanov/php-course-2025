<?php

require 'vendor/autoload.php'; //път до библиотеката на Smarty
use Smarty\Smarty;

$msg='Това е съобщение изтеглено от базата данни! Ще го покажа в темплейта';

$smarty= new Smarty();//създава се обект

$smarty->assign("scripts",$smarty->fetch("jquery.tpl"));
$smarty->assign("header",$smarty->fetch("header.tpl"));
$smarty->assign("menu",$smarty->fetch("menu.tpl"));
$smarty->assign("message",$msg);
$smarty->assign("maincontent",$smarty->fetch("nova.tpl"));
$smarty->assign("footer",$smarty->fetch("footer.tpl"));
$smarty->display('index.tpl');
