<?php
	session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en-au" xml:lang="en-au">
	<head>
		<title>My stupid new account page</title>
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
					<form action="http://localhost:8080/fantastic/scripts/account.php" enctype="multipart/form-data" method="post">
						<fieldset>
							<legend>Set up new account</legend>

							<label for="username">User name:</label>

							<input class="text" id="username" maxlength="32" name="username" tabindex="21" type="text" /><br />

							<label for="password">Password:</label>

							<input class="text" id="password" maxlength="16" name="password" tabindex="22" type="text" /><br />
							
							<label for="password2">Confirm password</label>
							
							<input class="text" id="password2" maxlength="16" name="password2" tabindex="23" type="text" /><br/>

							<input class="button" tabindex="24" type="submit" value="go!" />
						</fieldset>
					</form>
				</div>
			</div>
<!-- exit centre column -->
		</div>
<!-- exit facade -->
	</body>
</html>
