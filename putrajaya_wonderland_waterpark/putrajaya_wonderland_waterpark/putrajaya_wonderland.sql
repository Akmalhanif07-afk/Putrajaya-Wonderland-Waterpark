-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2026 at 09:21 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `putrajaya_wonderland`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` varchar(10) DEFAULT NULL,
  `booking_date` date NOT NULL,
  `ticket_category` enum('Adult','Child','Senior') NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `order_id`, `booking_date`, `ticket_category`, `quantity`, `total_price`, `status`) VALUES
(18, 4, 'PW14577', '2026-05-01', 'Adult', 1, 50.00, 'Confirmed'),
(19, 4, 'PW14577', '2026-05-01', 'Senior', 1, 35.00, 'Confirmed'),
(29, 11, 'PW63836', '2026-05-01', 'Adult', 2, 100.00, 'Cancelled'),
(30, 11, 'PW63836', '2026-05-01', 'Child', 1, 30.00, 'Cancelled'),
(31, 11, 'PW63836', '2026-05-01', 'Senior', 1, 35.00, 'Cancelled'),
(32, 16, 'PW26671', '2026-04-28', 'Adult', 2, 100.00, 'Pending'),
(33, 16, 'PW26671', '2026-04-28', 'Child', 3, 90.00, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `password`, `phone`, `role`, `created_at`) VALUES
(1, 'SEBATIAN ROMERO', 'test', '$2y$10$WdFBX5F/kXYzz70eEMrySu1B.64F/43tKG6frSJE0Mz65aPkrtX.m', '0139778231', 'admin', '2026-04-02 07:51:28'),
(4, 'AIZAT JOHARY BIN ISMAIL', 'z', '$2y$10$7WjWcsRWpFPiPKeFrYOK2OU5mL77yH7T7CWecBpRqYbvOkCkW9fnu', '0137498833', 'customer', '2026-04-02 08:03:53'),
(5, 'AHMAD FARID ASYRAF BIN MOHD HANAFI', 'q', '$2y$10$mYm8bytC78rEtYgi3qbMremB41pcSEEzNNGwnGehb2ua5okccz7wy', '0137498833', 'admin', '2026-04-02 08:21:21'),
(11, 'SEBATIAN ROMERO', 's', '$2y$10$XMxexC50LuKs4gDNKMyWZ.Ak0Jks/8viGqMTlrDOt9pE0ZJB14Sya', '0193433333', 'customer', '2026-04-02 12:28:13'),
(14, 'KHOR TIAM', 'w', '$2y$10$NtwaMw4E6hBrXutRCA6vnevxzEOyu5YkVbyJoDTFnAJroqqlPSeha', '0137429672', 'customer', '2026-04-03 04:25:11'),
(15, 'AHMAD AIEZAT BIN ABDUL HAFIZ', 'aizat', '$2y$10$kiUwtsNggDBfyqGNLUdIeu6.d.FJTpF/KHjc0p16./.DaaN7fXbK2', '0112349586', 'admin', '2026-04-03 06:25:56'),
(16, 'AHMAD FARID ASYRAF BIN MOHD HANAFI', 'darif', '$2y$10$HXmPV.RQVBM.08zYRQgwo.VO4YJ0zBXrRJSPzSW9lyOK3Ur0/fgAy', '019382452', 'customer', '2026-04-03 06:31:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
