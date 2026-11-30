<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/smarty.php';

// PHP файлът само извлича данните - как ще бъдат показани, решава list_pics.tpl
$photos = $mysqli->execute_query(
    'SELECT file_path FROM photos WHERE user_id = ? ORDER BY id',
    [$_SESSION['user_id']]
)->fetch_all(MYSQLI_ASSOC);

$smarty = createSmarty();

$smarty->assign('scripts', '');
$smarty->assign('header', $smarty->fetch('header.tpl'));
$smarty->assign('menu', $smarty->fetch('menu.tpl'));
$smarty->assign('photos', $photos);                              // 1. първо данните
$smarty->assign('content', $smarty->fetch('list_pics.tpl'));      // 2. после шаблонът, който ги използва
$smarty->assign('footer', $smarty->fetch('footer.tpl'));

$smarty->display('index.tpl');
