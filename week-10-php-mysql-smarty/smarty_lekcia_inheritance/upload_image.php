<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/smarty.php';
require_once __DIR__ . '/photo_upload.php';

$smarty = createSmarty();

if (!empty($_FILES['photo'])) {
    $smarty->assign('message', saveUploadedPhoto($_FILES['photo'], (int) $_SESSION['user_id'], $mysqli));
}
$smarty->assign('maxUploadSize', MAX_UPLOAD_SIZE);

$smarty->display('add_img.tpl');
