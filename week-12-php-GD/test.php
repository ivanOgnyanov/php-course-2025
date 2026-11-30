<?php
// GD
if (extension_loaded('gd')) {
    echo "GD налично";
    print_r(gd_info());
}

// Imagick
if (extension_loaded('imagick')) {
    echo "Imagick налично";
    $imagick = new Imagick();
    print_r($imagick->queryFormats());
}
?>