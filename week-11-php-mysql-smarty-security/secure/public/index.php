<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/auth.php';
require_once APP_ROOT . '/src/smarty.php';

requireLogin($mysqli);   // без вход - пренасочване към login_forma.php

$smarty = createSmarty();
$smarty->display('home.tpl');
