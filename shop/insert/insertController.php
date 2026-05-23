<?php
	require "../../includes/config.php";
	
	$conn = mysql_connect($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS);
	mysql_select_db($MYSQL_BASE);
	
	$title = 		$_GET['movieTitle'];
	$blurb=			$_GET['movieBlurb'];
	$image=			$_GET['movieImg'];
	$year=			$_GET['movieYear'];
	$length=		$_GET['movieLength'];
	$direct=		$_GET['movieDirector'];
	$cast=			$_GET['movieCast'];
	$rating= 		$_GET['MovieRating'];
	$region= 		$_GET['MovieRegion'];
	$aspect= 		$_GET['Aspect'];
	$presintation= 	$_GET['Presintation'];
	$format= 		$_GET['format'];
	$encodings= 	$_GET['Encodings'];
	$audio= 		$_GET['audio'];
	$dist= 			$_GET['Aspect'];
	$price=			$_GET['moviePrice'];
	$aka= 			$_GET['aka'];
	
	//echo "$title $blurb $image $rating";
	
	
	$getSql='SELECT *
	FROM `movies` 
	INNER JOIN ratings ON movies.RatingID = ratings.RatingID
	INNER JOIN regions ON movies.RegionID = regions.RegionID
	INNER JOIN aspects ON movies.AspectID = aspects.AspectID
	INNER JOIN presentations ON movies.presentationID = presentations.presentationID
	INNER JOIN formats ON movies.FormatID = formats.FormatID
	INNER JOIN encodings ON movies.EncodingID = encodings.EncodingID
	INNER JOIN audio ON movies.AudioID = audio.AudioID
	INNER JOIN distributors ON movies.DistributorID = distributors.StudioID
	INNER JOIN aka ON movies.AkaID = aka.ID';
	
	$setSql = "INSERT INTO movies (MovieImg, MovieTitle, MovieYear, MovieDirector, MovieCast, MovieBlurb, MovieLength, MoviePrice, AspectID, DistributorID, EncodingID, FormatID, PresentationID, RatingID, RegionID, AudioID, AkaID, LanguageID)
						   VALUES (\"$image\", 		\"$title\", 	\"$year", 		"$direct\",	  \"$cast,	$blurb\",		\"$length\",	\"$price\",		$aspect,	$dist,		$encodings, $format, $presintation,		$rating, $region, Audio,	01,		\"English\")";
	$akaSql ="INSERT INTO aka (`aka`.name, `aka`.content)
	VALUES ($title, $aka,)";
	//echo $setSql;
	if (!mysql_query($setSql, $conn))
	{
		die('set error: '.mysql_error());
	}
	if (!mysql_query($akaSql, $conn))
	{
		die('aka error: '.mysql_error());
	}
	echo "1 record added";
	
?>