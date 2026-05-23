<?php
	session_start();
	include ("../includes/config.php");
	//start MySQLi stuff
//require "http://". $_SERVER['HTTP_HOST']."/includes/db.inc.php";
$link = mysqli_connect($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS);
if (!$link)
{
$output = 'Unable to connect to the database server at this time.';
include ('../includes/output.html.php');
exit;
}
mysqli_set_charset($link, 'utf8');
if (!mysqli_set_charset($link, 'utf8'))
{
$output= 'Unable to set database connection encoding.';
include ('../includes/output.html.php');
exit;
}
mysqli_select_db($link, $MYSQL_BASE);
if (!mysqli_select_db($link, $MYSQL_BASE))
{
$output= 'Unable to locate the Fantastic Worlds database.';
include ('../includes/includes/output.html.php');
exit;
}
//End MySQLi stuff
//Code for generating the product page 
if (isset($_GET['year'])){
if ($_GET['year'] = "1950"){

$sql = "SELECT MovieID, MovieThumb, MovieTitle, LEFT(MovieBlurb, 150) FROM movies WHERE MovieYear LIKE '195%'";
$result = mysqli_query($link, $sql);

while ($row = mysqli_fetch_array($result))
{
	$movies_50s[] = array('id' => $row['MovieID'], 'link' => $row['MovieLink'], 'thumb' => $row['MovieThumb'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, 150)']);
}
}
include 'shop.html.php';
exit();
}

if (isset($_GET['ProductId'])){
$sql='SELECT *
FROM `movies` 
INNER JOIN ratings ON movies.RatingID = ratings.RatingID
INNER JOIN regions ON movies.RegionID = regions.RegionID
INNER JOIN aspects ON movies.AspectID = aspects.AspectID
INNER JOIN presentations ON movies.presentationID = presentations.presentationID
INNER JOIN formats ON movies.FormatID = formats.FormatID
INNER JOIN encodings ON movies.EncodingID = encodings.EncodingID
INNER JOIN audio ON movies.AudioID = audio.AudioID
INNER JOIN distributors ON movies.DistributorID = distributors.StudioID
INNER JOIN aka ON movies.AkaID = aka.ID
WHERE MovieID ='. $_GET['ProductId'].'';
$result = mysqli_query($link, $sql); //or die ( 'Unable to execute query.'. mysql_error() );
if(!$result)
{
	$output = "Unable to execute query.";
	include ('http://'.$_SERVER['HTTP_HOST'].'/includes/output.html.php');
	exit();
}
$row = mysqli_fetch_array($result);//Get data from movies table

include 'product.html.php';
exit();
}

//Code for generating the product list
//Fetch Movies from 1950s 
$sql = "SELECT MovieID, MovieTitle, MovieImg, LEFT(MovieBlurb, 150) FROM movies WHERE MovieYear LIKE '195%'";
$result = mysqli_query($link, $sql);

while ($row = mysqli_fetch_array($result))
{
	$movies_50s[] = array('id' => $row['MovieID'], 'img' => $row['MovieImg'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, 150)']);
}


//Fetch Movies from 1960s 
$sql = "SELECT MovieID, MovieTitle, MovieImg, LEFT(MovieBlurb, 150) FROM movies WHERE MovieYear LIKE '196%'";
$result = mysqli_query($link, $sql);

while ($row = mysqli_fetch_array($result))
{
	$movies_60s[] = array('id' => $row['MovieID'], 'img' => $row['MovieImg'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, 150)']);
}

//Fetch Movies from 1970s 
$sql = "SELECT MovieID, MovieTitle, MovieImg, LEFT(MovieBlurb, 150) FROM movies WHERE MovieYear LIKE '197%'";
$result = mysqli_query($link, $sql);

while ($row = mysqli_fetch_array($result))
{
	$movies_70s[] = array('id' => $row['MovieID'], 'img' => $row['MovieImg'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, 150)']);
}

//Fetch Movies from 1980s 
$sql = "SELECT MovieID, MovieTitle, MovieImg, LEFT(MovieBlurb, 150) FROM movies WHERE MovieYear LIKE '198%'";
$result = mysqli_query($link, $sql);
while ($row = mysqli_fetch_array($result))
{
	$movies_80s[] = array('id' => $row['MovieID'], 'img' => $row['MovieImg'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, 150)']);
}


include 'shop.html.php';
?>
