<?php
session_start();

// Caractères sans ambiguïté (pas de 0/O, 1/l/I)
$chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789";
$code = "";
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $code;

// 1. On dessine le code sur une petite image
$w = 60; $h = 20; $scale = 3;
$small = imagecreatetruecolor($w, $h);
imagefill($small, 0, 0, imagecolorallocate($small, 240, 240, 240));
for ($i = 0; $i < 5; $i++) {
    $couleur = imagecolorallocate($small, rand(0, 100), rand(0, 100), rand(0, 100));
    imagechar($small, 5, 7 + $i * 9, rand(1, 4), $code[$i], $couleur);
}

// 2. On l'agrandit
$img = imagecreatetruecolor($w * $scale, $h * $scale);
imagecopyresized($img, $small, 0, 0, 0, 0, $w * $scale, $h * $scale, $w, $h);

// 3. Lignes de bruit pour gêner les robots
for ($i = 0; $i < 5; $i++) {
    $c = imagecolorallocate($img, rand(100, 200), rand(100, 200), rand(100, 200));
    imageline($img, rand(0, $w * $scale), rand(0, $h * $scale),
                    rand(0, $w * $scale), rand(0, $h * $scale), $c);
}

header("Content-Type: image/png");
header("Cache-Control: no-store");
imagepng($img);
imagedestroy($small);
imagedestroy($img);