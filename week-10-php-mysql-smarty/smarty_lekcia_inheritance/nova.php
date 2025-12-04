<?php

$msg = 'Това е съобщение изтеглено от базата данни! Ще го покажа в темплейта';

require 'vendor/autoload.php'; //път до библиотеката на Smarty
$smarty = new Smarty(); //създава се обект

$smarty->assign("message", $msg);
$smarty->display('nova.tpl'); // използва template inheritance
