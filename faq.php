<?php
	session_start();
	//require('scripts/config.php');
	require('includes/config.php');
	$con=mysql_connect($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS);
	mysql_select_db($MYSQL_BASE, $con);
	

	$region=mysql_query("SELECT * FROM regions");
	$rating=mysql_query("SELECT * FROM ratings ORDER BY RatingID");
	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="author" content="Tom Reilly" />
<meta name="MSSmarttagsPreventParsing" content="true" />
<meta name="Description" content="Fantastic worlds, Classic Sci-Fi, Horror Movies and memorabilia" />
<meta http-equiv="content-language" content="en-au" />
<link rel="stylesheet" type="text/css" href="resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="resource/css/menu.css" />
<!--link rel="stylesheet" type="text/css" href="resource/css/table.css" />-->
<link rel="stylesheet" type="text/css" href="resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="resource/css/login.css" />

<title>FantasticWorlds.com | Home</title>
<?php require("sniffer.php"); ?>
</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<!--<p class="breadcrumb"><a href="http://www.dynamicdrive.com/">Dynamic Drive</a> <a href="http://www.dynamicdrive.com/style/">CSS</a> <a href="http://www.dynamicdrive.com/style/csslibrary/category/C1/">Horizontal Menus</a> Here</p>-->
<p class="breadcrumb">Home Year & unix time: <?php echo date("Y U"); ?></p>
</div>
<div id="menu"><!--Start Navigation -->

<?php require("includes/menu.inc.php"); ?>
	

</div><!--End Navigation-->
<div id="login">
	<?php include("includes/login.inc.php"); ?>

</div>

<div id="content"><!--Start Content-->
	<h1>Welcome To FantasticWorlds.com</h1>


   <h2>What are Regions</h2>
   <p>A security system introduced to DVD at the request of Hollywood's major studios to ensure that DVDs released and sold in one region will not play on DVD machines in other regions. Movie distributors therefore maintain control over release dates of their films, as well as enabling discs to be produced that conform to different censorship laws, language and subtitle requirements. When a DVD disc is manufactured, a region code is applied at the authoring stage such that the final disc will play only on those players distributed in the designated world region.</p>

	<p>There are 8 region codes in use throughout the world:</p>
		<?php echo "<ul>";
		
		while($rowregion = mysql_fetch_array($region)){
			 echo "\t<li>" . "<strong>Region " . $rowregion['RegionCode'] . ":</strong> " . $rowregion['RegionNotes'] . "</li>\n";
			};
		echo "</ul>";?>
	
	<h2>OFLC Ratings</h2>
	
	<?php
		echo "<table>\n";
		echo "<tr>\n
			<th>Rating Code</th>\n
			<th>Rating Image</th>\n
			<th>Rating Description</th>\n
			</tr>\n";
		while($rowrating = mysql_fetch_array($rating)){
		echo "<tr>\n";
		echo "<td>" . $rowrating['RatingCode'] . "</td>\n" . "<td><img alt=\"".$rowrating['RatingCode'] ."\" src=\"resource/jpg/ratings/".$rowrating['RatingImg']."\" width=\"150px\" height=\"50px\" />"  . "</td>\n" . "<td>" . $rowrating['RatingNote'] . "</td>\n";
		echo "</tr>\n";
		}
		echo "</table>\n";
	?>
   
</div><!--End Content-->
<div id="footer">
	<?php include("includes/footer.inc.php"); ?>
</div>

</body>
</html>
