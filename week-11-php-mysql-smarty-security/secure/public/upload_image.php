<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/auth.php';
require_once APP_ROOT . '/src/smarty.php';
require_once APP_ROOT . '/src/photo_upload.php';

requireLogin($mysqli);

$smarty = createSmarty();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $smarty->assign('message', saveUploadedPhoto($_FILES['photo'] ?? [], $_SESSION['user_id'], $mysqli));
}
$smarty->assign('maxUploadSize', MAX_UPLOAD_SIZE);

$smarty->display('add_img.tpl');
