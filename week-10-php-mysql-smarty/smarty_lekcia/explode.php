<?php
/**
 * Скрипт за разделяне на изображение на части
 * ЗАБЕЛЕЖКА: Този файл демонстрира:
 * - Защита от Path Traversal атаки
 * - Валидация на потребителски input
 * - Сигурна работа с файлове
 */

session_start();

// Проверка дали потребителят е автентикиран
if (!isset($_SESSION['valid_user'])) {
	http_response_code(403);
	die('Unauthorized');
}

/**
 * Разделяне на изображение на части
 * ЗАБЕЛЕЖКА: Функцията работи само с валидирани пътища!
 */
function explode_pic($filename, $broi_horiz_kutii, $broi_vertikalni_kutii) {
	$src = imagecreatefromjpeg($filename);
	list($width, $height) = getimagesize($filename);
	$increment_x = $width / $broi_horiz_kutii;
	$increment_y = $height / $broi_vertikalni_kutii;
	$x[] = 0;
	$y[] = 0;

	for ($i = 1; $i <= $broi_horiz_kutii - 1; $i++) {
		$x[$i] = $x[$i - 1] + $increment_x;
	}

	for ($i = 1; $i <= $broi_vertikalni_kutii - 1; $i++) {
		$y[$i] = $y[$i - 1] + $increment_y;
	}

	$files = array();
	foreach ($x as $xkey => $x_value) {
		foreach ($y as $ykey => $y_value) {
			$dest = imagecreatetruecolor($increment_x, $increment_y);
			imagecopy($dest, $src, 0, 0, $x_value, $y_value, $increment_x, $increment_y);
			$new_filename = str_replace(".jpg", "", $filename) . round($x_value) . '-' . round($y_value) . '.jpg';
			$files[] = $new_filename;
			imagejpeg($dest, $new_filename);
			imagedestroy($dest);
		}
	}

	imagedestroy($src);
	return $files;
}

/**
 * ЗАЩИТА ОТ PATH TRAVERSAL АТАКА
 * ЗАБЕЛЕЖКА: Никога не използвайте директно $_GET параметри за файлови пътища!
 */
if (!isset($_GET["src"])) {
	http_response_code(400);
	die('Missing parameter');
}

$exploding_pic = $_GET["src"];

// 1. Премахване на null bytes (защита от null byte injection)
$exploding_pic = str_replace(chr(0), '', $exploding_pic);

// 2. Валидация: Файлът трябва да е в директория 'pics/'
$allowed_dir = 'pics/';
$real_path = realpath($exploding_pic);

// Проверка дали файлът съществува
if ($real_path === false || !file_exists($real_path)) {
	http_response_code(404);
	die('File not found');
}

// 3. Проверка дали пътят съдържа опасни символи
if (strpos($exploding_pic, '..') !== false || strpos($exploding_pic, '\\') !== false) {
	error_log('Path traversal attempt detected: ' . $exploding_pic);
	http_response_code(403);
	die('Invalid file path');
}

// 4. Проверка дали файлът е в разрешената директория
if (strpos($real_path, realpath($allowed_dir)) !== 0) {
	error_log('Attempt to access file outside allowed directory: ' . $exploding_pic);
	http_response_code(403);
	die('Access denied');
}

// 5. Проверка дали това е валидно изображение
$image_info = @getimagesize($real_path);
if ($image_info === false || $image_info['mime'] !== 'image/jpeg') {
	http_response_code(400);
	die('Invalid image file');
}

// Ако всички проверки минат успешно, обработваме изображението
try {
	$files = explode_pic($real_path, 3, 2);
	foreach ($files as $key => $src) {
		// XSS защита - htmlspecialchars при изход
		echo "<img src=\"" . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . "\" class=\"draggable\">";
	}
} catch (Exception $e) {
	error_log('Error processing image: ' . $e->getMessage());
	http_response_code(500);
	die('Error processing image');
}
?>
