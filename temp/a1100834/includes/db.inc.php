<?php
$link = mysqli_connect('localhost', 'root', '');
if (!$link)
{
$output = 'Unable to connect to the database server at this time.';
include 'http://'. $_SERVER['HTTP_HOST'].'/includes/output.html.php';
exit;
}
mysqli_set_charset($link, 'utf8');
if (!mysqli_set_charset($link, 'utf8'))
{
$output= 'Unable to set database connection encoding.';
include 'http://'. $_SERVER['HTTP_HOST'].'/includes/output.html.php';
exit;
}
mysqli_select_db($link, 'fantastic');
if (!mysqli_select_db($link, 'fantastic'))
{
$output= 'Unable to locate the Fantastic Worlds database.';
include 'http://'. $_SERVER['HTTP_HOST'].'/includes/output.html.php';
exit;
}

?>
