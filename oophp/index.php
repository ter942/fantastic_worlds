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
<meta name="Launch" content="6-3-2012" />
<meta http-equiv="content-language" content="en-au" />


<style type='text/css'>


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
<?php 
//include_once("../includes/config.php");
include('main.html.php');



?>