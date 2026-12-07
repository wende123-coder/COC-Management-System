-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 22, 2019 at 01:29 PM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `coc`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidate`
--

CREATE TABLE IF NOT EXISTS `candidate` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `day` varchar(255) NOT NULL,
  `month` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `rec_number` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `sector` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `provider` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `candidate`
--

INSERT INTO `candidate` (`id`, `first_name`, `last_name`, `user_name`, `age`, `password`, `phone_number`, `address`, `day`, `month`, `year`, `email`, `gender`, `image`, `rec_number`, `level`, `occupation`, `role`, `sector`, `program`, `provider`) VALUES
(4, 'Natnael', 'Zenebe', 'nati', '21', 'pass', '0960190849', 'Addis Ababa', '13', '05', '2019', 'natnaelmulu16@gmail.com', '1', 'images/skills.PNG', 'Rec:12213', '4', 'networking', 'candidate', 'cisco', 'regular', 'private'),
(6, 'Melkamu', 'Alemnew', 'melkekiot', '21', '1', '09232114455', 'Assosa', '12', '06', '2019', 'melke@gmail.com', '1', 'images/Screenshot_2019-04-14-05-21-25.png', 'Rec:12213', '1', 'maintenance', 'candidate', 'it', 'regular', 'private'),
(7, 'aba', 'a', 'aba', '23', '1', '0923387446', 'assosa', '13', '06', '2019', 'GO@GMAIL.COM', '1', 'images/7373_File_1554777795225.jpg', 'RE1232', '2', 'maintenance', 'candidate', 'it', 'regular', 'Select Provider'),
(8, 'Amare', 'Dessalegn', 'qqq', '21', '1', '0912114458', 'add', '20', '06', '2019', 'email@g.com', '1', 'images/skills.PNG', 'Rec1221', '1', 'datamining', 'candidate', 'it', 'extention', 'private');

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE IF NOT EXISTS `comment` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `day` int(255) NOT NULL,
  `month` int(255) NOT NULL,
  `year` int(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`id`, `name`, `comment`, `day`, `month`, `year`) VALUES
(1, 'Natnael Zenebe', 'Your Examination is Very good!', 13, 6, 2019),
(2, 'yisak', 'duzz', 22, 6, 2019);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE IF NOT EXISTS `comments` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `question_id` int(255) NOT NULL,
  `comment` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `comments`
--


-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE IF NOT EXISTS `questions` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `question_type` int(255) NOT NULL,
  `question` varchar(255) NOT NULL,
  `level` int(255) NOT NULL,
  `choice1` varchar(255) NOT NULL,
  `choice2` varchar(255) NOT NULL,
  `choice3` varchar(255) NOT NULL,
  `choice4` varchar(255) NOT NULL,
  `answer` varchar(255) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `sector` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `timee` int(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question_type`, `question`, `level`, `choice1`, `choice2`, `choice3`, `choice4`, `answer`, `comment`, `occupation`, `sector`, `status`, `user_id`, `timee`, `created_at`) VALUES
(1, 1, 'which one of the following is correct?', 1, '1 + 1 =2', '1+1 = 11', '1 + 1 = big 1', '1 + 1 = two 1', '4', 'goooood', 'maintenance', 'it', '1', 16, 4, '2019-06-04 15:11:28'),
(3, 2, 'this % sign returns the ______ of the equation in programming.s', 4, 'null', 'null', 'null', 'null', 'remainders', 'null', 'datamining', 'turism', '3', 16, 15, '2019-06-04 17:01:23'),
(4, 2, '_______ is the maximum broadcast Network ID for 10.172.37.34', 1, 'null', 'null', 'null', 'null', '10.172.37.255', 'expired', 'maintenance', 'it', '2', 16, 3, '2019-06-04 17:08:55'),
(5, 3, 'stdio is a valid namespace for c++ program', 2, 'null', 'null', 'null', 'null', 'true', 'bad', 'maintainance', 'it', '2', 16, 20, '2019-06-04 17:22:51'),
(6, 1, 'what is networking???', 2, 'A', 'B', 'C', 'D', '2', 'wef yelem', 'networkinG', 'ict', '3', 6, 2, '2019-06-05 14:22:37'),
(7, 1, 'choice question edited', 1, 'A', 'b', 'c', 'D', '3', 'good', 'maintenance', 'it', '1', 6, 3, '2019-06-06 04:05:06');

