<?php
include 'includes/config.php';
	session_start();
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
<link rel="stylesheet" type="text/css" href="resource/css/table.css" />
<link rel="stylesheet" type="text/css" href="resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="resource/css/login.css" />
<title>FantasticWorlds.com | About Us</title>
<style type="text/css" >
#tagline {
font-style: italic;
font-family: Georgia, Times, serif;
font-size:10pt;
}
</style>
<?php require("sniffer.php"); ?>
</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<!--<p class="breadcrumb"><a href="http://www.dynamicdrive.com/">Dynamic Drive</a> <a href="http://www.dynamicdrive.com/style/">CSS</a> <a href="http://www.dynamicdrive.com/style/csslibrary/category/C1/">Horizontal Menus</a> Here</p>-->
<p class="breadcrumb"><a href="index.php">Home</a> About </p>
</div>
<div id="menu"><!--Start Navigation -->

<?php include("includes/menu.inc.php"); ?>

</div><!--End Navigation-->
<div id="login">

<?php include("includes/login.inc.php"); ?>
	
</div>

<div id="content"><!--Start Content-->
	<h1>About FantasticWorlds.com</h1>
	<p><q>Ex Astris Scientia</q> - from the stars, knowledge (Starfleet Academy motto <em>Star Trek</em>)</p>
	<p><q>Ex Luna Scientia</q> - from the Moon, knowledge (Apollo 13 motto)</p>
	<div id="owner" style="float:left; margin-right:2em;">
		<img style="text-align:center;" alt="Jeff Albertson" src="resource/png/Jeff_Albertson.png" />
		<p id="tagline" >Jeff Albertson - Owner and Proprietor of Fantastic Worlds</p>
	</div>
	<h2 style="margin-left:0; padding-left:0;">About this website.</h2>
	<p>Hi people of the internet, this website is something I put together a couple of years ago for a TAFE assignment, it provides information about varius sci-fi movies from the 50s to the 80s, including "The creature from the black lagoon", "invasion of the saucer men", "star wars IV" and many more.</p>
	<p>A quick thank you to <A href="http://www.000webhost.com/">000webhost.com</A> for the wonderful free hoosting service, they give you 1.5GB of space and 100GB bandwidth per month all for free!</P>
		
	<p><strong>Filler Text</strong></p>
	<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus et tortor nec libero porta tincidunt. Proin accumsan. Donec sodales. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Integer eget felis. Etiam risus lorem, vestibulum vitae, accumsan ac, mollis nec, metus. Morbi nibh quam, tempor in, vulputate sed, consectetur ut, leo. Mauris quam ipsum, feugiat eu, ullamcorper et, volutpat in, purus. Phasellus pulvinar. Etiam leo ligula, fringilla sed, eleifend a, varius a, nunc.</p> 
	<img src="resource/jpg/picard-facepalm.jpg" alt="picard" style="float:right; margin-right:5px;" />
	<p>Fusce ultricies ultricies orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; In hac habitasse platea dictumst. Praesent ornare luctus sapien. Suspendisse eleifend nibh ac enim. Pellentesque libero enim, feugiat id, convallis sit amet, dignissim eu, libero. Mauris ac mi quis quam aliquet pretium. Vestibulum fringilla adipiscing mi. Etiam placerat congue purus. Aenean eleifend molestie orci. Nunc euismod laoreet sapien. Aliquam imperdiet. </p>
  
	<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus et tortor nec libero porta tincidunt. Proin accumsan. Donec sodales. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Integer eget felis. Etiam risus lorem, vestibulum vitae, accumsan ac, mollis nec, metus. Morbi nibh quam, tempor in, vulputate sed, consectetur ut, leo. Mauris quam ipsum, feugiat eu, ullamcorper et, volutpat in, purus. Phasellus pulvinar. Etiam leo ligula, fringilla sed, eleifend a, varius a, nunc.</p> 

</div><!--End Content-->
<div id="footer" >

	<?php include("includes/footer.inc.php"); ?>

</div>

</body>
</html>
