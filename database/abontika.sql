-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2026 at 07:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `optikarchiv`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `location` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `location`) VALUES
(1, 'Feni'),
(2, 'Dhaka'),
(3, 'avddva'),
(4, 'vad'),
(5, 'Chittagong');

-- --------------------------------------------------------

--
-- Table structure for table `photographs`
--

CREATE TABLE `photographs` (
  `id` int(11) NOT NULL,
  `year` int(10) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `coordinate` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `media_files` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `photographs`
--

INSERT INTO `photographs` (`id`, `year`, `date`, `location`, `coordinate`, `description`, `thumbnail`, `media_files`, `created_at`) VALUES
(4, 2015, '2014-03-05', 'Dhaka', 'Sint qui est volup2', 'Laudantium aut mole2', '1789666610_pexels-sofia-36404430.jpg', '[\"1789666610_pexels-tempssauvage-39450959.jpg\",\"1789666610_pexels-sofia-36404430.jpg\"]', '2026-08-29 19:29:18'),
(5, 2015, '2009-03-14', 'Dhaka', 'Itaque magnam sint a', 'Qui similique rem ac', '1789666568_pexels-asep-awaludin-2163665795-39541761.jpg', '[\"1789666568_pexels-ana-tinca-264849644-13496900.jpg\",\"1789666568_pexels-asep-awaludin-2163665795-39541761.jpg\",\"1789666568_pexels-cris-balincuacas-2148462576-33669690.jpg\"]', '2026-08-30 18:27:58'),
(6, 2015, '2026-08-27', 'Feni', 'Sint qui est volup2', 'v avd', '1789666300_pexels-ana-tinca-264849644-13496900.jpg', '[\"1789666300_pexels-brian-jesus-41368529-35238827.jpg\",\"1789666300_pexels-cris-balincuacas-2148462576-33669690.jpg\",\"1789666300_pexels-jack-redgate-333633-2929261.jpg\",\"1789666300_pexels-nurselkayaa-33778644.jpg\",\"1789666735_pexels-katja-79053-592077.jpg\",\"1789666735_pexels-masi-461420600-15882119.jpg\",\"1789666869_pexels-johanna-2151290000-32833586.jpg\",\"1789666869_pexels-konstantin-30013776.jpg\"]', '2026-08-30 18:35:00'),
(7, 2012, '2026-08-26', 'Dhaka', 'Sint qui est volup2', 'vav', '1789666585_pexels-swagath-mohan-4166767-12746900.jpg', '[\"1789402283_pexels-ana-tinca-264849644-13496900.jpg\",\"1789402283_pexels-brian-jesus-41368529-35238827.jpg\",\"1789402283_pexels-nurselkayaa-33778644.jpg\"]', '2026-08-30 18:35:38'),
(8, 0, '2026-08-20', 'Chittagong', 'avd', 'vad', '1789666531_pexels-tempssauvage-39450959.jpg', '[\"1789666531_pexels-jack-redgate-333633-2929261.jpg\",\"1789666531_pexels-jakob-mueller-2156295277-36788970.jpg\",\"1789666531_pexels-swagath-mohan-4166767-12746900.jpg\"]', '2026-08-30 18:35:52');

-- --------------------------------------------------------

--
-- Table structure for table `years`
--

CREATE TABLE `years` (
  `id` int(11) NOT NULL,
  `year` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `years`
--

INSERT INTO `years` (`id`, `year`) VALUES
(1, 2020),
(2, 2015),
(3, 0),
(4, 2012);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `photographs`
--
ALTER TABLE `photographs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `years`
--
ALTER TABLE `years`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `photographs`
--
ALTER TABLE `photographs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `years`
--
ALTER TABLE `years`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
