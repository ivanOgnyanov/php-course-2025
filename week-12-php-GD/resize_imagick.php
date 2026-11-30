<?php
$filename = 'Untitled.jpg';

// Задаване на максимални стойности за ширина и височина на новата снимка
$maxWidth = 300;
$maxHeight = 400;

header('Content-Type: image/jpeg');

// Създаване на Imagick обект
$image = new Imagick($filename);

// Вземане на оригиналните размери
$widthOrig = $image->getImageWidth();
$heightOrig = $image->getImageHeight();

// Изчисляване на новите размери, запазвайки пропорциите
$ratioOrig = $widthOrig / $heightOrig;

if ($maxWidth / $maxHeight > $ratioOrig) {
    $newWidth = intval($maxHeight * $ratioOrig);
    $newHeight = $maxHeight;
} else {
    $newWidth = $maxWidth;
    $newHeight = intval($maxWidth / $ratioOrig);
}

// Преоразмеряване с високо качество (FILTER_LANCZOS е най-добрият филтър за качество)
$image->resizeImage($newWidth, $newHeight, Imagick::FILTER_LANCZOS, 1);

// Задаване на качество на JPEG (0-100)
$image->setImageCompressionQuality(100);

// Изход към браузъра
echo $image->getImageBlob();

// Освобождаване на ресурсите
$image->clear();
?>
