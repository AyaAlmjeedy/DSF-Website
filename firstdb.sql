-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2021 at 11:43 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `firstdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `name`, `image`) VALUES
(12, 'IMG_٢٠١٦١٠٣٠_١٥٠٢١٧.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE `information` (
  `id` int(5) DEFAULT NULL,
  `job` varchar(15) NOT NULL,
  `salary` int(11) NOT NULL,
  `hiredate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `information`
--

INSERT INTO `information` (`id`, `job`, `salary`, `hiredate`) VALUES
(NULL, 'teacher assista', 2000, '2021-12-20'),
(NULL, 'مبرمجة', 1000, '2021-12-07');

-- --------------------------------------------------------

--
-- Table structure for table `leftside_text`
--

CREATE TABLE `leftside_text` (
  `id` int(6) NOT NULL,
  `content1` longtext NOT NULL,
  `content2` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `leftside_text`
--

INSERT INTO `leftside_text` (`id`, `content1`, `content2`) VALUES
(6, 'Home page', 'lsdjf lksdajf jslda fajsd');

-- --------------------------------------------------------

--
-- Table structure for table `main_area_text`
--

CREATE TABLE `main_area_text` (
  `id` int(6) NOT NULL,
  `content` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `main_area_text`
--

INSERT INTO `main_area_text` (`id`, `content`) VALUES
(5, 'lasdk flksajdf lasdj lfjdsakl jfljsld fjalsdj fljdsalj flkasjd jflksadj flkajsdljf lkasdjfjsdalkj flkasdjk fjlaskd fjdslaj flsdjl fjlskadj flkajsdlk jflksadj lkfsdjalk fjlkasjf klasdf kjsaldkfjlasdj lksdaj fljasd lkfj');

-- --------------------------------------------------------

--
-- Table structure for table `rightside`
--

CREATE TABLE `rightside` (
  `id` int(6) NOT NULL,
  `name` varchar(200) NOT NULL,
  `textfiles` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rightside`
--

INSERT INTO `rightside` (`id`, `name`, `textfiles`) VALUES
(8, 'test.txt', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(5) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`) VALUES
(12, 'afnan khorasani', '123321'),
(13, 'Salah Ali', '123123'),
(22, 'dhoha khorasani', 'aa1122'),
(556, 'EN', ''),
(557, 'EN', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `information`
--
ALTER TABLE `information`
  ADD KEY `id` (`id`);

--
-- Indexes for table `leftside_text`
--
ALTER TABLE `leftside_text`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `main_area_text`
--
ALTER TABLE `main_area_text`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rightside`
--
ALTER TABLE `rightside`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `leftside_text`
--
ALTER TABLE `leftside_text`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `main_area_text`
--
ALTER TABLE `main_area_text`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rightside`
--
ALTER TABLE `rightside`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=558;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `information`
--
ALTER TABLE `information`
  ADD CONSTRAINT `id_fk` FOREIGN KEY (`id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
