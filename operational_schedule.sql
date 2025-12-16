-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 08, 2025 at 06:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `badminton_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `operational_schedule`
--

CREATE TABLE `operational_schedule` (
  `id` int NOT NULL,
  `day` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `open_time` time NOT NULL,
  `close_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `operational_schedule`
--

INSERT INTO `operational_schedule` (`id`, `day`, `open_time`, `close_time`) VALUES
(1, 'Senin', '08:00:00', '22:00:00'),
(2, 'Selasa', '08:00:00', '22:00:00'),
(3, 'Rabu', '08:00:00', '22:00:00'),
(4, 'Kamis', '08:00:00', '22:00:00'),
(5, 'Jumat', '08:00:00', '22:00:00'),
(6, 'Sabtu', '07:00:00', '23:00:00'),
(7, 'Minggu', '07:00:00', '23:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `operational_schedule`
--
ALTER TABLE `operational_schedule`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `operational_schedule`
--
ALTER TABLE `operational_schedule`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
