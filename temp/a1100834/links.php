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
<link rel="stylesheet" type="text/css" href="resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="resource/css/table.css" />
<link rel="stylesheet" type="text/css" href="resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="resource/css/login.css" />

<title>FantasticWorlds.com | Links</title>
<style type="text/css">
	.linkbox a img {
		float:left;
		border:0;
	}
	.linkbox a {
		border:0;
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
<p class="breadcrumb"><a href="index.php">Home</a> Link partners </p>
</div>
<div id="menu"><!--Start Navigation -->

<?php require("includes/menu.inc.php"); ?>
	

</div><!--End Navigation-->
<div id="login">
	<?php include("includes/login.inc.php"); ?>

</div>

<div id="content"><!--Start Content-->
	<h1>FantasticWorlds.com Link partners</h1>

   
   <div class="linkbox">
   <h2>Google</h2>
   <a href="www.google.com"><img src="resource/png/google-banner.png" alt="Google logo" /></a>
   <p><a href="http://www.google.com.au">Google</a> ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est.</p>
	</div>
	<div class="linkbox">
	<h2>Farscape encyclopedia project</h2>
	<a href="http://farscape.wikia.com/wiki/Main_Page"><img src="resource/png/farscape.png" alt="Farscape encyclopedia project" /></a>

	<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?</p>
	</div>


   
</div><!--End Content-->
<div id="footer">
	<?php include("includes/footer.inc.php"); ?>
</div>

</body>
</html>
