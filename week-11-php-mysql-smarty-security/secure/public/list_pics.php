<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/auth.php';
require_once APP_ROOT . '/src/smarty.php';

requireLogin($mysqli);

// Само снимките на влезлия потребител - номерът е от сесията, а не от адреса
$photos = $mysqli->execute_query(
    'SELECT file_path FROM photos WHERE user_id = ? ORDER BY id',
    [$_SESSION['user_id']]
)->fetch_all(MYSQLI_ASSOC);

$smarty = createSmarty();
$smarty->assign('photos', $photos);
$smarty->display('list_pics.tpl');