-- --------------------------------------------------------

--
-- Table structure for table `rec_number`
--

CREATE TABLE IF NOT EXISTS `rec_number` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `rec_number` varchar(255) NOT NULL,
  `byy` int(255) NOT NULL,
  `status` int(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `rec_number`
--

INSERT INTO `rec_number` (`id`, `first_name`, `last_name`, `rec_number`, `byy`, `status`) VALUES
(1, 'Amare', 'Dessalegn', 'Rec1221', 24, 1);

-- --------------------------------------------------------

--
-- Table structure for table `result`
--

CREATE TABLE IF NOT EXISTS `result` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `candidate_id` int(255) NOT NULL,
  `result` varchar(255) NOT NULL,
  `status` int(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `result`
--

INSERT INTO `result` (`id`, `candidate_id`, `result`, `status`) VALUES
(1, 4, '100', 1);

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE IF NOT EXISTS `schedule` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `user_id` int(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `sector` varchar(255) NOT NULL,
  `day` int(255) NOT NULL,
  `month` int(255) NOT NULL,
  `start_minute` int(255) NOT NULL,
  `end_minute` int(255) NOT NULL,
  `start_hour` int(255) NOT NULL,
  `end_hour` int(255) NOT NULL,
  `year` int(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`id`, `user_id`, `description`, `level`, `occupation`, `sector`, `day`, `month`, `start_minute`, `end_minute`, `start_hour`, `end_hour`, `year`) VALUES
(6, 3, 'First Round Networking Exam', '1', 'networking', 'cisco', 30, 12, 30, 30, 2, 11, 2011),
(7, 3, 'Second Round Networking Exam', '4', 'networking', 'cisco', 30, 12, 40, 30, 7, 11, 2011),
(8, 3, 'First Round Operating System Exam', '1', 'os', 'it', 27, 10, 10, 10, 3, 4, 2011),
(9, 3, 'Operating System Level 4', '4', 'os', 'ict', 1, 2, 30, 30, 2, 4, 2012),
(10, 3, 'Maintenance Theory Exam', '1', 'maintenance', 'it', 1, 10, 30, 30, 2, 4, 2020),
(11, 3, 'ertryerqiurewerthjk', '1', 'datamining', 'turism', 0, 0, 30, 40, 3, 5, 2020);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `age` int(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `status` int(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=30 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `user_name`, `password`, `gender`, `age`, `address`, `email`, `phone_number`, `role`, `status`) VALUES
(2, 'Melkamu', 'Alemnew', 'admin', '1', '2', 21, 'assosa', 'melke@gmail.com', '0923387448', 'admin', 1),
(3, 'Evaluator', 'eballn', 'evaluator', '1', '1', 21, 'address', 'eval@g.com', '0934468748', 'exam_evaluator', 1),
(6, 'pvdrfn', 'pvdrln', 'provider', '1', '2', 21, 'Provider Address', 'provl@g.com', '0960190849', 'exam_provider', 1),
(8, 'FirstName', 'LastNmae', 'manager', '1', '1', 23, '11', 'manager@g.co', '0960124547', 'manager', 1),
(17, 'mamed', 'melash', 'mame', '1985', '1', 21, 'Dorm 202', 'mame@gmail.com', '0912114458', 'admin', 1),
(18, 'znabu', 'h/slassie', 'zne', '1', '1', 23, 'mekele', 'znaabu@gmail.com', '0945676788', 'exam_provider', 1),
(19, 'firstname', 'lastname', 'username', 'pass', '1', 21, 'Address@d.c', 'email@g.com', 'phone', 'candidate', 0),
(23, 'Melkamu', 'Alemnew', 'melkekiot', '1', '1', 21, 'Assosa', 'melke@gmail.com', '09232114455', 'candidate', 1),
(24, 'Melke', 'Zenebe', 'cashier', '12', 'Male', 23, 'Adama', 'cashier@cashier.vom', '0912114458', 'cashier', 1),
(27, 'aba', 'a', 'aba', '1', '1', 23, 'assosa', 'GO@GMAIL.COM', '0923387446', 'candidate', 1),
(28, 'Amare', 'Dessalegn', 'qqq', '1', '1', 21, 'add', 'email@g.com', '0912114458', 'candidate', 0),
(29, 'weld', 'seid', 'evaluator', '1', '2', 23, 'tenta', 'mamayusuf@gmail.com', '0987652', 'admin', 0);
