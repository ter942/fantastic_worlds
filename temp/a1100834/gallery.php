<?php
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
<!--adit links to Javascript lightbox Gallery files -->
<script type="text/javascript" src="js_lightbox/prototype.js"></script>
<script type="text/javascript" src="js_lightbox/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="js_lightbox/lightbox.js"></script>
<link rel="stylesheet" type="text/css" href="css_lightbox/lightbox.css" media="screen" />
<!-- End of links to javascript Gallery files -->
<link rel="stylesheet" type="text/css" href="resource/css/table.css" />
<link rel="stylesheet" type="text/css" href="resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="resource/css/login.css" />
<title>FantasticWorlds.com | Gallery</title>
<?php require("sniffer.php"); ?>
</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<!--<p class="breadcrumb"><a href="http://www.dynamicdrive.com/">Dynamic Drive</a> <a href="http://www.dynamicdrive.com/style/">CSS</a> <a href="http://www.dynamicdrive.com/style/csslibrary/category/C1/">Horizontal Menus</a> Here</p>-->
<p class="breadcrumb"><a href="index.php">home</a> Gallery</p>
</div>
<div id="menu"><!--Start Navigation -->
	
	<?php include("resource/inc/menu.inc"); ?>
	
</div><!--End Navigation-->
<div id="login">

<?php include("resource/inc/login.inc"); ?>

</div>
<div id="content"><!--Start Content-->
	<h1>Gallery</h1>
	<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus et tortor nec libero porta tincidunt. Proin accumsan. Donec sodales. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Integer eget felis. </p>
	   	<table class="table">
		<tr>
			<th></th>
			<th>Gallery</th>
			<th></th>
		</tr>
		<tr>
			<td><a href="resource/jpg/covers/daleksinvasionearth.jpg" rel="lightbox[sci-fi]"><img alt="Daleks invasion earth" src="resource/jpg/covers/resized/daleksinvasionearth-icon.jpg" /></a></td>
			<td><a href="resource/jpg/covers/barbarella.jpg" rel="lightbox[sci-fi]"><img alt="Barbarella" src="resource/jpg/covers/resized/barbarella-icon.jpg" width="106" height="150" /></a></td>
			<td><a href="resource/jpg/covers/invasionsaucermen.jpg" rel="lightbox[sci-fi]"><img alt="Invasion of the saucermen" src="resource/jpg/covers/resized/invasionsaucermen-icon.jpg" width="106" height="150" /></a></td>
		</tr>
		<tr>
			<td><a href="resource/jpg/covers/planetabur.jpg" rel="lightbox[sci-fi]"><img alt="" src="resource/jpg/covers/resized/planetabur-icon.jpg" width="106" height="150" /></a></td>
			<td><a href="resource/jpg/covers/bloodsatansclaw.jpg" rel="lightbox[sci-fi]"><img alt="" src="resource/jpg/covers/resized/bloodsatansclaw-icon.jpg" width="106" height="150" /></a></td>
			<td><a href="resource/jpg/covers/drphibes.jpg" rel="lightbox[sci-fi]"><img alt="" src="resource/jpg/covers/resized/drphibes-icon.jpg" width="106" height="150" /></a></td>
		</tr>
		<tr>
			<td><a href="resource/jpg/covers/creatureblacklagoon.jpg" rel="lightbox[sci-fi]"><img alt="" src="resource/jpg/covers/resized/creatureblacklagoon-icon.jpg" width="106" height="150"/></a> </td>
			<td><a href="resource/jpg/covers/creaturewalksamongus.jpg" rel="lightbox[sci-fi]"><img alt="" src="resource/jpg/covers/resized/creaturewalksamongus-icon.jpg" width="106" height="150" /></a></td>
			<td><a href="resource/jpg/covers/zpg.jpg" rel="lightbox[sci-fi]"><img alt="" src="resource/jpg/covers/resized/zpg-icon.jpg" width="106" height="150" /></a></td>
		</tr>
	</table>

</div><!--End Content-->
<div id="footer">
	<?php include("resource/inc/footer.inc"); ?>
	</div>
</body>
</html>
