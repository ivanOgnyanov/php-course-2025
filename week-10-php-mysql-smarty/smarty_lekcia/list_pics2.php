<?php
/**
 * Показване на списък със снимки с jQuery UI drag & drop функционалност
 * ЗАБЕЛЕЖКА: Този файл демонстрира:
 * - Защита от SQL Injection чрез prepared statements
 * - Интеграция на Smarty с jQuery UI
 */

// Зареждане на Composer autoload и Smarty namespace
require 'vendor/autoload.php';
use Smarty\Smarty;

session_start();

// Проверка дали потребителят е автентикиран
if (!isset($_SESSION['valid_user'])) {
	$host = $_SERVER['HTTP_HOST'];
	$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
	$extra = 'login_forma.php';
	header("Location: http://$host$uri/$extra");
	exit;
}

include('db.php'); //включване на кода за връзка с базата данни от db.php

/**
 * ЗАЩИТА ОТ SQL INJECTION - Използваме prepared statement
 * ЗАБЕЛЕЖКА: Винаги използвайте prepared statements!
 */
$stmt = mysqli_prepare($link, "SELECT id, id_user, pic_src FROM users_pics WHERE id_user = ?");

if ($stmt === false) {
	error_log('Prepare failed: ' . mysqli_error($link));
	die('Грешка при зареждане на снимките. Моля, опитайте по-късно.');
}

// "i" означава "integer" - типът на параметъра
mysqli_stmt_bind_param($stmt, "i", $_SESSION['valid_user_id']);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$snimki = [];

if ($result) {
	while ($row = mysqli_fetch_assoc($result)) {
		// Създаваме масив за Smarty template
		$snimki[] = $row;
	}
}

mysqli_stmt_close($stmt);
mysqli_close($link);

// Създаване на Smarty обект
$smarty = new Smarty();

$smarty->assign("scripts", $smarty->fetch("jquery.tpl"));
$smarty->assign("header", $smarty->fetch("header.tpl"));
$smarty->assign("menu", $smarty->fetch("menu.tpl"));
$smarty->assign('snimki', $snimki); //създава се Smarty променлива 'snimki', съдържаща масивът със снимките
$smarty->assign("maincontent", $smarty->fetch("list_pics2.tpl"));
$smarty->assign("footer", $smarty->fetch("footer.tpl"));
$smarty->display('index.tpl');
?>
