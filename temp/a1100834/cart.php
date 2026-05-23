<?php
	session_start();
	if(!isset($_SESSION['authorised']) || !isset($_SESSION['customer'])){
	header('Location: http://localhost:8080/fantastic/login.php');
	 }
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="author" content="Tom Reilly" />
<meta name="MSSmarttagsPreventParsing" content="true" />
<meta name="Description" content="Fantastic worlds, Classic Sci-Fi, Horror Movies and memorabilia" />
<meta http-equiv="content-language" content="en-au" />

<link rel="stylesheet" media="screen" type="text/css" href="resource/css/global.css" />
<link rel="stylesheet" media="print" type="text/css" href="resource/css/print.css" />
<link rel="stylesheet" media="screen" type="text/css" href="resource/css/menu.css" />
<link rel="stylesheet" media="screen" type="text/css" href="resource/css/breadcrumb.css" />
<link rel="stylesheet" media="screen" type="text/css" href="resource/css/login.css" />
<link rel="stylesheet" media="screen" type="text/css" href="resource/css/cart.css" />
<title>FantasticWorlds.com | Your shoping Cart</title>
<?php require("sniffer.php"); ?>
</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<p class="breadcrumb"><a href="index.php">home</a> Cart </p>

</div>
<div id="menu"><!--Start Navigation -->

	<?php include("resource/inc/menu.inc"); ?>

</div><!--End Navigation-->
<div id="login">

<?php include("resource/inc/login.inc"); ?>

</div>
<div id="content"><!--Start Content-->
	<h1>Shopping Cart</h1>
	<p>Now featuring a shoping cart that Works!</p> 
	<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus et tortor nec libero porta tincidunt. Proin accumsan. Donec sodales. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Integer eget felis. </p>
	   <div id="cart">
	   <!--<h2>html table</h2>
		<table class="cart">
		<tr>
			<th>Item name</th>
			<th>Description</th>
			<th>Cost</th>
		</tr>
		<tr>
			<td>Daleks' Invasion Earth: 2150 A.D.</td>
			<td>The time-travelling Dr. Who (Peter Cushing) is back, this time ... <a href="products/daleksinvasion.htm#blerb"> [More]</a></td>
			<td>$14.98</td>
		</tr>
		<tr>
			<td>Barbarella</td>
			<td>The year is 40.000. Peacefully floating around in zero-gravity Barbarella (Jane Fonda) is suddenly interrupted by a call from ... <a href="products/barbarella.htm#barbarella-Blerb">[More]</a></td>
			<td>$18.79</td>
		</tr>
		<tr>
			<td>Invasion of the Saucer Men</td>
			<td>Goofy fun as aliens begine their invasion of earth in lovers lane and two teenage ... <a href="products/invasionsaucermen.htm"> [More] </a></td>
			<td>$34.85</td>
		</tr>
	</table>-->
	<?php
	//echo "<h2>PHP/mySQL table</h2>\n";
	echo "<h2>Your shopping cart</h2>";
	require('scripts/config.php');
	$con=mysql_connect($sql_host,$sql_user,$sql_pass);
	if (!$con)
		{
			die('Error: ' . mysql_error());
		}
	mysql_select_db($sql_db, $con);
	$result = mysql_query("SELECT * FROM fw_cart");
if(mysql_num_rows($result)){ //IF there is a record in the fw_cart...
	echo "\t<table >
<tr>
	<th>Delete?</th>\n
	<th>Item Name</th>\n
	<th>Description</th>\n
	<th>Cost</th>\n
</tr>\n";


while($row = mysql_fetch_array($result))
{	
echo "<tr>\n
	<td>
	<form method='post' action='http://localhost:8080/fantastic/scripts/deletecart.php' >
	<input type='hidden' name='ID' value='" . $row['ID'] . "' />
	<input type='submit' value='Delete' />
	</form>
	</td>
	<td>" . $row['name'] . "</td>\n
	<td>" . $row['description'] . "</td>\n
	<td>$" . $row['cost'] . "</td>\n
</tr>\n";
}
echo "</table>\n";
}
else { //ELSE display
	echo "<p style=\"text-align:center; font-weight:bold; font-height:100pt; border:1.5px solid #000000; background-color:gold; margin:2pt;\">You have no items in your shopping cart</p>"; //Alternate message
}
mysql_close($con);
?>

	 </div>
	
</div><!--End Content-->
<div id="footer">
	<?php include("resource/inc/footer.inc"); ?>
</div>
</body>
</html>
