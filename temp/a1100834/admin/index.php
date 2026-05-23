<?php 
session_start(); 
if (!isset($_SESSION['authorised']) || !isset($_SESSION['user']))
{
	header("Location: http://admin.fantastic-worlds.co.cc/login.html");
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<link type="text/css" rel="stylesheet" href="../main.css" />
<script type="text/javascript"></script>


<title>Sci-fi Central - Admin Page</title>

</head>

<body>

<div id="bodyContent">

<h1 style="border-bottom:3px black solid;">Admin page</h1>
<p>Congradulations! You are logged in.<br>What would you like to do today <?php echo $_SESSION['user']; ?>?</p>
<ul>
<li><a href="add">add item</a></li>
<li>remove item</li>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>


</body>

</html>
