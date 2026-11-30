<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/smarty.php';

$message = 'Това е съобщение, изтеглено от базата от данни! Ще го покажа в шаблона.';

$smarty = createSmarty();
$smarty->assign('message', $message);
$smarty->display('nova.tpl');
