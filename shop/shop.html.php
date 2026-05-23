<!-- 
PHP Template Document for fantastic worlds store page
Update: 5/3/12
 -->
 <?php require "../includes/config.php"; 
 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="author" content="Tom Reilly" />
<meta name="generator" content="Tom Reilly's Brain" />
<meta name="MSSmarttagsPreventParsing" content="true" />
<meta name="Description" content="Fantastic worlds, Classic Sci-Fi, Horror Movies and memorabilia" />
<meta http-equiv="content-language" content="en-au" />


<link rel="stylesheet" type="text/css" href="../resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/login.css" />
<!--Shop Specific stylesheet-->
<link rel="stylesheet" type="text/css" href="../resource/css/shop.css" />

<title>FantasticWorlds.com | Shop</title>

</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="../resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<p class="breadcrumb"><a href="<?php echo $_SERVER['DOCUMENT_ROOT'] ?>">Home</a> Shop </p>
</div>
<div id="menu"><!--Start Navigation -->

	<?php require('../includes/menu.inc.php'); ?>

</div><!--End Navigation-->
<div id="login">

	<?php // require('../includes/login.inc.php'); ?>

</div>
<div id="content"><!--Start Content-->
	<h1>Catalogue</h1>
	<?php echo "<p style=\"font-family:sans-serif;text-align:center;\">Page: $page</p>"; ?>
	<a href="http://<?php print $_SERVER['HTTP_HOST'] . $SUBDIR; ?>/shop">Sort movies by date</a>
	<a href="?byTitle">Sort movies by title</a>
	
	
<h2 class="heading2" id="movies">All Movies</h2>
<?php foreach ($movies as $movie): ?>
	<div class="productbox">
		<h2><?php echo $movie['title']; ?></h2>
		<span>
		<ul>
			<li>Year: <?php echo $movie['year']; ?></li>
			<li>Rating: <?php echo $movie['rating']; ?></li>
		</ul>
		<a href="?ProductId=<?php echo $movie['id']; ?>" ><img src="../resource/jpg/covers/<?php echo $movie['img']; ?>" width="106" Height="150" /></a>
		<p><?php echo $movie['blurb']; ?>... <a href="?ProductId=<?php echo $movie['id']; ?>" >[More]</a></p></span>
	</div>
<?php endforeach;?>
<span style="margin-left:45%">
<?php 
$sql = "SELECT COUNT(MovieTitle) FROM movies"; 
$rs_result = mysqli_query($link,$sql); 
$row = mysqli_fetch_row($rs_result) or die(mysql_error()); 
$total_records = $row[0]; 
$total_pages = ceil($total_records / $recordsPerPage); 
 
for ($i=1; $i<=$total_pages; $i++) { 
            echo "<a style=\"font-family:sans-serif; margin:0px 5px 0 0;\" href='?page=".$i."'>".$i."</a> "; 
}; 
?>
</span>

</div><!--End Content-->
<?php require('../includes/quotes.php'); ?>

<div id="footer">


<?php require('../includes/footer.inc.php'); ?>


</div>
<?php include_once("../includes/analyticstracking.php"); echo "\n"; ?>
</body>
</html>
