-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 18, 2025 at 10:13 AM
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
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `gor_id` int NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `total_hours` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_proof` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `gor_id`, `booking_date`, `start_time`, `end_time`, `total_hours`, `total_price`, `status`, `payment_status`, `payment_proof`, `created_at`) VALUES
(1, 3, 1, '2025-09-16', '21:13:00', '22:13:00', 1, '50000.00', 'confirmed', 'pending', NULL, '2025-09-16 14:13:41'),
(2, 2, 1, '2025-09-17', '09:07:00', '10:07:00', 1, '50000.00', 'confirmed', 'pending', NULL, '2025-09-17 02:07:32'),
(3, 2, 2, '2025-09-18', '12:36:00', '13:36:00', 1, '55000.00', 'confirmed', 'pending', NULL, '2025-09-18 05:36:29'),
(4, 5, 1, '2025-09-18', '12:53:00', '13:53:00', 1, '50000.00', 'confirmed', 'paid', 'payment_proofs/payment_4_1758176435.jpg', '2025-09-18 05:56:47');

-- --------------------------------------------------------

--
-- Table structure for table `gor`
--

CREATE TABLE `gor` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price_per_hour` decimal(10,2) NOT NULL,
  `status` enum('available','unavailable') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gor`
--

INSERT INTO `gor` (`id`, `name`, `description`, `price_per_hour`, `status`) VALUES
(1, 'Lapangan 1', 'Lapangan Badminton Indoor dengan lantai kayu', '50000.00', 'available'),
(2, 'Lapangan 2', 'Lapangan Badminton Indoor dengan pencahayaan profesional', '55000.00', 'available'),
(3, 'Lapangan 3', 'Lapangan Badminton standar kompetisi', '60000.00', 'available');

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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@badminton.com', 'admin', '2025-09-16 13:33:11'),
(2, 'hans', '$2y$10$WtnsrbB8WegYCMsrAn/KZ.lh8cQYM7bhRyxIIFRH67WEx2kQNj.Lu', 'ditzzya10@gmail.com', 'user', '2025-09-16 13:41:48'),
(3, 'janata', '$2y$10$gG4j1LOkGWCDLbq942ePmuWcuoECH.POABL1oBB3vph0JePG9Sv82', 'janata@gmail.com', 'user', '2025-09-16 14:12:33'),
(5, 'ditzz', '$2y$10$iy14BTjMMaT71n/kJ4aXH.sV3lqOB/tNxmUDWiJQ5grK6/zuhDg0W', 'yui24782@gmail.com', 'admin', '2025-09-18 05:28:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `gor_id` (`gor_id`);

--
-- Indexes for table `gor`
--
ALTER TABLE `gor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `operational_schedule`
--
ALTER TABLE `operational_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gor`
--
ALTER TABLE `gor`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `operational_schedule`
--
ALTER TABLE `operational_schedule`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`gor_id`) REFERENCES `gor` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
