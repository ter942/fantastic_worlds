
-- phpMyAdmin SQL Dump
-- version 2.11.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 25, 2011 at 09:43 PM
-- Server version: 5.0.81
-- PHP Version: 5.2.10

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

--
-- Database: `a1100834_fant`
--

-- --------------------------------------------------------

--
-- Table structure for table `aka`
--

CREATE TABLE `aka` (
  `ID` tinyint(3) unsigned zerofill NOT NULL auto_increment,
  `content` text collate utf8_unicode_ci NOT NULL,
  `name` text collate utf8_unicode_ci NOT NULL,
  `Update` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
  PRIMARY KEY  (`ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Also known as' AUTO_INCREMENT=7 ;

--
-- Dumping data for table `aka`
--

INSERT INTO `aka` VALUES(001, '<ul>\r\n		<li lang="en" xml:lang="en">... aka Daleks Invade Earth 2150 A.D. (USA: TV title) </li>\r\n\r\n		<li lang="fr" xml:lang="fr">... aka Daleks envahissent la terre, Les (France)</li>\r\n		<li lang="it" xml:lang="it">... aka Daleks il futuro tra un milione di anni (Italy)</li>\r\n		<li lang="el" xml:lang="el">... aka Daleks: Eisvoli sti Gi (Greece: reissue title)</li>\r\n		<li lang="en" xml:lang="en">... aka Dr. Who: Daleks Invasion Earth 2150 A.D. (USA: video title)</li>\r\n		<li lang="en" xml:lang="en">... aka Invasion Earth 2150 A.D.</li>\r\n		<li lang="pl" xml:lang="pl">... aka Inwazja Dalek?w na ziemie (Poland)</li>\r\n\r\n		<li lang="la" xml:lang="la">... aka Iptamenoi diskoi epitithentai, Oi (Greece)</li>\r\n		<li lang="el" xml:lang="el">... aka Marcianos invaden la Tierra, Los (Spain)</li>\r\n	</ul>\r\n', 'Daleks'' Invasion Earth: 2150 A.D.', '2009-06-12 08:52:58');
INSERT INTO `aka` VALUES(002, '<ul>\r\n	<li lang="pt" xml:lang="pt">... aka Abominável Dr. Phibes, O (Brazil)</li>\r\n	<li lang="es" xml:lang="es">... aka Abominable Doctor Phibes, L'' (Spain: Catalan title)</li> \r\n	<li lang="es" xml:lang="es">... aka Abominable Dr. Phibes, El (Spain)</li>\r\n	<li lang="fr" xml:lang="fr">... aka Abominable Dr. Phibes, L'' (France)</li>\r\n	<li lang="it" xml:lang="it">... aka Abominevole Dr. Phibes, L'' (Italy)</li>\r\n	<li lang="sv" xml:lang="sv">... aka Blodtörstige hämnaren, Den (Sweden)</li>\r\n	<li lang="en" xml:lang="en">... aka Dr. Phibes (USA: promotional title) </li>\r\n	<li lang="sv" xml:lang="sv">... aka Dr. Phibes - den fasansfulle (Sweden)</li>\r\n	<li lang="pl" xml:lang="pl">... aka Odrazajacy dr Phibes (Poland)</li>\r\n	<li lang="cs" xml:lang="cs">... aka Ohavny Dr. Phibes (Czechoslovakia)</li>\r\n	<li lang="el" xml:lang="el">... aka Satanikos doktor Phibes, O (Greece)</li>\r\n	<li lang="de" xml:lang="de">... aka Schreckenskabinett des Dr. Phibes, Das (West Germany)</li>\r\n	<li lang="en" xml:lang="en">... aka The Curse of Dr. Phibes</li>\r\n	<li lang="fi" xml:lang="fi">... aka Vampyyrin kosto (Finland)</li>\r\n</ul>', 'Abominable Dr. Phibes, The', '2009-06-12 09:03:01');
INSERT INTO `aka` VALUES(003, '	<ul>\r\n		<li>... aka Cosmonauts on Venus</li>\r\n		<li>... aka Planet of Storms </li>\r\n		<li>... aka Planet of Tempests </li>\r\n		<li>... aka Planeta Burg (USA: bootleg title) </li>\r\n		<li>... aka Storm Planet</li>\r\n\r\n	</ul>\r\n', 'Планета бурь (Planeta Bur'')', '2009-06-12 09:16:16');
INSERT INTO `aka` VALUES(004, '<ul>\r\n	<li>... aka In den Krallen des Hexenjägers (West Germany)</li>\r\n	<li>... aka Nuit des maléfices, La (France)</li>\r\n	<li>... aka Paholaisen nahka (Finland) </li>\r\n	<li>... aka Pelle di Satana, La (Italy)</li>\r\n	<li>... aka Satan''s Skin (UK: working title)</li> \r\n	<li>... aka Satans skinn (Sweden) </li>\r\n	<li>... aka The Devil''s Skin (UK: original script title)</li> \r\n	<li>... aka The Devil''s Touch (UK: working title)</li>\r\n</ul>', 'Blood on Satan''s Claw (ABD4241)', '2009-06-12 11:20:16');
INSERT INTO `aka` VALUES(005, '<ul>\r\n		<li>... aka Invasion of the Hell Creatures (UK: new title)</li>\r\n		<li>... aka Invasion of the Saucer-Men (USA: poster title)</li>\r\n	</ul>\r\n', 'Invasion of the Saucer Men', '2009-06-16 20:27:25');
INSERT INTO `aka` VALUES(006, '<ul>\r\n		<li lang="en" xml:lang="en">... Adventures of the Starkiller: Episode 1 - The Star Wars (USA) (working title)</li>\r\n		<li lang="en" xml:lang="en">La guerra de las estrellas (USA: Spanish title)</li>\r\n		<li lang="en" xml:lang="en">Star Wars IV: A New Hope (USA) (video box title)</li>\r\n		<li lang="en" xml:lang="en">Star Wars: Episode IV - A New Hope (USA) (reissue title (new title))</li>\r\n		<li lang="en" xml:lang="en">The Adventures of Luke Starkiller as Taken from the ''Journal of the Whills'': Saga I - Star Wars (USA) (working title)</li>\r\n		<li lang="en" xml:lang="en">The Star Wars (USA) (original script title)</li>\r\n		<li lang="en" xml:lang="en">The Star Wars: From the Adventures of Luke Starkiller (USA) (working title) </li>\r\n\r\n	</ul> \r\n', 'Star Wars IV: A New Hope', '2009-09-02 18:15:17');

-- --------------------------------------------------------

--
-- Table structure for table `aspects`
--

CREATE TABLE `aspects` (
  `AspectID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `AspectRatio` varchar(6) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`AspectID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of DVD aspect ratios' AUTO_INCREMENT=5 ;

--
-- Dumping data for table `aspects`
--

INSERT INTO `aspects` VALUES(01, '1:33.1');
INSERT INTO `aspects` VALUES(02, '1.77:1');
INSERT INTO `aspects` VALUES(03, '1.85:1');
INSERT INTO `aspects` VALUES(04, '2.35:1');

-- --------------------------------------------------------

--
-- Table structure for table `audio`
--

CREATE TABLE `audio` (
  `AudioID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `AudioChannels` varchar(6) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`AudioID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of audio formats' AUTO_INCREMENT=3 ;

--
-- Dumping data for table `audio`
--

INSERT INTO `audio` VALUES(01, 'Mono');
INSERT INTO `audio` VALUES(02, 'Stereo');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `ContactID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `Name` varchar(50) collate utf8_unicode_ci NOT NULL,
  `Subject` varchar(50) collate utf8_unicode_ci NOT NULL,
  `Email` varchar(70) collate utf8_unicode_ci NOT NULL,
  `Details` text collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`ContactID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Dumping data for table `contact`
--


-- --------------------------------------------------------

--
-- Table structure for table `distributors`
--

CREATE TABLE `distributors` (
  `StudioID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `StudioName` varchar(50) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`StudioID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of DVD distributors' AUTO_INCREMENT=12 ;

--
-- Dumping data for table `distributors`
--

INSERT INTO `distributors` VALUES(01, 'Anchor Bay');
INSERT INTO `distributors` VALUES(02, 'Fox');
INSERT INTO `distributors` VALUES(03, 'Legend Films');
INSERT INTO `distributors` VALUES(04, 'Lenfilm');
INSERT INTO `distributors` VALUES(05, '<acronym title="Metro-Goldwyn-Mayer">MGM</acronym>');
INSERT INTO `distributors` VALUES(06, 'Payless Entertainment');
INSERT INTO `distributors` VALUES(07, 'Sony Pictures');
INSERT INTO `distributors` VALUES(08, 'Universal');
INSERT INTO `distributors` VALUES(09, 'Warner <abbr title="Brothers">Bros</abbr>');
INSERT INTO `distributors` VALUES(10, 'Zero');
INSERT INTO `distributors` VALUES(11, 'LFV');

-- --------------------------------------------------------

--
-- Table structure for table `encodings`
--

CREATE TABLE `encodings` (
  `EncodingID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `EncodingAbbr` varchar(24) collate utf8_unicode_ci NOT NULL,
  `EncodingNote` text collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`EncodingID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of TV encoding standards' AUTO_INCREMENT=4 ;

--
-- Dumping data for table `encodings`
--

INSERT INTO `encodings` VALUES(01, '<acronym>NTSC</acronym>', 'National Television Standards Committee. The oldest existing standard, developed in the <acronym title="United States of America">U.S.A.</acronym> First used in 1954. Consists of 525 horizontal lines of display and 60 vertical lines. Sometimes irreverently referred to as ''Never Twice the Same Color''. Only one type exists, known as <acronym>NTSC M</acronym>.');
INSERT INTO `encodings` VALUES(02, '<acronym>SECAM</acronym>', '<span lang="fr" xml:lang="fr">S&#233;quentiel couleur &#224; m&#233;moire</span>, French for ''Sequential Colour with Memory''. Developed in France. First used in 1967. A 625 vertical line by 50 horizontal line display. Sometimes referred to by wags as ''Something Essentially Contrary to the American Method'' or ''SEcond Colour Always Magenta''. Different types use different video bandwidth and audio carrier specs.  Types B and D usually used for <acronym title="Very High Frequency">VHF</acronym>; types G, H, and K for <acronym title="Ultra High Frequency">UHF</acronym>; types I, N, M, K1 and L for both <acronym>VHF</acronym> &amp; <acronym>UHF</acronym>. Different types are generally not compatible.');
INSERT INTO `encodings` VALUES(03, '<acronym>PAL</acronym>', 'Phase Alternating Line. Developed by German engineer Walter Bruch and the German electronic corporation Telefunken. Walter Bruch patented his invention 1963 and the first commercial application of the PAL system was in August 1967.  Also a 625&times;50 line display and variant of NTSC. Proponents call it ''Perfection At Last''. Due to the cost of the enormous circuit complexity, critics often refer to it as ''Pay A Lot'', and engineering students may hear it introduced as ''Picture Always Lousy''. Different types use different video bandwidth and audio carrier specs. Common types are B, G and H; less common types include D, I, K, N and M.  The different types are generally not compatible.');

-- --------------------------------------------------------

--
-- Table structure for table `formats`
--

CREATE TABLE `formats` (
  `FormatID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `FormatRatio` varchar(4) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`FormatID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of TV transfer formats' AUTO_INCREMENT=3 ;

--
-- Dumping data for table `formats`
--

INSERT INTO `formats` VALUES(01, '4:3');
INSERT INTO `formats` VALUES(02, '16:9');

-- --------------------------------------------------------

--
-- Table structure for table `fw_cart`
--

CREATE TABLE `fw_cart` (
  `ID` tinyint(3) unsigned zerofill NOT NULL auto_increment,
  `name` text collate utf8_unicode_ci NOT NULL,
  `description` text collate utf8_unicode_ci NOT NULL,
  `cost` float(5,2) NOT NULL,
  PRIMARY KEY  (`ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=42 ;

--
-- Dumping data for table `fw_cart`
--


-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `LanguageID` char(2) collate utf8_unicode_ci NOT NULL default 'xx',
  `LanguageName` varchar(16) collate utf8_unicode_ci NOT NULL default 'Klingon',
  PRIMARY KEY  (`LanguageID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of languages and Alpha 2-Letter codes';

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` VALUES('ar', 'Arabic');
INSERT INTO `languages` VALUES('bg', 'Bulgarian');
INSERT INTO `languages` VALUES('cs', 'Czech');
INSERT INTO `languages` VALUES('da', 'Danish');
INSERT INTO `languages` VALUES('de', 'German');
INSERT INTO `languages` VALUES('el', 'Greek');
INSERT INTO `languages` VALUES('en', 'English');
INSERT INTO `languages` VALUES('es', 'Spanish');
INSERT INTO `languages` VALUES('fi', 'Finnish');
INSERT INTO `languages` VALUES('fr', 'French');
INSERT INTO `languages` VALUES('he', 'Hebrew');
INSERT INTO `languages` VALUES('hi', 'Hindi');
INSERT INTO `languages` VALUES('hu', 'Hungarian');
INSERT INTO `languages` VALUES('is', 'Icelandic');
INSERT INTO `languages` VALUES('it', 'Italian');
INSERT INTO `languages` VALUES('nl', 'Dutch');
INSERT INTO `languages` VALUES('no', 'Norwegian');
INSERT INTO `languages` VALUES('pl', 'Polish');
INSERT INTO `languages` VALUES('pt', 'Portuguese');
INSERT INTO `languages` VALUES('ro', 'Romanian');
INSERT INTO `languages` VALUES('ru', 'Russian');
INSERT INTO `languages` VALUES('se', 'Swedish');
INSERT INTO `languages` VALUES('tr', 'Turkish');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `MemberID` tinyint(4) unsigned zerofill NOT NULL auto_increment,
  `MemberName` varchar(60) collate utf8_unicode_ci NOT NULL,
  `MemberPriv` smallint(6) NOT NULL COMMENT '0 signifies normal 1 signifies admin',
  `MemberPass` varchar(32) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`MemberID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=4 ;

--
-- Dumping data for table `members`
--

INSERT INTO `members` VALUES(0001, 'tomreilly', 1, '5f4dcc3b5aa765d61d8327deb882cf99');
INSERT INTO `members` VALUES(0002, 'John Smith', 0, '9d1ce632ce21568d9dd2e41f5aa7a149');
INSERT INTO `members` VALUES(0003, 'tom', 0, '1a1dc91c907325c69271ddf0c944bc72');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `MovieID` smallint(5) unsigned zerofill NOT NULL auto_increment,
  `MovieImg` text collate utf8_unicode_ci NOT NULL,
  `MovieTitle` text collate utf8_unicode_ci NOT NULL,
  `MovieYear` char(4) collate utf8_unicode_ci NOT NULL,
  `MovieDirector` text collate utf8_unicode_ci NOT NULL,
  `MovieCast` text collate utf8_unicode_ci NOT NULL,
  `MovieBlurb` text collate utf8_unicode_ci NOT NULL,
  `MovieLength` varchar(4) collate utf8_unicode_ci NOT NULL,
  `MoviePrice` float(5,2) NOT NULL,
  `AspectID` tinyint(2) NOT NULL,
  `DistributorID` tinyint(2) NOT NULL,
  `EncodingID` tinyint(2) NOT NULL,
  `FormatID` tinyint(2) NOT NULL,
  `PresentationID` tinyint(2) NOT NULL,
  `RatingID` tinyint(2) NOT NULL,
  `RegionID` tinyint(2) NOT NULL,
  `AudioID` tinyint(2) NOT NULL,
  `AkaID` tinyint(3) unsigned zerofill NOT NULL,
  `LanguageID` tinyint(2) NOT NULL,
  `Update` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
  PRIMARY KEY  (`MovieID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=8 ;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` VALUES(00002, 'daleksinvasionearth.jpg', 'Daleks'' Invasion Earth: 2150 A.D.', '1966', 'Gordon Flemyng', 'Peter Cushing, Bernard Cribbins, Ray Brooks, Andrew Keir, Roberta Tovey, Jill Curzon, Roger Avon, Geoffrey Cheshire, Keith Marsh, Philip Madoc, Steve Peters, Eddie Powell, Godfrey Quigley, Peter Reynolds, Bernard Spear', 'The time-travelling Dr. Who (Peter Cushing) is back, this time joining with a small band of human freedom fighters on a 22nd-century Earth to free the planet from the grasp of the Daleks.', '84', 14.98, 4, 1, 1, 2, 2, 1, 2, 1, 001, 0, '2010-11-20 22:40:41');
INSERT INTO `movies` VALUES(00003, 'drphibes.jpg', 'Dr. Phibes Rises Again', '1971', 'Robert Fuest', 'Vincent Price, Robert Quarry, Peter Jeffrey, Fiona Lewis, Hugh Griffith, John Cater, Gerald Sim, Lewis Fiander, John Thaw, Peter Cushing, Beryl Reid, Terry-Thomas, Keith Buckley, Valli Kemp, Milton Reid', 'This twin bill of horror classics stars the always creepy Vincent Price as the titular doctor -- a scientist and disfigured madman. In The Abominable Dr. Phibes, the maniacal sawbones uses the biblical plagues visited upon Egypt as a model for revenge against the surgeons he blames for his wife''s demise. In the equally tongue-in-cheek sequel, Phibes seeks to resurrect his beloved spouse and concocts insidious deaths for those who get in his way.', '95', 24.83, 3, 5, 1, 2, 2, 4, 2, 1, 002, 0, '2010-11-20 22:40:41');
INSERT INTO `movies` VALUES(00004, 'planetabur.jpg', 'Планета бурь (Planeta Bur'') (5750)', '1961', 'Pavel Klushantsev', 'Vladimir Yemelyanov, Georgi Zhyonov, Gennadi Vernov, Yuri Sarantsev, Georgi Tejkh, Kyunna Ignatova', 'Conceived in epic terms, this is the story of a band of courageous 21st century cosmonauts who land on the planet Venus. There they must contend with a seemingly endless supply of hideous reptilian monsters, each one more fearsome than the last.</p>\r\n<p>In 1965, producer/director Curtis Harrington, utilizing generous chunks of Planeta Bur'', fashioned his own extraterrestrial thriller, Voyage to the Prehistoric Planet. As an added bonus, he included several newly shot scenes with Basil Rathbone, who was simultaneously starring in Harrington''s Planet of Blood (1965).</p>\r\n\r\n<p>Purchasing the negative of Planeta Bur'' one year later, producer Roger Corman likewise excerpted all the highlights, then put his protege Peter Bogdanovich to work on a script that would blend the original Russian footage with a new narrative featuring English-speaking actors. The result, directed by Bogdanovich under the pseudonym Derek Thomas, was released in 1966 as Voyage to the Planet of the Prehistoric Women.', '78', 21.95, 1, 11, 3, 1, 2, 1, 10, 1, 003, 0, '2010-11-20 22:40:41');
INSERT INTO `movies` VALUES(00005, 'invasionsaucermen.jpg', 'Invasion of the Saucer Men (DVD0018)', '1957', 'Edward L. Cahn', 'Steven Terrell, Gloria Castillo, Frank Gorshin, Raymond Hatton, Lyn Osborn, Russ Bender, Douglas Henderson, Sam Buffington, Jason Johnson, Don Shelton, Scott Peters, Jan Englund, Kelly Thordsen, Bob Einer, Pat Lawler ', 'Goofy fun as aliens begine their invasion of earth in lovers lane and two teenage lovers are called upon to defend the earth from "little green men".', '69', 9.92, 1, 10, 3, 1, 2, 3, 10, 1, 005, 0, '2010-11-20 22:40:41');
INSERT INTO `movies` VALUES(00006, 'bloodsatansclaw.jpg\r\n', 'Blood on Satan''s Claw (ABD4241)', '1961', 'Piers Haggard', 'Patrick Wymark, Linda Hayden, Barry Andrews, Michele Dotrice, James Hayter, Anthony Ainley, Howard Goorney, Avice Landone, Charlotte Mitchell, Wendy Padbury, Tamara Ustinov, Simon Williams, Robin Davies ', 'This chilling tale takes place in 17th century England, where the discovery of furry remains, believed to be the Devil, sparks a barrage of evil un-doings in a small town. Soon after their discovery, the Devil''s remains disappear, hampering the investigation by the local Judge. But the evil forces that take over are frightening proof that the Devil may indeed be among the villagers. People start going mad and children, under the guidance of the sinister Angel Blake begin participating in unspeakable rituals in which the young and pure are sacrificed and mutilated. It is up to the Judge to exercise the demons that are destroying his village.', '92', 12.99, 3, 1, 3, 2, 2, 6, 3, 2, 004, 0, '2010-11-20 22:40:41');
INSERT INTO `movies` VALUES(00007, 'starwars.jpg', 'Star Wars IV: A New Hope', '1977', 'George Lucas', 'Mark Hamill, Harrison Ford, Carrie Fisher, Peter Cushing, Alec Guinness, Anthony Daniels, Kenny Baker, Peter Mayhew, James Earl Jones.', 'Part IV in a George Lucas epic, Star Wars: A New Hope opens with a rebel ship being boarded by the tyrannical Darth Vader. The plot then follows the life of a simple farmboy, Luke Skywalker, as he and his newly met allies (Han Solo, Chewbacca, Ben Kenobi, C-3PO, R2-D2) attempt to rescue a rebel leader, Princess Leia, from the clutches of the Empire. The conclusion is culminated as the Rebels, including Skywalker and flying ace Wedge Antilles make an attack on the Empires most powerful and ominous weapon, the Death Star.', '121', 29.95, 3, 2, 3, 2, 2, 3, 5, 2, 006, 0, '2010-11-20 22:40:41');

-- --------------------------------------------------------

--
-- Table structure for table `presentations`
--

CREATE TABLE `presentations` (
  `PresentationID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `PresentationName` varchar(17) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`PresentationID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of DVD presentation styles' AUTO_INCREMENT=3 ;

--
-- Dumping data for table `presentations`
--

INSERT INTO `presentations` VALUES(01, 'Black &amp; White');
INSERT INTO `presentations` VALUES(02, 'Colour');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `RatingID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `RatingCode` varchar(5) collate utf8_unicode_ci NOT NULL,
  `RatingNote` text collate utf8_unicode_ci NOT NULL,
  `RatingImg` text collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`RatingID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of Australian movie ratings' AUTO_INCREMENT=9 ;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` VALUES(06, 'R18+', 'Restricted. <strong>This is a legally restricted category:</strong> persons under 18 may not buy, rent or exhibit these films. The content is high in impact.', 'R.jpg');
INSERT INTO `ratings` VALUES(05, 'MA15+', 'Not suitable for under-15s. The content is considered unsuitable for exhibition by persons under the age of 15. <strong>This is a legally restricted category:</strong> persons under 15 may only legally purchase or exhibit MA15+ rated content under the supervision of an adult guardian. The content is strong in impact.', 'MA.jpg');
INSERT INTO `ratings` VALUES(04, 'M', 'Recommended for mature audiences. These films and computer games contain material that requires a mature perspective. This classification was formerly known as M15+. There is no restriction on access. The content is moderate in impact.', 'M.jpg');
INSERT INTO `ratings` VALUES(03, 'PG', 'Parental guidance recommended. These films and computer games contain material that may confuse or upset younger viewers. The content is mild in impact.', 'PG.jpg');
INSERT INTO `ratings` VALUES(02, 'G', 'General Exhibition. These films are for general viewing. However, G does not necessarily designate a children&#39;s film or game as many of these productions contain content that would be of no interest to children. The content is very mild in impact.', 'G.jpg');
INSERT INTO `ratings` VALUES(01, 'E', 'Exempt from Classification. These films are granted permission to be sold without a specific classification. This classification is usually granted to (and not limited to) educational content such as documentaries, concerts, fitness programmes, educational software and non-violent sporting events.', 'E.png');
INSERT INTO `ratings` VALUES(07, 'X18+', 'Pornographic. <strong>This is a legally restricted category:</strong> persons under 18 may not exhibit, buy or rent films that have been issued this classification.', 'X.jpg');
INSERT INTO `ratings` VALUES(08, 'RC', 'Refused Classification. Films which are very high in impact and/or contain any type of violence in conjunction with real sexual intercourse are Refused Classification by the <acronym title="Office of Film and Literature Classification (Australia)">OFLC</acronym>.', '');

-- --------------------------------------------------------

--
-- Table structure for table `regions`
--

CREATE TABLE `regions` (
  `RegionID` tinyint(2) unsigned zerofill NOT NULL auto_increment,
  `RegionCode` varchar(3) collate utf8_unicode_ci NOT NULL,
  `RegionNotes` text collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`RegionID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Table of DVD region codes' AUTO_INCREMENT=11 ;

--
-- Dumping data for table `regions`
--

INSERT INTO `regions` VALUES(01, '0', 'Informal term meaning ''worldwide''. Region 0 is <em>not</em> an official setting; discs that bear the Region 0 symbol either have no flag set or have flags for Regions 1&#8211;6 set.');
INSERT INTO `regions` VALUES(02, '1', 'Canada, United States; <acronym title="United States">U.S.</acronym> territories; Bermuda.');
INSERT INTO `regions` VALUES(03, '2', 'Western and Central Europe; Western Asia; Egypt, Japan, South Africa, Swaziland; British overseas territories, French overseas territories.');
INSERT INTO `regions` VALUES(04, '3', 'Southeast Asia; South Korea; Non-mainland China (Hong Kong).');
INSERT INTO `regions` VALUES(05, '4', 'Oceania; Central and South America; Caribbean; Mexico.');
INSERT INTO `regions` VALUES(06, '5', 'Eastern Europe, Africa, Central and South Asia, Mongolia, North Korea. ');
INSERT INTO `regions` VALUES(07, '6', 'Mainland China.');
INSERT INTO `regions` VALUES(08, '7', 'Reserved for future use (found in use on protected screener copies of <acronym title="Motion Picture Association of America">MPAA</acronym>-related DVDs and ''media copies'' of pre-releases in Asia).');
INSERT INTO `regions` VALUES(09, '8', 'International venues such as aircraft, cruise ships, <abbr title="et cetera">etc.</abbr> ');
INSERT INTO `regions` VALUES(10, 'ALL', 'Region ALL discs have all eight flags set, allowing the disc to be played in any locale on any player.');
