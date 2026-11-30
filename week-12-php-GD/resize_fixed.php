<?php
$filename = 'Untitled.jpg';  

//задаване на максимални стойности за ширина и височина на новата снимка
$width = 300;
$height = 400;

header('Content-Type: image/jpeg');

// Задаване на нови размери на снимката, които да запазят пропорциите на оригинала
list($width_orig, $height_orig) = getimagesize($filename);

$ratio_orig = $width_orig/$height_orig;

if ($width/$height > $ratio_orig) {
   $width = intval($height*$ratio_orig);
} else {
   $height = intval($width/$ratio_orig);
}

// Resample
$image_p = imagecreatetruecolor($width, $height);
$image = imagecreatefromjpeg($filename);
imagecopyresampled($image_p, $image, 0, 0, 0, 0, $width, $height, $width_orig, $height_orig);

// Output
imagejpeg($image_p, null, 100);

// GD ресурсите са GdImage обекти и се освобождават автоматично. Преди версия 8.Х задължително се използва imagedestroy()
unset($image_p, $image);
?>