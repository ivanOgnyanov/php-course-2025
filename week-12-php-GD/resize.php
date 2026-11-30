<?php
$filename = 'pic.jpg';
$percent = 1.5; 

// Ако резултатът от обработката се изпраща към браузъра, а не се записва, 
//трябва да се подаде заглавна част на заявката показваща съдържанието
header('Content-Type: image/jpeg');

// Запис на новите размери
list($width, $height) = getimagesize($filename);
$new_width = intval($width * $percent);
$new_height = intval($height * $percent);

$image_p = imagecreatetruecolor($new_width, $new_height);
$image = imagecreatefromjpeg($filename);
imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

// Изход - във файл или към браузъра (ако втория параметър е NULL)
imagejpeg($image_p, NULL, 100);

// GD ресурсите са GdImage обекти и се освобождават автоматично. Преди версия 8.Х задължително се изпозлва Imagedestroy()
unset($image_p, $image);
?>