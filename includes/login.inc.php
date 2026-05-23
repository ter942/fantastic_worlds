<?php if(!isset($_SESSION['authorised']) || !isset($_SESSION['customer'])):?>
<form action="http://treilly.no-ip.org/scripts/members/" enctype="multipart/form-data" method="post">
	<fieldset class="rounded-corners">
		<legend>Customer's login</legend>

			<label for="username">User name:</label>

			<input class="text" id="username" maxlength="32" name="username" tabindex="21" type="text" /><br />

			<label for="password">Password:</label>

			<input class="text" id="password" maxlength="16" name="password" tabindex="22" type="password" /><br />

			<input class="button" tabindex="23" type="submit" value="go!" /><br />
			<p>Don't have a password? <a href="http://treilly.no-ip.org/account.php" tabindex="25">Set up your <i>Fantastic Worlds</i> account</a> now!</p>
					
	</fieldset>
</form>
<?php else: ?>

<!--<p style="text-align:center;">Greetings <strong><?php echo $_SESSION['customer']; ?></strong></p>-->
	 <fieldset>
			<legend>Greetings <strong><?php echo $_SESSION['customer']; ?></strong></legend>
	<ul>
			<li><a href="http://treilly.no-ip.org/members/logout.php">Logout</a></li>
			<li><a href="http://treilly.no-ip.org/members/index.php">Members area</a></li>
			<li><a href="http://treilly.no-ip.org/cart.php" >View your Cart</a></li>
	</ul>
	</fieldset>

<?php endif; ?>