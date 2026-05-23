<?php
//this script chooses a random quote from an array
$textcolor="#000000";
$textsize="12pt";
$width="450px";

//Array structure: Quote, Author
$allqts = array (
	"Madness is like gravity. All it takes is a little push.", "The Joker",
	"Seeing a murder on television... can help work off one's antagonisms. And if you haven't any antagonisms, the commercials will give you some.", "Alfred Hitchcock (1899 - 1980)",
	"The Heavens burned, the stars </br> cried out</br> And under the ashes of infinity,</br> Hope, scarred and bleeding,</br> breathed its last.", "Ulatempa Poetess</br>\"Elegy for the Commonwealth\"</br>CY 9823",
	"Any sufficiently advanced technology is indistinguishable from magic.", "Arthur C. Clarke (1917 - ), \"Profiles of The Future\", 1961 (Clarke's third law",
	"The only way to discover the limits of the possible is to go beyond them into the impossible.", "Arthur C. Clarke, \"Technology and the Future\" (Clarke's second law)",
	"When a distinguished but elderly scientist states that something is possible, he is almost certainly right. When he states that something is impossible, he is very probably wrong.", "Arthur C. Clarke, Clarke's first law",
	"Don't try to be a great man, just be a man. Let history make its own judgement.", "Zefram Cochrane, 2073",
	"I know not with what weapons World War III will be fought, but World War IV will be fought with sticks and stones.", "Albert Einstein",
	"The empires of the future are the empires of the mind.", "Sir Winston Churchill (1874 - 1965), Speech at Harvard University, September 6, 1943",
	"One, a robot may not injure a human being, or through inaction, allow a human being to come to harm;", "Isaac Asimov (1920 - 1992), First law of Robotics from I. Robot, 1950",
	"Two, a robot must obey the orders given it by human beings except where such orders would conflict with the First Law;", "Isaac Asimov (1920 - 1992), Second law of Robotics from I. Robot, 1950",
	"Three, a robot must protect its own existence as long as such protection does not conflict with the First or Second Laws.", "Isaac Asimov (1920 - 1992), Third law of Robotics from I. Robot, 1950",
	);
//Devides the total by 2 For the quote and author	
$totalqts = (count($allqts)/2);
$nmbr = Rand (0,($totalqts-1));
$nmbr = $nmbr*2;

//get the quote from the array
$quote = $allqts[$nmbr];
//Move from the quote to the author
$nmbr = $nmbr+1;
//Get the author from the array
$author = $allqts[$nmbr];

echo "<div style=\"border: 1px solid #000000; background-color:#FFFFCC; width:$width; margin-left:23em; padding:0;\">\n";
echo "<p><em><span style=\"color:$textcolor; font-size:$textsize;\">";
echo $quote."<br /></span></em>";
echo "<span style=\"margin-left:15px;margin-right:15px;\"><strong>-" . $author. "</strong></span></p>\n";
echo "</div>\n";

IF ($_SERVER['PHP_SELF'] == "/quotes.php") {
show_source("quotes.php");
} 
?>