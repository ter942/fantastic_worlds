<!-- 
PHP Template Document for fantastic worlds product page
Update: 18/11/11
 -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="author" content="Tom Reilly" />
<meta name="MSSmarttagsPreventParsing" content="true" />
<meta name="Description" content="Fantastic worlds, Classic Sci-Fi, Horror Movies and memorabilia" />
<meta http-equiv="content-language" content="en-au" />
<link rel="stylesheet" media="screen" type="text/css" href="../resource/css/global.css" />
<link rel="stylesheet" media="screen" type="text/css" href="../resource/css/product.css" />
<link rel="stylesheet" media="print" type="text/css" href="../resource/css/print.css" />
<link rel="stylesheet" media="screen" type="text/css" href="../resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="http://<?php print $_SERVER['HTTP_HOST']; ?>/resource/css/breadcrumb.css" />
<link rel="stylesheet" media="screen" type="text/css" href="../resource/css/login.css" />
<!--<link rel="stylesheet" type="text/css" href="../resource/css/table.css" />-->
<title>FantasticWorlds.com | <?php echo $row['MovieTitle']; ?></title>
<?php require("../sniffer.php"); ?>

</head>

<body>

<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="../resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div class="breadcrumb">

<p><a href="../index.php">Home</a> <a href=".">Shop</a> <?php echo $row['MovieTitle']; ?> </p>
<form action="http://treilly.hobby-site.com/search/results.php" method="get" id="searchbar" >
<div id="form">
<label for="searchterm">Search our site </label>
<input type="text" name="searchterm" id="searchterm" />
</label>

<label for="searchtype"> <select name="searchtype" id="searchtype"> 
 <option value="MovieTitle">Title</option>
 <option value="MovieBlurb">Blerb</option>
 <option value="MovieYear">Year</option>
</select>
</label>
<input type="submit" value="Search" />
</div>
</form>
</div>
<div id="menu"><!--Start Navigation -->

	<?php require('../includes/menu.inc.php'); ?>

</div><!--End Navigation-->
<div id="login">

	<?php require('../includes/login.inc.php'); ?>

</div>


<div id="content" style="height:735pt;"><!--Start Content-->

<h1><?php echo $row['MovieTitle']; ?></h1>
<div id="productright">
<table style="margin-left:3px;">
<tr>
	<th colspan="2"><?php echo $row['MovieTitle']; ?></th>
</tr>
<tr>
	<td colspan="2"><img src="../resource/jpg/covers/<?php echo $row['MovieImg']; ?>" alt="<?php echo $row['MovieTitle']; ?>" width="300px" height="425px" /></td><!-- Image Dimentions 300px × 425px-->
</tr>
<tr>
<th colspan="2">Product Information:</th>
</tr>
<tr>
	<td><strong>Region:</strong></td> 
	<td><?php echo $row['RegionCode']; ?></td>
</tr>
<tr>
	<td><strong>Encoding:</strong></td> 
	<td><?php echo $row['EncodingAbbr']; ?></td>
</tr>
<tr>
	<td><strong>Audio:</strong></td> 
	<td><?php echo $row['AudioChannels']; ?></td>
</tr>
<tr>
	<td><strong>Aspect Ratio:</strong></td> 
	<td><?php echo $row['AspectRatio'] . " Widescreen"; ?></td>
</tr>
<tr>
	<td><strong>Transfer Format:</strong></td> 
	<td><?php echo $row['FormatRatio']; ?></td>
</tr>
<tr>
	<td><strong>Distributor:</strong></td> 
	<td><?php echo $row['StudioName']; ?></td>
</tr>
<tr>
	<td><strong>Rating:</strong></td> 
	<td><?php echo $row['RatingCode']; ?></td>
</tr>
<tr>
	<td><strong>Languages:</strong></td> 
	<td>English</td>
</tr>
<tr>
	<td><strong>Running Time:</strong></td> 
	<td><?php echo $row['MovieLength']; ?> mins</td>
</tr>
<!--start price-->
<tr>
	<td><strong>Price:</strong></td> 
	<td>AU$<?php echo $row['MoviePrice']; ?> (inc. GST)</td>
</tr>
<!--end price-->
</table>
<!--<a href="../cart.htm"><img src="../resource/png/add-to-cart.gif" alt="Add to cart" class="cart" /></a>-->
</div>
<!--Start Also known as -->
	<p><strong>Also known as:</strong></p>

		<?php echo $row['content']; ?>
<!--End Also known as-->

<!--Start Year-->
		<p><strong>Year:</strong><?php echo $row['MovieYear']; ?></p>
<!--end year-->

<!--start presentation-->
		<p><strong>Presentation: </strong><?php echo $row['PresentationName']; ?></p>
<!--End presentation-->

<!--Start blerb-->
		<p id="blerb"><strong>Blurb:</strong><?php echo $row['MovieBlurb']; ?></p>
<!--end blerb-->
<!--start cast-->
		<p><strong>Cast:</strong><?php echo $row['MovieCast']; ?></p> 
<!--end cast-->
<!--start director-->
<p><strong>Director:</strong><?php echo $row['MovieDirector']; ?></p>
<!--end director-->
<p><?php echo $row['MovieTrailerLink']; ?></p>
<!--Start form for inserting data into shoping cart-->
<!--<form method="post" action="http://localhost:8080/fantastic/scripts/addcart.php"> 
<input type="hidden" name="name" value="<?php echo $row['MovieTitle']; ?>"/>
<input type="hidden" name="description" value="<?php echo $row['MovieBlurb']; ?>"/>
<input type="hidden" name="cost" value="<?php echo $row['MoviePrice']; ?>"/>

<input type="submit" name="Submit" id="Submit" value="add to cart"/>
</form>-->
<!--end form-->


</div><!--End Content-->
<div id="footer">
	
	<?php require('../includes/footer.inc.php'); ?>
	
</div>

<?php include_once("../includes/analyticstracking.php"); echo "\n"; ?>
</body>
</html>
