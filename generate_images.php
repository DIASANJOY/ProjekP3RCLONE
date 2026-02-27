<?php

function createImage($filename, $text, $width = 1280, $height = 720) {
    $image = imagecreatetruecolor($width, $height);
    
    $darkBlue = imagecolorallocate($image, 0, 11, 26);
    $lightBlue = imagecolorallocate($image, 0, 163, 255);
    $white = imagecolorallocate($image, 255, 255, 255);
    
    imagefilledrectangle($image, 0, 0, $width, $height, $darkBlue);
    
    $gradientHeight = $height / 3;
    for ($i = 0; $i < $gradientHeight; $i++) {
        $alpha = $i / $gradientHeight;
        $blueValue = intval(11 * (1 - $alpha));
        $color = imagecolorallocate($image, 0, $blueValue, intval(26 + 100 * $alpha));
        imageline($image, 0, $i, $width, $i, $color);
    }
    
    $fontSize = 5;
    $textBBox = imagettfbbox($fontSize, 0, __DIR__ . '/fonts/arial.ttf', $text);
    $textWidth = $textBBox[2] - $textBBox[0];
    $textHeight = $textBBox[1] - $textBBox[7];
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2;
    
    imagestring($image, $fontSize, $x, $y, $text, $lightBlue);
    
    imagejpeg($image, $filename, 85);
    imagedestroy($image);
    
    return file_exists($filename);
}

$images = [
    'assets/images/screenshots/story.jpg' => 'TARTARUS TOWER',
    'assets/images/screenshots/combat.jpg' => 'COMBAT SYSTEM',
    'assets/images/screenshots/social.jpg' => 'SOCIAL LINKS'
];

$created = 0;
foreach ($images as $path => $text) {
    if (createImage($path, $text)) {
        $created++;
        echo "✓ Created: " . $path . "\n";
    }
}

echo "\nTotal images created: " . $created . "/" . count($images);
?>
