-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 08, 2025 at 06:35 AM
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
(1, 3, 1, '2025-09-16', '21:13:00', '22:13:00', 1, '50000.00', 'confirmed', 'paid', NULL, '2025-09-16 14:13:41'),
(2, 2, 1, '2025-09-17', '09:07:00', '10:07:00', 1, '50000.00', 'confirmed', 'paid', NULL, '2025-09-17 02:07:32'),
(3, 2, 2, '2025-09-18', '12:36:00', '13:36:00', 1, '55000.00', 'confirmed', 'paid', NULL, '2025-09-18 05:36:29'),
(4, 5, 1, '2025-09-18', '12:53:00', '13:53:00', 1, '50000.00', 'confirmed', 'paid', 'payment_proofs/payment_4_1758176435.jpg', '2025-09-18 05:56:47'),
(5, 6, 2, '2025-09-18', '17:28:00', '18:28:00', 1, '55000.00', 'confirmed', 'paid', 'payment_proofs/admin_payment_5_1758191637.jpg', '2025-09-18 10:28:32'),
(7, 2, 2, '2025-09-19', '08:17:00', '09:17:00', 1, '55000.00', 'confirmed', 'paid', 'payment_proofs/payment_7_1758244680.jpg', '2025-09-19 01:17:43'),
(8, 2, 2, '2025-10-08', '13:32:00', '14:32:00', 1, '55000.00', 'confirmed', 'paid', 'payment_proofs/payment_8_1759905180.jpg', '2025-10-08 06:32:37');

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
