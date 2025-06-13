<?php
function generateCaptcha() {
    $num1 = rand(1, 20);
    $num2 = rand(1, 20);
    $operation = rand(0, 1) ? '+' : '-';
    
    if ($operation === '-' && $num1 < $num2) {
        $temp = $num1;
        $num1 = $num2;
        $num2 = $temp;
    }
    
    $answer = $operation === '+' ? $num1 + $num2 : $num1 - $num2;
    
    $_SESSION['captcha_answer'] = $answer;
    
    // Create a simple text-based captcha
    header('Content-Type: image/png');
    $image = imagecreate(120, 40);
    $bg_color = imagecolorallocate($image, 255, 255, 255);
    $text_color = imagecolorallocate($image, 0, 0, 0);
    
    $captcha_text = "$num1 $operation $num2 = ?";
    imagestring($image, 5, 10, 10, $captcha_text, $text_color);
    
    imagepng($image);
    imagedestroy($image);
    exit;
}
?>
