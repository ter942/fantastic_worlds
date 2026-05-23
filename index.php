<?php
	include ("includes/config.php");
	session_start();
	?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="author" content="Tom Reilly" />
<meta name="generator" content="Tom Reilly's Brain" />
<meta name="MSSmarttagsPreventParsing" content="true" />
<meta name="Description" content="Fantastic worlds, Classic Sci-Fi, Horror Movies and memorabilia" />
<meta name="Launch" content="5-3-2012" />
<meta http-equiv="content-language" content="en-au" />

<link rel="stylesheet" media="screen" type="text/css" href="http://<?php echo $_SERVER['HTTP_HOST'].$SUBDIR; ?>/resource/css/global.css" />
<link rel="stylesheet"  media="screen"  type="text/css" href="http://<?php echo $_SERVER['HTTP_HOST'].$SUBDIR; ?>/resource/css/menu.css" />
<link rel="stylesheet"  media="screen"  type="text/css" href="http://<?php echo $_SERVER['HTTP_HOST'].$SUBDIR; ?>/resource/css/table.css" />
<link rel="stylesheet"  media="screen"  type="text/css" href="http://<?php echo $_SERVER['HTTP_HOST'].$SUBDIR; ?>/resource/css/breadcrumb.css" />
<link rel="stylesheet"  media="screen"  type="text/css" href="http://<?php echo $_SERVER['HTTP_HOST'].$SUBDIR; ?>/resource/css/login.css" />

<style type='text/css'>

p.note {
border: 1px black solid;
margin: 0px 5px 0px 5px;
background-color:#bababa;
color:#ffffff;

}

</style>


<title>Fantastic-Worlds.co.cc | Home</title>
<?php require("sniffer.php"); ?>
</head>

<body>


<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="resource/jpg/banner.jpg" />
</div><!--End Banner-->

<?php include_once('includes/header.inc.php'); ?>

<div id="menu"><!--Start Navigation -->

<?php include_once('includes/menu.inc.php'); ?>
	

</div><!--End Navigation-->
<div id="login">
<?php //include('includes/login.inc.php'); ?>

</div>

<div id="content"><!--Start Content-->
	<h1>Welcome To FantasticWorlds.co.cc</h1>

   <div id="offer1">
   	<a href="#" ><img alt="special offer" src="resource/png/special_offer.png" /></a>
   </div>
   
   <h2>About this website.</h2>
   <p>Hi people of the internet, for the 1 or 2 people who find this, this website is something I put together a couple of years ago for a TAFE assignment, it provides information about Various sci-fi movies from the 50s to the 80s, including "The creature from the black lagoon", "invasion of the saucer men", "star wars IV" and many more. A quick thank you to <A href="http://www.000webhost.com/">000webhost.com</A> for the wonderful free hosting service, they give you 1.5GB of space and 100GB bandwidth per month all for free!</p><p>Please be aware that this website is still under active development and will probably be for some time to come. As such the search box and the login are non functional at this time.</p>
   <p class="note rounded-corners">Please note I do not sell any of these movies this site is a hobby that I develop in my spare time</p>

   <div id="table">
   	<table class="table">
		<tr>
			<th colspan="3">New items</th>
		</tr>

		<tr>
			<td><img alt="Daleks invasion earth" src="resource/jpg/covers/resized/daleksinvasionearth-icon.jpg" /></td>
			<td><img alt="" src="resource/jpg/covers/resized/creaturewalksamongus-icon.jpg" width="106" height="150" /></td>
			<td><img alt="" src="resource/jpg/covers/resized/daleksinvasionearth-icon.jpg" width="106" height="150" /></td>
		</tr>
	</table>
	
   </div>
   
</div><!--End Content-->
<!--php include('http://'.$_SERVER["HTTP_HOST"].'/includes/quotes.php'); -->
<div id="footer">
	
<?php include('includes/footer.inc.php'); ?>
</div>
<?php include_once("includes/analyticstracking.php"); echo "\n"; ?>
</body>
</html>
