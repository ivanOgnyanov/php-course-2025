<?php
require_once __DIR__ . '/auth.php';     // без вход - пренасочване към login_forma.php
require_once __DIR__ . '/smarty.php';

$smarty = createSmarty();

// Подход 1: всяка част на страницата се изпълнява с fetch() и се подава като променлива на index.tpl
$smarty->assign('scripts', '');
$smarty->assign('header', $smarty->fetch('header.tpl'));
$smarty->assign('menu', $smarty->fetch('menu.tpl'));
$smarty->assign('content', $smarty->fetch('home.tpl'));   // съдържанието на тази страница
$smarty->assign('footer', $smarty->fetch('footer.tpl'));

$smarty->display('index.tpl');
