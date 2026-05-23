<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="author" content="Tom Reilly" />
<meta name="MSSmarttagsPreventParsing" content="true" />
<meta name="Description" content="Fantastic worlds, Classic Sci-Fi, Horror Movies and memorabilia" />
<meta http-equiv="content-language" content="en-au" />
<link rel="stylesheet" type="text/css" href="../resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/login.css" />
<!--Shop Specific stylesheet-->
<link rel="stylesheet" type="text/css" href="/resource/css/shop.css" />

<?php //require ('../includes/sniffer.php'); ?>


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

	<?php require('../includes/menu.inc.php'); ?>

</div><!--End Navigation-->
<div id="login">

	<?php require('../includes/login.inc.php'); ?>

</div>
<div id="content"><!--Start Content-->
	<h1>Catalogue</h1>
	<!--div id="catagories">
		<h2 class="courier">Catagories</h2>
		<ul>
			<li><a href="#DVD">DVDs/Videos</a>
				<ul>
					<li><a href="#Fifties">50s</a></li>
					<li><a href="#sixties">60s</a></li>
					<li><a href="#seventies">70s</a></li>
				</ul></li>

		</ul
	</div>-->
	
	<!--productbox template-->
	<!--<div class="productbox">
		<img alt="Invasion of the saucermen" src="resource/jpg/covers/resized/invasionsaucermen-icon.jpg" width="106" height="150" />
		<h2>title</h2>
		<p>blerb</p>
	</div>-->
	<p><a href="?year=1950">1950s</a>	|	<a href="?year=1960">1960s</a>	|	<a href="?year=1970">1970s</a>

<h2 class="heading2" id="Fifties">1950s</h2>
<?php if ($movies_50s > 1): foreach ($movies_50s as $movie): ?>
	<div class="productbox">
		<h2><?php echo $movie['title']; ?></h2>
		<p><a href="?ProductId=<?php echo $movie['id']; ?>" ><img src="../resource/jpg/covers/<?php echo $movie['img']; ?>" width="106" Height="150" /></a>
		<?php echo $movie['blurb']; ?>... <a href="?ProductId=<?php echo $movie['id']; ?>" >[More]</a></p>
	</div>
<?php endforeach; endif; ?>


<h2 class="heading2" id="sixties">1960s</h2>
<?php if ($movies_60s > 1): foreach ($movies_60s as $movie): ?>
	<div class="productbox">
		<h2><?php echo $movie['title']; ?></h2>
		<p><a href="?ProductId=<?php echo $movie['id']; ?>" ><img src="../resource/jpg/covers/<?php echo $movie['img']; ?>" width="106" Height="150" /></a>
		<?php echo $movie['blurb']; ?>... <a href="?ProductId=<?php echo $movie['id']; ?>" >[More]</a></p>
	</div>
<?php endforeach; endif; ?>
	
<h2 class="heading2" id="seventies">1970s</h2>
<?php if ($movies_70s > 1): foreach ($movies_70s as $movie): ?>
	<div class="productbox">
		<h2><?php echo $movie['title']; ?></h2>
		<p><a href="?ProductId=<?php echo $movie['id']; ?>" ><img src="../resource/jpg/covers/<?php echo $movie['img']; ?>" width="106" Height="150" /></a>
		<?php echo $movie['blurb']; ?>... <a href="?ProductId=<?php echo $movie['id']; ?>" >[More]</a></p>
	</div>
<?php endforeach; endif; ?>

<h2 class="heading2" id="eighties">1980s</h2>
<?php if ($movies_80s > 1): echo $movies_80 > 1;?>
<h2 class="heading2" id="eighties">1980s</h2>
<?php foreach ($movies_80s as $movie): ?>

	<div class="productbox">
		<h2><?php echo $movie['title']; ?></h2>
		<p><a href="?ProductId=<?php echo $movie['id']; ?>" ><img src="../resource/jpg/covers/<?php echo $movie['img']; ?>" width="106" Height="150" /></a>
		<?php echo $movie['blurb']; ?>... <a href="?ProductId=<?php echo $movie['id']; ?>" >[More]</a></p>
	</div>
<?php endforeach; endif; ?>
	<!--p><a href="?page=01">1</a>	|	<a href="?page=02">2</a>	|	<a href="?page=03">3</a></p-->

</div><!--End Content-->
<?php require('../includes/quotes.php'); ?>

<div id="footer">


<?php require('../includes/footer.inc.php'); ?>


</div>
<?php include_once("../includes/analyticstracking.php"); echo "\n"; ?>
</body>
</html>
