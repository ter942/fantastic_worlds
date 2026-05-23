-- phpMyAdmin SQL Dump
-- version 2.11.7
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 16, 2009 at 01:50 PM
-- Server version: 5.0.51
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `fantastic`
--

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE IF NOT EXISTS `movies` (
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
  `MovieAspect` text collate utf8_unicode_ci NOT NULL,
  `MovieDistributor` text collate utf8_unicode_ci NOT NULL,
  `MovieEncoding` text collate utf8_unicode_ci NOT NULL,
  `MovieFormat` text collate utf8_unicode_ci NOT NULL,
  `MoviePresentation` text collate utf8_unicode_ci NOT NULL,
  `MovieRating` text collate utf8_unicode_ci NOT NULL,
  `MovieRegion` text collate utf8_unicode_ci NOT NULL,
  `MovieLan` text collate utf8_unicode_ci NOT NULL,
  `MovieAudio` text collate utf8_unicode_ci NOT NULL,
  `Update` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
  PRIMARY KEY  (`MovieID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=7 ;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`MovieID`, `MovieImg`, `MovieTitle`, `MovieYear`, `MovieDirector`, `MovieCast`, `MovieBlurb`, `MovieLength`, `MoviePrice`, `AspectID`, `DistributorID`, `EncodingID`, `FormatID`, `PresentationID`, `RatingID`, `RegionID`, `MovieAspect`, `MovieDistributor`, `MovieEncoding`, `MovieFormat`, `MoviePresentation`, `MovieRating`, `MovieRegion`, `MovieLan`, `MovieAudio`, `Update`) VALUES
(00001, '', 'Barbarella', '1968', '', 'Jane Fonda', 'The year is 40.000. Peacefully floating around in zero-gravity Barbarella (Jane Fonda) is suddenly interrupted by a call from the President of Earth. A young scientist, Durand-Durand, is threatening the ancient universal peace and Barbarella is the chosen one to find him and save the world!', '94', 999.99, 0, 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '', '', '', '2009-06-05 11:03:25'),
(00002, '<img alt="special offer" src="../resource/jpg/covers/daleksinvasionearth.jpg" />', 'Daleks'' Invasion Earth: 2150 A.D.', '1966', 'Gordon Flemyng', 'Peter Cushing, Bernard Cribbins, Ray Brooks, Andrew Keir, Roberta Tovey, Jill Curzon, Roger Avon, Geoffrey Cheshire, Keith Marsh, Philip Madoc, Steve Peters, Eddie Powell, Godfrey Quigley, Peter Reynolds, Bernard Spear', 'The time-travelling Dr. Who (Peter Cushing) is back, this time joining with a small band of human freedom fighters on a 22nd-century Earth to free the planet from the grasp of the Daleks.', '84', 14.98, 4, 1, 1, 2, 2, 1, 2, '2.35:1', 'Anchor Bay', 'NTSC', '16;9', 'Colour', 'Unrated', '1', 'English', 'Dolby Digital Mono', '2009-06-10 20:12:25'),
(00003, '<img alt="Dr Phibes" src="../resource/jpg/covers/drphibes.jpg" />', 'Dr. Phibes Rises Again', '1971', 'Robert Fuest', 'Vincent Price, Robert Quarry, Peter Jeffrey, Fiona Lewis, Hugh Griffith, John Cater, Gerald Sim, Lewis Fiander, John Thaw, Peter Cushing, Beryl Reid, Terry-Thomas, Keith Buckley, Valli Kemp, Milton Reid', 'This twin bill of horror classics stars the always creepy Vincent Price as the titular doctor -- a scientist and disfigured madman. In The Abominable Dr. Phibes, the maniacal sawbones uses the biblical plagues visited upon Egypt as a model for revenge against the surgeons he blames for his wife''s demise. In the equally tongue-in-cheek sequel, Phibes seeks to resurrect his beloved spouse and concocts insidious deaths for those who get in his way.', '', 24.83, 0, 0, 0, 0, 0, 0, 0, '1.85:1', 'MGM', 'NTSC', '16:9', 'Colour', 'M', '1', 'English, French, Spanish', 'Dolby Digital Mono', '2009-06-10 20:19:25'),
(00004, '<img alt="Planeta bur" src="../resource/jpg/covers/planetabur.jpg" />', 'Планета бурь (Planeta Bur'') (5750)', '1961', 'Pavel Klushantsev', 'Vladimir Yemelyanov, Georgi Zhyonov, Gennadi Vernov, Yuri Sarantsev, Georgi Tejkh, Kyunna Ignatova', 'Conceived in epic terms, this is the story of a band of courageous 21st century cosmonauts who land on the planet Venus. There they must contend with a seemingly endless supply of hideous reptilian monsters, each one more fearsome than the last.</p>\r\n<p>In 1965, producer/director Curtis Harrington, utilizing generous chunks of Planeta Bur'', fashioned his own extraterrestrial thriller, Voyage to the Prehistoric Planet. As an added bonus, he included several newly shot scenes with Basil Rathbone, who was simultaneously starring in Harrington''s Planet of Blood (1965).</p>\r\n\r\n<p>Purchasing the negative of Planeta Bur'' one year later, producer Roger Corman likewise excerpted all the highlights, then put his protege Peter Bogdanovich to work on a script that would blend the original Russian footage with a new narrative featuring English-speaking actors. The result, directed by Bogdanovich under the pseudonym Derek Thomas, was released in 1966 as Voyage to the Planet of the Prehistoric Women.', '78', 21.95, 0, 0, 0, 0, 0, 0, 0, '4:3', 'LFV', 'PAL', '4:3', 'Colour', 'Unrated', 'ALL', 'English, Russian (<span lang="ru" xml:lang="ru">Русский</span>)', 'Mono', '2009-06-13 22:36:11'),
(00005, '<img alt="special offer" src="../resource/jpg/covers/invasionsaucermen.jpg" />', 'Invasion of the Saucer Men (DVD0018)', '1957', 'Edward L. Cahn', 'Steven Terrell, Gloria Castillo, Frank Gorshin, Raymond Hatton, Lyn Osborn, Russ Bender, Douglas Henderson, Sam Buffington, Jason Johnson, Don Shelton, Scott Peters, Jan Englund, Kelly Thordsen, Bob Einer, Pat Lawler ', 'Goofy fun as aliens begine their invasion of earth in lovers lane and two teenage lovers are called upon to defend the earth from "little green men".', '69', 9.92, 0, 0, 0, 0, 0, 0, 0, '4:3', 'Zero', 'PAL', '4:3', 'Black &amp; white', 'PG', 'All', 'English', 'Dolby Digital Mono', '2009-06-12 11:13:49'),
(00006, '<img alt="Blood on Satans claw" src="../resource/jpg/covers/bloodsatansclaw.jpg" />\r\n', 'Blood on Satan''s Claw (ABD4241)', '1961', 'Piers Haggard', 'Patrick Wymark, Linda Hayden, Barry Andrews, Michele Dotrice, James Hayter, Anthony Ainley, Howard Goorney, Avice Landone, Charlotte Mitchell, Wendy Padbury, Tamara Ustinov, Simon Williams, Robin Davies ', 'This chilling tale takes place in 17th century England, where the discovery of furry remains, believed to be the Devil, sparks a barrage of evil un-doings in a small town. Soon after their discovery, the Devil''s remains disappear, hampering the investigation by the local Judge. But the evil forces that take over are frightening proof that the Devil may indeed be among the villagers. People start going mad and children, under the guidance of the sinister Angel Blake begin participating in unspeakable rituals in which the young and pure are sacrificed and mutilated. It is up to the Judge to exercise the demons that are destroying his village.', '92', 12.99, 0, 0, 0, 0, 0, 0, 0, '1.85:1', 'Anchor Bay', 'PAL', '16:9', 'Colour', 'R', '2', 'English', 'Dolby Digital Stereo', '2009-06-12 11:16:37');
