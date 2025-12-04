<?php
function explode_pic($filename,$broi_horiz_kutii,$broi_vertikalni_kutii){
	$src = imagecreatefromjpeg($filename);
	list($width, $height) = getimagesize($filename);
	$increment_x=$width / $broi_horiz_kutii;
	$increment_y=$height/$broi_vertikalni_kutii;
	$x[]=0;
	$y[]=0;
	for ($i = 1; $i <= $broi_horiz_kutii-1; $i++) {
		$x[$i]=$x[$i-1]+$increment_x;
	}
	for ($i = 1; $i <= $broi_vertikalni_kutii-1; $i++) {
		$y[$i]=$y[$i-1]+$increment_y;
	}
	$files=array();
	foreach ($x as $xkey=>$x_value) {
		foreach ($y as $ykey=>$y_value) {
			$dest = imagecreatetruecolor($increment_x, $increment_y);
			imagecopy($dest, $src, 0, 0, $x_value, $y_value, $increment_x, $increment_y);
			$new_filename=str_replace(".jpg", "", $filename).round($x_value).'-'.round($y_value).'.jpg';
			$files[]=$new_filename;
			imagejpeg($dest,$new_filename);
			imagedestroy($dest);			
		}
	}
	imagedestroy($src);
	return $files;
}
$exploding_pic=$_GET["src"]; //взема пътя до снимката изпратен, чрез AJAX
$files=explode_pic($exploding_pic,3,2);
foreach ($files as $key=>$src) {
 echo "<img src=\"$src\" class=\"draggable\">";
}
?>