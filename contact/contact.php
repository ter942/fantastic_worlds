<?php
//name subject email details
$to = 't.tom.reilly@gmail.com';
$subject = $_POST['subject'];
$message = $_POST['details'];
$headers = "From: ". $_POST['email'] . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
//echo $name . " " . $subject  . " " . $details . " " . $headers;
mail($to, $subject, $message, $headers);
header("Location: http://" . $_SERVER['HTTP_HOST'] . "/contact?sent");
?>
