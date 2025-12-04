<?php
/**
 * Качване на изображения
 * ЗАБЕЛЕЖКА: Този файл демонстрира:
 * - Сигурно качване на файлове
 * - Валидация на изображения (getimagesize вместо само MIME type)
 * - Защита от SQL Injection
 * - CSRF защита
 * - Безопасни имена на файлове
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

// Създаване на Smarty обект
$smarty = new Smarty();

if (!empty($_FILES)) {
	// CSRF валидация
	if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
		$smarty->assign('result', 'Невалидна заявка. Моля, опитайте отново.');
		error_log('CSRF token validation failed for file upload');
	} else {
		$valid = 1; //ако някоя от проверките е неуспешна, променливата ще се приравни на 0
		$userfile = $_FILES['mainpic']['tmp_name'];
		$userfile_name = $_FILES['mainpic']['name'];
		$userfile_size = $_FILES['mainpic']['size'];
		$userfile_type = $_FILES['mainpic']['type'];
		$userfile_error = $_FILES['mainpic']['error'];

		// Проверка за грешки при качване
		if ($userfile_error > 0 && $userfile_error <= 7) {
			switch ($userfile_error) {
				case 1:
				case 2:
					$smarty->assign('result', 'Максимално допустимия размер 10 мб');
					break;
				case 3:
					$smarty->assign('result', 'Файлът е частично качен');
					break;
				case 4:
					$smarty->assign('result', 'Файлът не е качен');
					break;
				case 6:
					$smarty->assign('result', 'Файлът не е качен. Проблем при достъпа до временната директория');
					break;
				case 7:
					$smarty->assign('result', 'Файлът не е качен. Проблем при запис на диска.');
					break;
			}
			$valid = 0;
		}

		// Проверка на размера
		if ($userfile_size > 10 * 1024 * 1024) {
			$smarty->assign('result', 'Максимално допустимия размер 10 мб');
			$valid = 0;
		}

		/**
		 * СИГУРНА ВАЛИДАЦИЯ НА ИЗОБРАЖЕНИЯ
		 * ЗАБЕЛЕЖКА: MIME type може да се подправи!
		 * Използваме getimagesize() за проверка на реалното съдържание!
		 */
		if ($valid && !validate_image($userfile)) {
			$smarty->assign('result', 'Разрешено е качване само на валидни снимки (JPG, PNG, GIF)');
			$valid = 0;
		}

		/**
		 * БЕЗОПАСНО ИМЕ НА ФАЙЛ
		 * ЗАБЕЛЕЖКА: Никога не използвайте директно потребителското име!
		 * Генерираме случайно име за защита от path traversal и file overwrite атаки
		 */
		if ($valid) {
			$safe_filename = generate_safe_filename($userfile_name);

			if ($safe_filename === false) {
				$smarty->assign('result', 'Невалиден формат на файла');
				$valid = 0;
			} else {
				// Създаване на директория pics ако не съществува
				if (!is_dir('pics')) {
					mkdir('pics', 0755, true);
				}

				$upfile = "pics/$safe_filename";

				// Премества временния файл в зададената директория
				if (!move_uploaded_file($userfile, $upfile)) {
					$smarty->assign('result', 'Проблем при запис');
					error_log('Failed to move uploaded file: ' . $userfile);
				} else {
					include('db.php'); //включване на кода за връзка с базата данни

					/**
					 * ЗАЩИТА ОТ SQL INJECTION - Използваме prepared statement
					 * ЗАБЕЛЕЖКА: Винаги използвайте prepared statements!
					 */
					$stmt = mysqli_prepare($link, "INSERT INTO users_pics (id_user, pic_src) VALUES (?, ?)");

					if ($stmt === false) {
						error_log('Prepare failed: ' . mysqli_error($link));
						$smarty->assign('result', 'Грешка при запис в базата данни');
					} else {
						// "is" означава integer и string
						mysqli_stmt_bind_param($stmt, "is", $_SESSION['valid_user_id'], $upfile);

						if (mysqli_stmt_execute($stmt)) {
							$smarty->assign('result', "$userfile_name беше качен успешно като $safe_filename");
							/**
							 * ЗАБЕЛЕЖКА: chmod 0777 е ОПАСНО!
							 * 0644 е по-безопасно (owner може да чете/пише, останалите само четат)
							 */
							chmod("$upfile", 0644);
						} else {
							$smarty->assign('result', 'Грешка при запис в базата данни');
							error_log('Failed to insert file record: ' . mysqli_stmt_error($stmt));
						}

						mysqli_stmt_close($stmt);
					}

					mysqli_close($link);
				}
			}
		}
	}
}

// Генериране на CSRF token за формата
include_once('db.php');
$csrf_token = generate_csrf_token();

$smarty->assign("scripts", '');
$smarty->assign("header", $smarty->fetch("header.tpl"));
$smarty->assign("menu", $smarty->fetch("menu.tpl"));
$smarty->assign("csrf_token", $csrf_token);
$smarty->assign("maincontent", $smarty->fetch("add_img.tpl"));
$smarty->assign("footer", $smarty->fetch("footer.tpl"));
$smarty->display('index.tpl');
?>
