<?php
	$agent = $_SERVER['HTTP_USER_AGENT'];
	//echo $agent."<br/>\n";
$prefix = "alt + "; //Default accesskey prefix
	if(stristr($agent, "MSIE")) {
//		echo "you are using Internet explorer.<br/>\n";
		if(stristr($agent, "MSIE [5-6]\.[0-9]")){
//			echo "You need the menu fix for earlier versions of MSIE.<br/>\n";
			$fix = "ie6_fix";
		}else if(stristr($agent, "MSIE [7-8]\.[0-9]")){
//			echo "You need the menu fix for later versions of MSIE.<br/>\n";
			$fix = "ie7_fix";
		};
//		echo $fix."<br/>\n";
		echo "<!--Link to appropriate IE fix -->\n";
		echo "\t\t<link rel=\"stylesheet\" href=\"http://". $_SERVER['http_host'] ."/resource/css/".$fix.".css\" type=\"text/css\" />\n";
	}else if(stristr($agent, "Firefox")){
//		echo "You are using Firefox.<br/>\n";
//		echo "You need the shortcut fix for Firefox 2.0 and higher.<br/>\n";
		$prefix = "Alt + Shift + ";
	}else if(stristr($agent, "safari")){
		echo "<!--You are using safari.-->\n";
		$prefix = "Ctrl + Opt + ";
		};
?>