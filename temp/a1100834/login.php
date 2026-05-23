<?php
	session_start();
/*	Session support in PHP consists of a way to preserve certain types of data across 
	subsequent accesses. This enables you to build more customised applications and 
	increase the appeal of your Web site. A visitor accessing your web site is assigned a 
	unique id, the so-called session id. This is stored either in a client-side cookie or 
	propagated in the URL. session_start() creates a new PHP session or resumes the current 
	session based upon the current session id that's being passed by way a request, such as 
	GET, 	POST, or a cookie. */
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en-au" xml:lang="en-au">
	<head>
		<title>My stupid login page</title>
		<style type="text/css">
			body {
				margin:0em;
				}
			form fieldset {
				margin:0em;
				padding:0em;
			}
			form fieldset input {
				margin: 0.25em 0em 0em 0em;
			}
			form fieldset input.button {
				background-color: #cc3300;
				border:#cc3300 2px outset;
				color:#ffffff;
				font-weight:bold;
				text-transform: uppercase;
			}
			form fieldset input.text, form fieldset textarea {
				width:60%;
			}
			form fieldset input.checkbox {
				text-align:left;
			}
			form fieldset label {
				width:33%;
				margin: 0.75em 0em 0em 0em;
				padding:0em;
				float:left;
				text-align:right;
				font: normal normal normal 67% Arial,Helvetica,sans-serif;
				line-height:120%;
				text-align:left;
			}
		</style>
		<meta http-equiv="content-language" content="en-au" />
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<meta http-equiv="imagetoolbar" content="no" />
		<meta name="robots" content="none" /> 
		<meta name="author" content="Brad Turner" />
		<meta name="MSSmartTagsPreventParsing" content="true" />
		<meta name="launch" content="Thursday, 19 March 2009" />
		<meta name="update" content="Thursday, 19 March 2009" />
	</head>

	<body id="locus">
<!-- adit masthead -->
		<div id="header">
		</div>
<!-- exit masthead -->
<!-- adit facade -->
		<div id="face">
<!-- adit left column -->
			<div id="left">

			</div>
<!-- exit left column -->
<!-- adit right column -->
			<div id="right">

			</div>
<!-- exit right column -->

<!-- adit centre column -->
			<div id="centre">
				<div id="login" style="width: 15em;">
					<form action="http://localhost:8080/fantastic/scripts/members2.php" enctype="multipart/form-data" method="post">
						<fieldset>
							<legend>Customer's login</legend>

							<label for="username">User name:</label>

							<input class="text" id="username" maxlength="32" name="username" tabindex="21" type="text" /><br />

							<label for="password">Password:</label>

							<input class="text" id="password" maxlength="16" name="password" tabindex="22" type="password" /><br />

							<input class="button" tabindex="23" type="submit" value="go!" />

							<p>Forgotten your password? <a href="#" tabindex="24">Retrieve it here</a>.</p>

							<p>Don't have a password? <a href="http://localhost/exercises/account.php" tabindex="25">Set up your <i>Fantastic Worlds</i> account</a> now!</p>
						</fieldset>
					</form>
				</div>
			</div>
<!-- exit centre column -->
		</div>
<!-- exit facade -->
	</body>
</html>
