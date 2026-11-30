<?php
require_once __DIR__ . '/auth.php';     // без вход - пренасочване към login_forma.php
require_once __DIR__ . '/smarty.php';

$smarty = createSmarty();
$smarty->display('home.tpl');   // кой layout се използва, решава самият шаблон ({extends})
