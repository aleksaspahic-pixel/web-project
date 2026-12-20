-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 02:39 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `multiplex`
--

-- --------------------------------------------------------

--
-- Table structure for table `auditoriums`
--

CREATE TABLE `auditoriums` (
  `AuditoriumsID` int(10) UNSIGNED NOT NULL,
  `CinemasID` int(10) UNSIGNED NOT NULL,
  `Auditorium_No` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auditoriums`
--

INSERT INTO `auditoriums` (`AuditoriumsID`, `CinemasID`, `Auditorium_No`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 2, 1),
(6, 2, 2),
(7, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `cinemas`
--

CREATE TABLE `cinemas` (
  `CinemasID` int(10) UNSIGNED NOT NULL,
  `city` varchar(100) NOT NULL,
  `Address` varchar(200) NOT NULL,
  `Director` varchar(120) DEFAULT NULL,
  `Num_Of_Auditoriums` smallint(5) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cinemas`
--

INSERT INTO `cinemas` (`CinemasID`, `city`, `Address`, `Director`, `Num_Of_Auditoriums`) VALUES
(1, 'Los Angeles', 'Elm Street 47', 'Michael Afton', 4),
(2, 'New York', 'Hero Avenue 202', 'Fred White', 3);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `MoviesID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Producer` varchar(150) NOT NULL,
  `Actors` text DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Genre` varchar(100) NOT NULL,
  `Duration` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`MoviesID`, `Title`, `Producer`, `Actors`, `Description`, `Genre`, `Duration`) VALUES
(1, 'Dune Part Three', 'Denis Villeneuve', 'Timothée Chalamet, Rebecca Ferguson, Zendaya, Robert Pattinson, Anya Taylor-Joy, Javier Bardem, Florence Pugh, Jason Momoa, Josh Brolin', 'Denis Villeneuve\'s Dune: Part Three (2026) concludes the trilogy nearly two decades after Paul Atreides seizes the throne, following the brutal fallout of his imperial rule and a galaxy-spanning holy war. Haunted by visions of collapse and entangled in political conspiracies, Paul must confront old allies, new threats, and the true cost of power alongside Chani, Princess Irulan, and his family.', 'SF', 150),
(2, 'Avengers: Doomsday', 'Anthony Russo, Joe Russo', 'Robert Downey Jr., Pedro Pascal, Chris Hemsworth, Vanessa Kirby', 'Heroes from three different worlds must unite when they\'re thrust together to confront a catastrophic danger that could destroy everything they know.', 'SF', 150),
(3, 'The Hunger Games: Sunrise on the Reaping', 'Francis Lawrence', 'Joseph Zada, Whitney Peak, Elle Fanning, Jesse Plemons, Jennifer Lawrence', 'Revisit the world of Panem 24 years before the events of The Hunger Games, starting on the morning of the reaping of the 50th Hunger Games, also known as the Second Quarter Quell.', 'Action', 158),
(4, 'The Cat in the Hat', 'Alessandro Carloni, Erica Rivinoja', 'Synchronized', 'Meet the Cat in the Hat you don\'t know. In the wonderfully whimsical tradition of Dr. Seuss, \"The Cat in the Hat,\" voiced by Bill Hader, comes to the big screen in his animated theatrical feature film debut, an all-new, epic adventure where mischief, magic and mayhem reign supreme.', 'Animated', 107),
(5, 'Project Hail Mary', 'Phil Lord, Christopher Miller', 'Ryan Gosling, Sandra Hüller, James Ortiz', 'Middle school science teacher Ryland Grace (Ryan Gosling) wakes up on a spaceship light-years from home with no recollection of who he is or how he got there. As his memory returns, he begins to uncover his mission: to solve the riddle of the mysterious substance that is causing the sun to die out. He must call on his scientific knowledge and unorthodox ideas to save everything on Earth from extinction... but an unexpected friendship means he may not have to do it alone.', 'SF', 156),
(6, 'I Play Rocky', 'Peter Farrelly', 'Anthony Ippolito, AnnaSophia Robb, Toby Kebbell, P.J. Byrne', 'The film is an electrifying true story about an unknown actor with an unshakable belief that he wasn\'t just meant to write Rocky--he was meant to be Rocky Balboa. Told \"no\" at every turn, Sylvester Stallone bets everything on himself, holding the line on playing the lead against seemingly impossible odds. The result is the ultimate underdog story behind the ultimate underdog movie.', 'Biography', 128),
(7, 'Animal Farm', 'Andy Serkis', 'Synchronized', 'A satirical fable following an animal revolution as pigs seize power and the farm descends into a ruthless dictatorship-fulfilling Orwell\'s warning about the dangers of communism.', 'Animated', 95),
(8, 'Spider-Man: Brand New Day', 'Destin Daniel Cretton', 'Tom Holland, Zendaya, Mark Ruffalo', 'Four years have passed since the events of No Way Home, and Peter is now an adult living entirely alone, having voluntarily erased himself from the lives and memories of those he loves. Crime-fighting in a New York that no longer knows his name, he\'s devoted himself entirely to protecting his city - a full-time Spider-Man - but as the demands on him intensify, the pressure sparks a surprising physical evolution that threatens his existence, even as a strange new pattern of crimes gives rise to one of the most powerful threats he has ever faced.', 'Action', 145),
(13, 'The Matrix', 'Lana Wachowski, Lilly Wachowski', 'Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss', 'Thomas A. Anderson is a man living two lives. By day he is an average computer programmer and by night a hacker known as Neo. Neo has always questioned his reality, but the truth is far beyond his imagination. Neo finds himself targeted by the police when he is contacted by Morpheus, a legendary computer hacker branded a terrorist by the government. As a rebel against the machines, Neo must confront the agents: super-powerful computer programs devoted to stopping Neo and the entire human rebellion.', 'Action, Sci-Fi', 136),
(14, 'Inception', 'Christopher Nolan', 'Leonardo DiCaprio, Joseph Gordon-Levitt, Elliot Page', 'Dom Cobb is a skilled thief, the absolute best in the dangerous art of extraction, stealing valuable secrets from deep within the subconscious during the dream state, when the mind is at its most vulnerable. Cobb\'s rare ability has made him a coveted player in this treacherous new world of corporate espionage, but it has also made him an international fugitive and cost him everything he has ever loved. Now Cobb is being offered a chance at redemption. One last job could give him his life back but only if he can accomplish the impossible, inception. Instead of the perfect heist, Cobb and his team of specialists have to pull off the reverse: their task is not to steal an idea, but to plant one. If they succeed, it could be the perfect crime. But no amount of careful planning or expertise can prepare the team for the dangerous enemy that seems to predict their every move. An enemy that only Cobb could have seen coming.', 'Adventure, Sci-Fi, Thriller', 148);

-- --------------------------------------------------------

--
-- Table structure for table `screenings`
--

CREATE TABLE `screenings` (
  `ScreeningsID` int(10) UNSIGNED NOT NULL,
  `AuditoriumsID` int(10) UNSIGNED NOT NULL,
  `MoviesID` int(10) UNSIGNED NOT NULL,
  `Projection_Date` date NOT NULL,
  `Start_time` datetime NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `screenings`
--

INSERT INTO `screenings` (`ScreeningsID`, `AuditoriumsID`, `MoviesID`, `Projection_Date`, `Start_time`, `price`) VALUES
(1, 1, 1, '2027-01-10', '2027-01-10 13:00:00', 10.00),
(2, 1, 2, '2027-01-10', '2027-01-10 16:30:00', 10.00),
(3, 2, 3, '2027-01-10', '2027-01-10 14:00:00', 9.00),
(4, 2, 4, '2027-01-10', '2027-01-10 17:30:00', 8.00),
(5, 3, 5, '2027-01-11', '2027-01-11 13:30:00', 10.00),
(6, 4, 6, '2027-01-11', '2027-01-11 16:00:00', 9.00),
(7, 5, 7, '2027-01-11', '2027-01-11 18:00:00', 8.00),
(8, 6, 8, '2027-01-12', '2027-01-12 15:00:00', 10.00),
(9, 7, 1, '2027-01-12', '2027-01-12 19:00:00', 10.00),
(10, 5, 2, '2027-01-13', '2027-01-13 20:00:00', 10.00),
(12, 5, 14, '2027-01-20', '2027-01-20 18:00:00', 7.00),
(13, 2, 1, '2027-01-10', '2027-01-10 06:30:00', 8.00);

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `SeatsID` int(10) UNSIGNED NOT NULL,
  `AuditoriumsID` int(10) UNSIGNED NOT NULL,
  `Row_No` varchar(10) NOT NULL,
  `Seat_Num` smallint(5) UNSIGNED NOT NULL,
  `Is_Premium` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`SeatsID`, `AuditoriumsID`, `Row_No`, `Seat_Num`, `Is_Premium`) VALUES
(1, 1, 'A', 1, 0),
(2, 1, 'A', 2, 0),
(3, 1, 'A', 3, 0),
(4, 1, 'A', 4, 0),
(5, 1, 'A', 5, 0),
(6, 1, 'A', 6, 0),
(7, 1, 'A', 7, 0),
(8, 1, 'A', 8, 0),
(9, 1, 'A', 9, 0),
(10, 1, 'A', 10, 0),
(11, 1, 'B', 1, 0),
(12, 1, 'B', 2, 0),
(13, 1, 'B', 3, 0),
(14, 1, 'B', 4, 0),
(15, 1, 'B', 5, 0),
(16, 1, 'B', 6, 0),
(17, 1, 'B', 7, 0),
(18, 1, 'B', 8, 0),
(19, 1, 'B', 9, 0),
(20, 1, 'B', 10, 0),
(21, 1, 'C', 1, 0),
(22, 1, 'C', 2, 0),
(23, 1, 'C', 3, 0),
(24, 1, 'C', 4, 0),
(25, 1, 'C', 5, 0),
(26, 1, 'C', 6, 0),
(27, 1, 'C', 7, 0),
(28, 1, 'C', 8, 0),
(29, 1, 'C', 9, 0),
(30, 1, 'C', 10, 0),
(31, 1, 'D', 1, 0),
(32, 1, 'D', 2, 0),
(33, 1, 'D', 3, 0),
(34, 1, 'D', 4, 1),
(35, 1, 'D', 5, 1),
(36, 1, 'D', 6, 1),
(37, 1, 'D', 7, 1),
(38, 1, 'D', 8, 0),
(39, 1, 'D', 9, 0),
(40, 1, 'D', 10, 0),
(41, 2, 'A', 1, 0),
(42, 2, 'A', 2, 0),
(43, 2, 'A', 3, 0),
(44, 2, 'A', 4, 0),
(45, 2, 'A', 5, 0),
(46, 2, 'A', 6, 0),
(47, 2, 'A', 7, 0),
(48, 2, 'A', 8, 0),
(49, 2, 'A', 9, 0),
(50, 2, 'A', 10, 0),
(51, 2, 'B', 1, 0),
(52, 2, 'B', 2, 0),
(53, 2, 'B', 3, 0),
(54, 2, 'B', 4, 0),
(55, 2, 'B', 5, 0),
(56, 2, 'B', 6, 0),
(57, 2, 'B', 7, 0),
(58, 2, 'B', 8, 0),
(59, 2, 'B', 9, 0),
(60, 2, 'B', 10, 0),
(61, 2, 'C', 1, 0),
(62, 2, 'C', 2, 0),
(63, 2, 'C', 3, 0),
(64, 2, 'C', 4, 0),
(65, 2, 'C', 5, 0),
(66, 2, 'C', 6, 0),
(67, 2, 'C', 7, 0),
(68, 2, 'C', 8, 0),
(69, 2, 'C', 9, 0),
(70, 2, 'C', 10, 0),
(71, 2, 'D', 1, 0),
(72, 2, 'D', 2, 0),
(73, 2, 'D', 3, 0),
(74, 2, 'D', 4, 1),
(75, 2, 'D', 5, 1),
(76, 2, 'D', 6, 1),
(77, 2, 'D', 7, 1),
(78, 2, 'D', 8, 0),
(79, 2, 'D', 9, 0),
(80, 2, 'D', 10, 0),
(81, 3, 'A', 1, 0),
(82, 3, 'A', 2, 0),
(83, 3, 'A', 3, 0),
(84, 3, 'A', 4, 0),
(85, 3, 'A', 5, 0),
(86, 3, 'A', 6, 0),
(87, 3, 'A', 7, 0),
(88, 3, 'A', 8, 0),
(89, 3, 'A', 9, 0),
(90, 3, 'A', 10, 0),
(91, 3, 'B', 1, 0),
(92, 3, 'B', 2, 0),
(93, 3, 'B', 3, 0),
(94, 3, 'B', 4, 0),
(95, 3, 'B', 5, 0),
(96, 3, 'B', 6, 0),
(97, 3, 'B', 7, 0),
(98, 3, 'B', 8, 0),
(99, 3, 'B', 9, 0),
(100, 3, 'B', 10, 0),
(101, 3, 'C', 1, 0),
(102, 3, 'C', 2, 0),
(103, 3, 'C', 3, 0),
(104, 3, 'C', 4, 0),
(105, 3, 'C', 5, 0),
(106, 3, 'C', 6, 0),
(107, 3, 'C', 7, 0),
(108, 3, 'C', 8, 0),
(109, 3, 'C', 9, 0),
(110, 3, 'C', 10, 0),
(111, 3, 'D', 1, 0),
(112, 3, 'D', 2, 0),
(113, 3, 'D', 3, 0),
(114, 3, 'D', 4, 1),
(115, 3, 'D', 5, 1),
(116, 3, 'D', 6, 1),
(117, 3, 'D', 7, 1),
(118, 3, 'D', 8, 0),
(119, 3, 'D', 9, 0),
(120, 3, 'D', 10, 0),
(121, 4, 'A', 1, 0),
(122, 4, 'A', 2, 0),
(123, 4, 'A', 3, 0),
(124, 4, 'A', 4, 0),
(125, 4, 'A', 5, 0),
(126, 4, 'A', 6, 0),
(127, 4, 'A', 7, 0),
(128, 4, 'A', 8, 0),
(129, 4, 'A', 9, 0),
(130, 4, 'A', 10, 0),
(131, 4, 'B', 1, 0),
(132, 4, 'B', 2, 0),
(133, 4, 'B', 3, 0),
(134, 4, 'B', 4, 0),
(135, 4, 'B', 5, 0),
(136, 4, 'B', 6, 0),
(137, 4, 'B', 7, 0),
(138, 4, 'B', 8, 0),
(139, 4, 'B', 9, 0),
(140, 4, 'B', 10, 0),
(141, 4, 'C', 1, 0),
(142, 4, 'C', 2, 0),
(143, 4, 'C', 3, 0),
(144, 4, 'C', 4, 0),
(145, 4, 'C', 5, 0),
(146, 4, 'C', 6, 0),
(147, 4, 'C', 7, 0),
(148, 4, 'C', 8, 0),
(149, 4, 'C', 9, 0),
(150, 4, 'C', 10, 0),
(151, 4, 'D', 1, 0),
(152, 4, 'D', 2, 0),
(153, 4, 'D', 3, 0),
(154, 4, 'D', 4, 1),
(155, 4, 'D', 5, 1),
(156, 4, 'D', 6, 1),
(157, 4, 'D', 7, 1),
(158, 4, 'D', 8, 0),
(159, 4, 'D', 9, 0),
(160, 4, 'D', 10, 0),
(161, 5, 'A', 1, 0),
(162, 5, 'A', 2, 0),
(163, 5, 'A', 3, 0),
(164, 5, 'A', 4, 0),
(165, 5, 'A', 5, 0),
(166, 5, 'A', 6, 0),
(167, 5, 'A', 7, 0),
(168, 5, 'A', 8, 0),
(169, 5, 'A', 9, 0),
(170, 5, 'A', 10, 0),
(171, 5, 'B', 1, 0),
(172, 5, 'B', 2, 0),
(173, 5, 'B', 3, 0),
(174, 5, 'B', 4, 0),
(175, 5, 'B', 5, 0),
(176, 5, 'B', 6, 0),
(177, 5, 'B', 7, 0),
(178, 5, 'B', 8, 0),
(179, 5, 'B', 9, 0),
(180, 5, 'B', 10, 0),
(181, 5, 'C', 1, 0),
(182, 5, 'C', 2, 0),
(183, 5, 'C', 3, 0),
(184, 5, 'C', 4, 0),
(185, 5, 'C', 5, 0),
(186, 5, 'C', 6, 0),
(187, 5, 'C', 7, 0),
(188, 5, 'C', 8, 0),
(189, 5, 'C', 9, 0),
(190, 5, 'C', 10, 0),
(191, 5, 'D', 1, 0),
(192, 5, 'D', 2, 0),
(193, 5, 'D', 3, 0),
(194, 5, 'D', 4, 1),
(195, 5, 'D', 5, 1),
(196, 5, 'D', 6, 1),
(197, 5, 'D', 7, 1),
(198, 5, 'D', 8, 0),
(199, 5, 'D', 9, 0),
(200, 5, 'D', 10, 0),
(201, 6, 'A', 1, 0),
(202, 6, 'A', 2, 0),
(203, 6, 'A', 3, 0),
(204, 6, 'A', 4, 0),
(205, 6, 'A', 5, 0),
(206, 6, 'A', 6, 0),
(207, 6, 'A', 7, 0),
(208, 6, 'A', 8, 0),
(209, 6, 'A', 9, 0),
(210, 6, 'A', 10, 0),
(211, 6, 'B', 1, 0),
(212, 6, 'B', 2, 0),
(213, 6, 'B', 3, 0),
(214, 6, 'B', 4, 0),
(215, 6, 'B', 5, 0),
(216, 6, 'B', 6, 0),
(217, 6, 'B', 7, 0),
(218, 6, 'B', 8, 0),
(219, 6, 'B', 9, 0),
(220, 6, 'B', 10, 0),
(221, 6, 'C', 1, 0),
(222, 6, 'C', 2, 0),
(223, 6, 'C', 3, 0),
(224, 6, 'C', 4, 0),
(225, 6, 'C', 5, 0),
(226, 6, 'C', 6, 0),
(227, 6, 'C', 7, 0),
(228, 6, 'C', 8, 0),
(229, 6, 'C', 9, 0),
(230, 6, 'C', 10, 0),
(231, 6, 'D', 1, 0),
(232, 6, 'D', 2, 0),
(233, 6, 'D', 3, 0),
(234, 6, 'D', 4, 1),
(235, 6, 'D', 5, 1),
(236, 6, 'D', 6, 1),
(237, 6, 'D', 7, 1),
(238, 6, 'D', 8, 0),
(239, 6, 'D', 9, 0),
(240, 6, 'D', 10, 0),
(241, 7, 'A', 1, 0),
(242, 7, 'A', 2, 0),
(243, 7, 'A', 3, 0),
(244, 7, 'A', 4, 0),
(245, 7, 'A', 5, 0),
(246, 7, 'A', 6, 0),
(247, 7, 'A', 7, 0),
(248, 7, 'A', 8, 0),
(249, 7, 'A', 9, 0),
(250, 7, 'A', 10, 0),
(251, 7, 'B', 1, 0),
(252, 7, 'B', 2, 0),
(253, 7, 'B', 3, 0),
(254, 7, 'B', 4, 0),
(255, 7, 'B', 5, 0),
(256, 7, 'B', 6, 0),
(257, 7, 'B', 7, 0),
(258, 7, 'B', 8, 0),
(259, 7, 'B', 9, 0),
(260, 7, 'B', 10, 0),
(261, 7, 'C', 1, 0),
(262, 7, 'C', 2, 0),
(263, 7, 'C', 3, 0),
(264, 7, 'C', 4, 0),
(265, 7, 'C', 5, 0),
(266, 7, 'C', 6, 0),
(267, 7, 'C', 7, 0),
(268, 7, 'C', 8, 0),
(269, 7, 'C', 9, 0),
(270, 7, 'C', 10, 0),
(271, 7, 'D', 1, 0),
(272, 7, 'D', 2, 0),
(273, 7, 'D', 3, 0),
(274, 7, 'D', 4, 1),
(275, 7, 'D', 5, 1),
(276, 7, 'D', 6, 1),
(277, 7, 'D', 7, 1),
(278, 7, 'D', 8, 0),
(279, 7, 'D', 9, 0),
(280, 7, 'D', 10, 0),
(283, 1, 'E', 1, 0),
(284, 1, 'F', 1, 0),
(285, 2, 'E', 1, 0),
(286, 2, 'F', 1, 0),
(287, 3, 'E', 1, 0),
(288, 3, 'F', 1, 0),
(289, 4, 'E', 1, 0),
(290, 4, 'F', 1, 0),
(291, 5, 'E', 1, 0),
(292, 5, 'F', 1, 0),
(293, 6, 'E', 1, 0),
(294, 6, 'F', 1, 0),
(295, 7, 'E', 1, 0),
(296, 7, 'F', 1, 0),
(297, 1, 'E', 2, 0),
(298, 1, 'F', 2, 0),
(299, 2, 'E', 2, 0),
(300, 2, 'F', 2, 0),
(301, 3, 'E', 2, 0),
(302, 3, 'F', 2, 0),
(303, 4, 'E', 2, 0),
(304, 4, 'F', 2, 0),
(305, 5, 'E', 2, 0),
(306, 5, 'F', 2, 0),
(307, 6, 'E', 2, 0),
(308, 6, 'F', 2, 0),
(309, 7, 'E', 2, 0),
(310, 7, 'F', 2, 0),
(311, 1, 'E', 3, 0),
(312, 1, 'F', 3, 0),
(313, 2, 'E', 3, 0),
(314, 2, 'F', 3, 0),
(315, 3, 'E', 3, 0),
(316, 3, 'F', 3, 0),
(317, 4, 'E', 3, 0),
(318, 4, 'F', 3, 0),
(319, 5, 'E', 3, 0),
(320, 5, 'F', 3, 0),
(321, 6, 'E', 3, 0),
(322, 6, 'F', 3, 0),
(323, 7, 'E', 3, 0),
(324, 7, 'F', 3, 0),
(325, 1, 'E', 4, 1),
(326, 1, 'F', 4, 0),
(327, 2, 'E', 4, 1),
(328, 2, 'F', 4, 0),
(329, 3, 'E', 4, 1),
(330, 3, 'F', 4, 0),
(331, 4, 'E', 4, 1),
(332, 4, 'F', 4, 0),
(333, 5, 'E', 4, 1),
(334, 5, 'F', 4, 0),
(335, 6, 'E', 4, 1),
(336, 6, 'F', 4, 0),
(337, 7, 'E', 4, 1),
(338, 7, 'F', 4, 0),
(339, 1, 'E', 5, 1),
(340, 1, 'F', 5, 0),
(341, 2, 'E', 5, 1),
(342, 2, 'F', 5, 0),
(343, 3, 'E', 5, 1),
(344, 3, 'F', 5, 0),
(345, 4, 'E', 5, 1),
(346, 4, 'F', 5, 0),
(347, 5, 'E', 5, 1),
(348, 5, 'F', 5, 0),
(349, 6, 'E', 5, 1),
(350, 6, 'F', 5, 0),
(351, 7, 'E', 5, 1),
(352, 7, 'F', 5, 0),
(353, 1, 'E', 6, 1),
(354, 1, 'F', 6, 0),
(355, 2, 'E', 6, 1),
(356, 2, 'F', 6, 0),
(357, 3, 'E', 6, 1),
(358, 3, 'F', 6, 0),
(359, 4, 'E', 6, 1),
(360, 4, 'F', 6, 0),
(361, 5, 'E', 6, 1),
(362, 5, 'F', 6, 0),
(363, 6, 'E', 6, 1),
(364, 6, 'F', 6, 0),
(365, 7, 'E', 6, 1),
(366, 7, 'F', 6, 0),
(367, 1, 'E', 7, 1),
(368, 1, 'F', 7, 0),
(369, 2, 'E', 7, 1),
(370, 2, 'F', 7, 0),
(371, 3, 'E', 7, 1),
(372, 3, 'F', 7, 0),
(373, 4, 'E', 7, 1),
(374, 4, 'F', 7, 0),
(375, 5, 'E', 7, 1),
(376, 5, 'F', 7, 0),
(377, 6, 'E', 7, 1),
(378, 6, 'F', 7, 0),
(379, 7, 'E', 7, 1),
(380, 7, 'F', 7, 0),
(381, 1, 'E', 8, 0),
(382, 1, 'F', 8, 0),
(383, 2, 'E', 8, 0),
(384, 2, 'F', 8, 0),
(385, 3, 'E', 8, 0),
(386, 3, 'F', 8, 0),
(387, 4, 'E', 8, 0),
(388, 4, 'F', 8, 0),
(389, 5, 'E', 8, 0),
(390, 5, 'F', 8, 0),
(391, 6, 'E', 8, 0),
(392, 6, 'F', 8, 0),
(393, 7, 'E', 8, 0),
(394, 7, 'F', 8, 0),
(395, 1, 'E', 9, 0),
(396, 1, 'F', 9, 0),
(397, 2, 'E', 9, 0),
(398, 2, 'F', 9, 0),
(399, 3, 'E', 9, 0),
(400, 3, 'F', 9, 0),
(401, 4, 'E', 9, 0),
(402, 4, 'F', 9, 0),
(403, 5, 'E', 9, 0),
(404, 5, 'F', 9, 0),
(405, 6, 'E', 9, 0),
(406, 6, 'F', 9, 0),
(407, 7, 'E', 9, 0),
(408, 7, 'F', 9, 0),
(409, 1, 'E', 10, 0),
(410, 1, 'F', 10, 0),
(411, 2, 'E', 10, 0),
(412, 2, 'F', 10, 0),
(413, 3, 'E', 10, 0),
(414, 3, 'F', 10, 0),
(415, 4, 'E', 10, 0),
(416, 4, 'F', 10, 0),
(417, 5, 'E', 10, 0),
(418, 5, 'F', 10, 0),
(419, 6, 'E', 10, 0),
(420, 6, 'F', 10, 0),
(421, 7, 'E', 10, 0),
(422, 7, 'F', 10, 0);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int(10) UNSIGNED NOT NULL,
  `CinemasID` int(10) UNSIGNED NOT NULL,
  `Name` varchar(80) NOT NULL,
  `Surname` varchar(80) NOT NULL,
  `Job_Title` varchar(80) NOT NULL,
  `Username` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  `E_mail` varchar(150) NOT NULL,
  `Phone` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `CinemasID`, `Name`, `Surname`, `Job_Title`, `Username`, `password`, `E_mail`, `Phone`) VALUES
(1, 1, 'Sarah', 'Jenkins', 'Manager', 'sjenkins', '$2y$12$Y2ie2s0kVo9Wy4PevjYbaOfQRlTxYxJzHo7wyMtMLNLosRN..50Zq', 'sarah.jenkins@cinema.com', '(212) 555-0148'),
(2, 1, 'Marcus', 'Vance', 'Projectionist', 'mvance', '$2y$12$KAKNGnB92ujoW594mEtQIOHhR7FfgWRazLBHQBkAFIb3RjI.2ab6a', 'marcus.vance@cinema.com', '(310) 555-0192'),
(3, 1, 'Elena', 'Rostova', 'Ticket Agent', 'erostova', '$2y$12$khMOP.RuRuUC.AZbmx/YMuj04UQwFcNmPRPmzj8xJGrHZ8kbgkWze', 'elena.rostova@cinema.com', '(512) 555-0175'),
(4, 1, 'David', 'Chen', 'Maintenance Tech', 'dchen', '$2y$12$6.Zfn/4BPjJSZ0HV7ZsHUesPxm/KVBa3NT.pSlbUQXShL9l07Q8fW', 'david.chen@cinema.com', '(415) 555-0114'),
(5, 2, 'Maya', 'Patel', 'Manager', 'mpatel', '$2y$12$.HBpHTZSG2deYP6d6NWQUeo0azfSHQiP3cmpTiyQrzspVOz0fkYKG', 'maya.patel@cinema.com', '(312) 555-0163'),
(6, 2, 'Liam', 'OConnor', 'Projectionist', 'loconnor', '$2y$12$kpE/Q5vzLPH4f5RqH3lo6eowrGFPdfTT7rdtLu.s1VpOkkQGL7fxy', 'liam.oconnor@cinema.com', '(617) 555-0189'),
(7, 2, 'Chloe', 'Bennett', 'Ticket Agent', 'cbennett', '$2y$12$WtirrM.CUxzFhx0JzL53JuSuwsxjeZ3vXshNVUQ0M0iBbrtMsfYQW', 'chloe.bennett@cinema.com', '(206) 555-0127'),
(8, 2, 'Noah', 'Brooks', 'Maintenance Tech', 'nbrooks', '$2y$12$d86f1ur3EgyagnPVRRb3VONpW5PZ9BhtR/XwiQlsF.jRv9XOHzfya', 'noah.brooks@cinema.com', '(305) 555-0151'),
(9, 1, 'Lucas', 'Martinez', 'Ticket Agent', 'lmartinez', '$2y$12$eryxM2QRo1xILcL75NWk5eDJ8xQNEbMSh9UtqHW/SC30nJCZjNuDO', 'lucas.martinez@cinema.com', '(702) 555-0136'),
(10, 2, 'Zoe', 'Kim', 'Ticket Agent', 'zkim', '$2y$12$13J9WhxEN4sf6p9lvnub9uq3N7W.zSO.3ME8nzvV65nD.9zGAAtYq', 'zoe.kim@cinema.com', '(404) 555-0182');

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `TicketID` int(10) UNSIGNED NOT NULL,
  `ScreeningsID` int(10) UNSIGNED NOT NULL,
  `UsersID` int(10) UNSIGNED NOT NULL,
  `Username` varchar(60) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Projection_Time` datetime NOT NULL,
  `Row_Num` varchar(10) NOT NULL,
  `Seat_Num` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket`
--

INSERT INTO `ticket` (`TicketID`, `ScreeningsID`, `UsersID`, `Username`, `Title`, `Price`, `Projection_Time`, `Row_Num`, `Seat_Num`) VALUES
(1, 1, 1, 'Blackjack', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'A', 1),
(2, 1, 2, 'RubberDuck2', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'A', 2),
(3, 3, 3, 'VanillaIce', 'The Hunger Games: Sunrise on the Reaping', 9.00, '2027-01-10 14:00:00', 'B', 4),
(5, 1, 4, 'multiplex_test_01', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'B', 5),
(7, 1, 7, '	multiplex_frontend_test', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'C', 10),
(8, 10, 8, 'ISpahic123', 'Avengers: Doomsday', 10.00, '2027-01-13 20:00:00', 'A', 1),
(9, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'A', 5),
(10, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'A', 6),
(11, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'C', 5),
(12, 4, 8, 'ISpahic123', 'The Cat in the Hat', 8.00, '2027-01-10 17:30:00', 'A', 5),
(13, 2, 8, 'ISpahic123', 'Avengers: Doomsday', 10.00, '2027-01-10 16:30:00', 'A', 4),
(14, 2, 8, 'ISpahic123', 'Avengers: Doomsday', 10.00, '2027-01-10 16:30:00', 'B', 4),
(15, 2, 8, 'ISpahic123', 'Avengers: Doomsday', 10.00, '2027-01-10 16:30:00', 'B', 5),
(16, 2, 8, 'ISpahic123', 'Avengers: Doomsday', 10.00, '2027-01-10 16:30:00', 'B', 6),
(17, 2, 8, 'ISpahic123', 'Avengers: Doomsday', 10.00, '2027-01-10 16:30:00', 'B', 7),
(18, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 5),
(19, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 6),
(20, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 7),
(21, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 8),
(22, 1, 8, 'ISpahic123', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 9),
(24, 1, 4, 'multiplex_test_01', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 2),
(25, 1, 4, 'multiplex_test_01', 'Dune Part Three', 10.00, '2027-01-10 13:00:00', 'D', 3),
(26, 12, 4, 'multiplex_test_01', 'Inception', 7.00, '2027-01-20 18:00:00', 'A', 4),
(27, 12, 4, 'multiplex_test_01', 'Inception', 7.00, '2027-01-20 18:00:00', 'A', 5),
(28, 12, 4, 'multiplex_test_01', 'Inception', 7.00, '2027-01-20 18:00:00', 'A', 6),
(29, 8, 4, 'multiplex_test_01', 'Spider-Man: Brand New Day', 11.70, '2027-01-12 15:00:00', 'C', 4),
(30, 8, 4, 'multiplex_test_01', 'Spider-Man: Brand New Day', 13.46, '2027-01-12 15:00:00', 'D', 4),
(32, 13, 4, 'multiplex_test_01', 'Dune Part Three', 10.76, '2027-01-10 06:30:00', 'D', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UsersID` int(10) UNSIGNED NOT NULL,
  `Name` varchar(80) NOT NULL,
  `Surname` varchar(80) NOT NULL,
  `Username` varchar(60) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `E_mail` varchar(150) NOT NULL,
  `Phone` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UsersID`, `Name`, `Surname`, `Username`, `Password`, `E_mail`, `Phone`) VALUES
(1, 'Jack', 'Black', 'Blackjack', '$2y$12$xnHI9nmcQkoUSqaa3apZResftOA8.mdKQ/ormJrcI3IhypmFIczsO', 'Jack.Black@gmail.com', '(212) 555-0148'),
(2, 'John', 'Smith', 'RubberDuck2', '$2y$12$6fd/YXE.UTg6Iti72vmfR.WL86Q0f5ytT.sE9P9QQGH2TlBAZ8RvO', 'John.Smith@yahoo.com', '(310) 555-0192'),
(3, 'Marie', 'Witkins', 'VanillaIce', '$2y$12$leZJC030twFOQtGeDogN/e1vyeyG3JqSSQNdZ8dk8BpFkA3/SXr76', 'Marie.Witkins@gmail.com', '(512) 555-0175'),
(4, 'Test', 'User', 'multiplex_test_01', '$2y$12$x3T81iRvABYOZoXWc15qy.c8y/Qdv.gouZkOe4fh71EIDz/9SWgCa', 'multiplex_test_01@example.com', '061123456'),
(7, 'Test', 'Customer', '	multiplex_frontend_test', '$2y$12$8qLJVhsE3U8ZdcUt73Z1a.EUKYSqVVI6SQfW4RThtfMfY8vlcXk5m', 'multiplex_frontend_test@example.com', '061234567'),
(8, 'Ivana', 'Spahic', 'ISpahic123', '$2y$12$AlGVECnq2jlMO05tn0DDDei1Yrml/sn9NF3nwCbyicbA12jF3W3WS', 'Spahic.Ivana@example.com', '06767932');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auditoriums`
--
ALTER TABLE `auditoriums`
  ADD PRIMARY KEY (`AuditoriumsID`),
  ADD UNIQUE KEY `uq_auditorium_number_per_cinema` (`CinemasID`,`Auditorium_No`);

--
-- Indexes for table `cinemas`
--
ALTER TABLE `cinemas`
  ADD PRIMARY KEY (`CinemasID`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`MoviesID`);

--
-- Indexes for table `screenings`
--
ALTER TABLE `screenings`
  ADD PRIMARY KEY (`ScreeningsID`),
  ADD KEY `idx_screenings_movie` (`MoviesID`),
  ADD KEY `idx_screenings_auditorium_date` (`AuditoriumsID`,`Projection_Date`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`SeatsID`),
  ADD UNIQUE KEY `uq_seat_per_auditorium` (`AuditoriumsID`,`Row_No`,`Seat_Num`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`),
  ADD UNIQUE KEY `uq_staff_username` (`Username`),
  ADD UNIQUE KEY `uq_staff_email` (`E_mail`),
  ADD KEY `fk_staff_cinema` (`CinemasID`);

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`TicketID`),
  ADD UNIQUE KEY `uq_ticket_screening_seat` (`ScreeningsID`,`Row_Num`,`Seat_Num`),
  ADD KEY `idx_ticket_user` (`UsersID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UsersID`),
  ADD UNIQUE KEY `uq_users_username` (`Username`),
  ADD UNIQUE KEY `uq_users_email` (`E_mail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auditoriums`
--
ALTER TABLE `auditoriums`
  MODIFY `AuditoriumsID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cinemas`
--
ALTER TABLE `cinemas`
  MODIFY `CinemasID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `MoviesID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `screenings`
--
ALTER TABLE `screenings`
  MODIFY `ScreeningsID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `SeatsID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=538;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `TicketID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UsersID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auditoriums`
--
ALTER TABLE `auditoriums`
  ADD CONSTRAINT `fk_auditoriums_cinema` FOREIGN KEY (`CinemasID`) REFERENCES `cinemas` (`CinemasID`) ON UPDATE CASCADE;

--
-- Constraints for table `screenings`
--
ALTER TABLE `screenings`
  ADD CONSTRAINT `fk_screenings_auditorium` FOREIGN KEY (`AuditoriumsID`) REFERENCES `auditoriums` (`AuditoriumsID`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_screenings_movie` FOREIGN KEY (`MoviesID`) REFERENCES `movies` (`MoviesID`) ON UPDATE CASCADE;

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `fk_seats_auditorium` FOREIGN KEY (`AuditoriumsID`) REFERENCES `auditoriums` (`AuditoriumsID`) ON UPDATE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `fk_staff_cinema` FOREIGN KEY (`CinemasID`) REFERENCES `cinemas` (`CinemasID`) ON UPDATE CASCADE;

--
-- Constraints for table `ticket`
--
ALTER TABLE `ticket`
  ADD CONSTRAINT `fk_ticket_screening` FOREIGN KEY (`ScreeningsID`) REFERENCES `screenings` (`ScreeningsID`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ticket_user` FOREIGN KEY (`UsersID`) REFERENCES `users` (`UsersID`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
