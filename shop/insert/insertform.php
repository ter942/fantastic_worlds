<?php
require "../../includes/config.php";
	
	$conn = mysql_connect($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS);
	
	mysql_select_db($MYSQL_BASE);
	mysql_set_charset('utf8', $conn);
	//rating, region, aspect
	
	$getSql='SELECT *
	FROM `movies` 
	INNER JOIN ratings ON movies.RatingID = ratings.RatingID
	INNER JOIN regions ON movies.RegionID = regions.RegionID
	INNER JOIN aspects ON movies.AspectID = aspects.AspectID
	INNER JOIN presentations ON movies.presentationID = presentations.presentationID
	INNER JOIN formats ON movies.FormatID = formats.FormatID
	INNER JOIN encodings ON movies.EncodingID = encodings.EncodingID
	INNER JOIN audio ON movies.AudioID = audio.AudioID
	INNER JOIN distributors ON movies.DistributorID = distributors.StudioID
	INNER JOIN aka ON movies.AkaID = aka.ID';
	///Applications/MAMP/Library/bin/mysql -u root -p
	
	$getResult=mysql_query($getSql, $conn);
	$ratingResult=mysql_query("Select * from ratings ORDER BY RatingId ASC", $conn);
	$regionResult=mysql_query("Select RegionId, RegionCode, LEFT(RegionNotes, 20) from regions ORDER BY RegionId ASC", $conn);
	$aspectResult=mysql_query("Select * from aspects ORDER BY AspectId ASC", $conn);
	$presintationResult=mysql_query("Select * from presentations ORDER BY PresentationID ASC", $conn);
	$formatResult=mysql_query("Select * from formats ORDER BY FormatID ASC", $conn);
	$encodingsResult=mysql_query("Select * from encodings ORDER BY EncodingID ASC", $conn);
	$audioResult=mysql_query("Select * from audio ORDER BY audioID ASC", $conn);
	$distResult=mysql_query("Select * from distributors ORDER BY studioID ASC", $conn);

	
	
	//$row = mysql_fetch_array($getResult);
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


<link rel="stylesheet" type="text/css" href="../../resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="../../resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="../../resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="../../resource/css/login.css" />

<style type="text/css">
input, select, textarea {
margin-left:12em;
display:block;
margin-bottom:1em;
}
label {
float:left;
}

</style>

<title>FantasticWorlds.com | Shop</title>

</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="../resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<!--<p class="breadcrumb"><a href="http://www.dynamicdrive.com/">Dynamic Drive</a> <a href="http://www.dynamicdrive.com/style/">CSS</a> <a href="http://www.dynamicdrive.com/style/csslibrary/category/C1/">Horizontal Menus</a> Here</p>-->
<p class="breadcrumb"><a href="<?php echo $_SERVER['DOCUMENT_ROOT'] ?>">Home</a> Shop </p>
</div>
<div id="menu"><!--Start Navigation -->

	<?php require('../../includes/menu.inc.php'); ?>

</div><!--End Navigation-->

<div id="content"><!--Start Content-->
	<h1>Insert DB form</h1>
	<form action="insertController.php" action="post"></br>
	<label>Movie Title</label><input type="text" name="movieTitle" /></br>
	<label>Movie image</label><input type="text" name="movieImg" /></br>
	<label>Movie Blurb</label><textarea name="movieBlurb" width="60" height="30" ></textarea></br>
	
	<label>Movie Cast</label><textarea name="movieCast" width="60" height="30" ></textarea></br>

	
	<label>Movie Year</label><input type="text" name="movieYear" /></br>
	<label>Movie Director</label><input type="text" name="movieDirector" /></br>
	<label>Movie Length</label><input type="text" name="movieLength" /></br>
	<label>Movie Price</label><input type="text" name="moviePrice" /></br>
	
	<label>Movie Rating</label>
	<select name="MovieRating">
	<?php while($row=mysql_fetch_array($ratingResult)): ?>
		<option value="<?php echo $row['RatingID']; ?>"><?php echo $row['RatingCode']; ?></option>
	<?php endwhile; ?>
	</select></br>
	
	<label>Movie Region:</label>
	<select name="MovieRegion">
		<?php while($row=mysql_fetch_array($regionResult)): ?>
	<option value="<?php echo $row['RegionId']; ?>"><?php echo $row['RegionCode'] ." | " . $row['LEFT(RegionNotes, 20)']; ?></option>
	
	<?php endwhile; ?>
	</select></br>
	<label>Aspect Ratio:</label>
	<select name="Aspect">
	<?php while($row=mysql_fetch_array($aspectResult)): ?>
	<option value="<?php echo $row['AspectID']; ?>"><?php echo $row['AspectRatio']; ?></option>
	
	<?php endwhile; ?>
	</select></br>
	
	<fieldset>
	<legend style="width:20%;">Presintation:</legend> 	
	<?php while($row=mysql_fetch_array($presintationResult)): ?>

	<input type="radio" name="Presintation" value="<?php echo $row['PresentationID']; ?>" /> <?php echo $row['PresentationName']; ?><br />
	<?php endwhile; ?>
	</fieldset>
	<fieldset style="width:20%;">
	<legend>Formats:</legend> 	
	<?php while($row=mysql_fetch_array($formatResult)): ?>

	<input type="radio" name="format" value="<?php echo $row['FormatID']; ?>" /> <?php echo $row['FormatRatio']; ?><br />
	<?php endwhile; ?>
	</fieldset>
	
	
	<label>Encodings</label>
	<select name="Encodings">
	<?php while($row=mysql_fetch_array($encodingsResult)): ?>
	<option value="<?php echo $row['EncodingID']; ?>"><?php echo $row['EncodingAbbr']; ?></option>
	
	<?php endwhile; ?>
	</select>
	
	
	<fieldset style="width:20%;">
	<legend>Audios:</legend> 	
	<?php while($row=mysql_fetch_array($audioResult)): ?>

	<input type="radio" name="audio" value="<?php echo $row['AudioID']; ?>" /> <?php echo $row['AudioChannels']; ?><br />
	<?php endwhile; ?>
	
	</fieldset>

	<label>Distributors</label>
	<select name="Aspect">
	<?php while($row=mysql_fetch_array($distResult)): ?>
	<option value="<?php echo $row['StudioID']; ?>"><?php echo $row['StudioName']; ?></option>
	
	<?php endwhile; ?>
	</select>
	
	<label>Also Known as</label>
	<textarea name="aka"></textarea>
	
</br>
	
	<input type="submit" value="Submit" />
	</form>

</div><!--End Content-->
<?php // require('../../includes/quotes.php'); ?>

<div id="footer">


<?php require('../../includes/footer.inc.php'); ?>


</div>
</body>
</html>
<?php

mysql_close($conn);

?>