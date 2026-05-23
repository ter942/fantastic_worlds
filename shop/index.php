<?php
	session_start();
	include ("../includes/config.php");
	//start MySQLi stuff
function mysqlSetup()
{
require "../includes/config.php";
$link = mysqli_connect($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS);
if (!$link)
{
echo  'Unable to connect to the database server at this time.';
//include ('../includes/output.html.php');
exit;
}
mysqli_set_charset($link, 'utf8');
if (!mysqli_set_charset($link, 'utf8'))
{
echo'Unable to set database connection encoding.';
//include ('../includes/output.html.php');
exit;
}
mysqli_select_db($link, $MYSQL_BASE);
if (!mysqli_select_db($link, $MYSQL_BASE))
{
echo 'Unable to locate the Fantastic Worlds database.';
//include ('../includes/includes/output.html.php');
exit;
}
return $link;
}
//End MySQLi stuff


//Code for generating the product page 

//Code for generating the product page
$link=mysqlSetup();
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
function loadMovies()
{

//Specify how many characters to rtn
$blurbLength=400;

$link=mysqlSetup();
$recordsPerPage=5;


if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; }; 
$start_from = ($page-1) * $recordsPerPage; 
$sql = "SELECT MovieID, MovieTitle, MovieImg, LEFT(MovieBlurb, ".$blurbLength."), MovieYear, ratings.RatingCode FROM movies 
INNER JOIN ratings ON movies.RatingID = ratings.RatingID 
ORDER BY MovieYear ASC LIMIT $start_from, $recordsPerPage"; 
$rs_result = mysqli_query ($link,$sql)  or die(mysql_error());

while ($row = mysqli_fetch_array($rs_result))
{
	$movies[] = array('id' => $row['MovieID'], 'img' => $row['MovieImg'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, '.$blurbLength.')'], 'year' => $row['MovieYear'], 'rating' => $row['RatingCode']);
}
include 'shop.html.php';

}
function loadMoviesByName()
{

//Specify how many characters to rtn
$blurbLength=400;

$link=mysqlSetup();
$recordsPerPage=5;


if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; }; 
$start_from = ($page-1) * $recordsPerPage; 

$sql = "SELECT MovieID, MovieTitle, MovieImg, LEFT(MovieBlurb, ".$blurbLength."), MovieYear, ratings.RatingCode FROM movies 
INNER JOIN ratings ON movies.RatingID = ratings.RatingID
ORDER BY MovieTitle ASCLIMIT $start_from, $recordsPerPage";
$result = mysqli_query($link, $sql);

while ($row = mysqli_fetch_array($result))
{
	$movies[] = array('id' => $row['MovieID'], 'img' => $row['MovieImg'], 'title' => $row['MovieTitle'], 'blurb' => $row['LEFT(MovieBlurb, '.$blurbLength.')'], 'year' => $row['MovieYear'], 'rating' => $row['RatingCode']);
}
include 'shop.html.php';

}

function sendToLoadByName()
{
header('Location: http:/fantastic-worlds.co.cc/shop/?byTitle');
}

if (isset($_GET['byTitle']))
{
	loadMoviesByName();
}
else
{
loadMovies();
}

?>
