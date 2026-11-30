<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/smarty.php';

// PHP файлът само извлича данните - как ще бъдат показани, решава list_pics.tpl
$photos = $mysqli->execute_query(
    'SELECT file_path FROM photos WHERE user_id = ? ORDER BY id',
    [$_SESSION['user_id']]
)->fetch_all(MYSQLI_ASSOC);

$smarty = createSmarty();
$smarty->assign('photos', $photos);
$smarty->display('list_pics.tpl');
