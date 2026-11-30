<?php
function explodePicture($filename, $horizontalParts, $verticalParts)
{
    $sourceImage = imagecreatefromjpeg($filename);
    list($width, $height) = getimagesize($filename);

    $partWidth = intval($width / $horizontalParts);
    $partHeight = intval($height / $verticalParts);

    // Генериране на X координати
    $xCoordinates = [0];
    for ($i = 1; $i <= $horizontalParts - 1; $i++) {
        $xCoordinates[$i] = $xCoordinates[$i - 1] + $partWidth;
    }

    // Генериране на Y координати
    $yCoordinates = [0];
    for ($i = 1; $i <= $verticalParts - 1; $i++) {
        $yCoordinates[$i] = $yCoordinates[$i - 1] + $partHeight;
    }

    $generatedFiles = [];

    foreach ($xCoordinates as $xPosition) {
        foreach ($yCoordinates as $yPosition) {
            $partImage = imagecreatetruecolor($partWidth, $partHeight);
            imagecopy($partImage, $sourceImage, 0, 0, $xPosition, $yPosition, $partWidth, $partHeight);

            $newFilename = str_replace(".jpg", "", $filename) . round($xPosition) . '-' . round($yPosition) . '.jpg';
            $generatedFiles[] = $newFilename;

            imagejpeg($partImage, $newFilename);

            // GD ресурсите са GdImage обекти и се освобождават автоматично. Преди версия 8.Х задължително се използва imagedestroy()
            unset($partImage);
        }
    }

    unset($sourceImage);
    return $generatedFiles;
}

$files = explodePicture('crop.jpg', 3, 3);

foreach ($files as $imageSrc) {
    echo "<div><img src=\"$imageSrc\"> </div>";
}
?>
