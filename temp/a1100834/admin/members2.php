<?php
	session_start();
	require('../includes/config.php');
	if(!isset($_SESSION['authorised']) || !isset($_SESSION['user'])){
		if(!array_key_exists('uname', $_POST) || !array_key_exists('passwd', $_POST)){
			header('Location: http://admin.fantastic-worlds.co.cc/admin/login.html');
			
			exit;
		}else{
			$username = stripslashes(urldecode($_POST['uname']));
			$password = stripslashes(urldecode($_POST['passwd']));
			$secretword = md5($password);

			$connect = mysql_connect($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS);
					if(!$connect){
						die(header('HTTP/1.1 400 Bad Request'));
						}
				$select = mysql_select_db($MYSQL_BASE, $connect);
				$sql="SELECT * FROM members";
				$result = mysql_query($sql);
				
				$num_rows = mysql_num_rows($result);
			if(!$connect){
				header('HTTP/1.1 400 Bad Request');
			}else{
			$i=0;

				if ($num_rows > FALSE){
					while ($row=mysql_fetch_array($result)){
//						echo $row['MemberName'];
				/*while loofs are the simplest type of loop in PHP. It tells the script to execute the nested statement(s) repeatedly WHILE the given expression evaluates to TRUE.*/
						if($username == $row['MemberName'] && $secretword == $row['MemberPass'] && $row['MemberPriv'] == 2)
						{
						$_SESSION['authorised']=true;
						$_SESSION['user']=$username;

						header('Location: http://admin.fantastic-worlds.co.cc/admin');
						exit;
						};
					};
				};
				
				mysql_close($connect);
				header('Location: http://admin.fantastic-worlds.co.cc/admin/');
				exit;
				};
	};
	}else{
		header('Location: http://admin.fantastic-worlds.co.cc/admin/index.php');
		exit;
	};	
?>