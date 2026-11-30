<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/smarty.php';

$message = 'Това е съобщение, изтеглено от базата от данни! Ще го покажа в шаблона.';

$smarty = createSmarty();

$smarty->assign('scripts', '');
$smarty->assign('header', $smarty->fetch('header.tpl'));
$smarty->assign('menu', $smarty->fetch('menu.tpl'));
$smarty->assign('message', $message);
$smarty->assign('content', $smarty->fetch('nova.tpl'));
$smarty->assign('footer', $smarty->fetch('footer.tpl'));

$smarty->display('index.tpl');
