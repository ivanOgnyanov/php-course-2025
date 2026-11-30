<?php 
//Създаване идентификатор на снимка 
$src = imagecreatefromjpeg('crop.jpg');
$dest = imagecreatetruecolor(120, 80);

// Копиране
imagecopy($dest, $src, 0, 0, 120, 0, 120, 80);

// Показване на екран
header('Content-Type: image/gif');
imagejpeg($dest);
?>
