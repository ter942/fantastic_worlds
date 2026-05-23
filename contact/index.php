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
<link rel="stylesheet" type="text/css" href="../resource/css/global.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/menu.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/cart.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/breadcrumb.css" />
<link rel="stylesheet" type="text/css" href="../resource/css/login.css" />

<style type="text/css">
#content form.contact {
	padding: 0;   
  margin: 0;   
  margin-top: 15px;
  line-height: 150%;
}
#content form.contact input, textarea {
	margin: 11pt 0pt 0pt 50pt;
}
#content form.contact label {
  font-weight: bold;
  font-size: small;
}
#content form.contact legend {
	border:black 1px solid;
	background-color:#fec423;

}
#content form.contact label.fixedwidth  {   
  display: block;
  width: 70pt;
  float: left;
}

#content form.contact .buttonarea input {   
  background: #808080;
  color: white;   
  font-weight: bold;   
  padding: 5px;   
  width: 70pt;
  border: 1px solid white; 
}


/*form.contact input {
	margin-left:50pt;
}

form.contact fieldset {   
  border: 2px solid navy;   
  padding: 10px; 
}  

form.contact legend {   
  font-weight: bold;   
  font-size: small;   
  color: navy;   
  padding: 5px; 
}

form.contact {   
  padding: 0;   
  margin: 0;   
  margin-top: -15px;
  line-height: 150%;
}

form.contact label {
  font-weight: bold;
  font-size: small;
  color: blue;
  float:left;
}

form.contact label.fixedwidth {   
  display: block;   
  width: 240px;   
  float: left; 
}

#content form.contact .buttonarea {   
  text-align: center;   
  padding: 0px;   
  background-color: #666600; 
}
*/
</style>
<script type="text/javascript" src="validate.js">
<!--

-->
</script>

<title>FantasticWorlds.com | contact</title>
<?php require("../sniffer.php"); ?>
</head>

<body>
<div id="banner"><!--Start banner-->
	<img alt="Fantastic Worlds" src="resource/jpg/banner.jpg" />
</div><!--End Banner-->
<div id="crumbs">

<!--<p class="breadcrumb"><a href="http://www.dynamicdrive.com/">Dynamic Drive</a> <a href="http://www.dynamicdrive.com/style/">CSS</a> <a href="http://www.dynamicdrive.com/style/csslibrary/category/C1/">Horizontal Menus</a> Here</p>-->
<p class="breadcrumb"><a href="index.php">Home</a>  Contact</p>
</div>
<div id="menu"><!--Start Navigation -->

<?php require("../includes/menu.inc.php"); ?>
	
</div><!--End Navigation-->
<div id="login">
	<?php include("../includes/login.inc.php"); ?>

</div>

<div id="content"><!--Start Content-->
	<h1>Contact us</h1>
	

	    <form action="contact.php" onsubmit="return validate()" method="post" class="contact" id="contact">
      <fieldset>
        <legend>Contact Fantasticworlds.com</legend>
        <div>
          <label for="name" class="fixedwidth">Name</label>
          <input type="text" name="name" id="name"/>
        </div>
        <div>
          <label for="subject" class="fixedwidth">Subject</label>
          <input type="text" name="subject" id="subject" />
        </div>
        <div>
          <label for="email" class="fixedwidth">Email Address</label>
          <input type="text" name="email" id="email" />
        </div>


        <div>
          
          <label for="details" class="fixedwidth">Message</label>
          <textarea name="details" id="details" cols="30" rows="7"></textarea>
        </div>


        <div class="buttonarea">    
          <input type="submit" value="Send" /> 
        </div>
      </fieldset>
    </form>
<?php if (isset($_GET['sent'])): ?>
<p><strong>Message sent</strong></p>
<?php endif; ?>  
   
</div><!--End Content-->
<div id="footer">
	<?php include("../includes/footer.inc.php"); ?>
</div>

</body>
</html>
