-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 24, 2026 at 12:52 PM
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
-- Database: `jhh_shuttle_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `first_name`, `last_name`, `username`, `password`, `email`, `otp_code`, `otp_expiry`) VALUES
(2, '', '', 'admin', '$2y$10$sX/1.1.1.1.1.1.1.1.1.1.u1.1.1.1.1.1.1.1.1.1.1', NULL, NULL, NULL),
(3, '', '', 'admin', '$2y$10$zW.v.v.v.v.v.v.v.v.v.u.v.v.v.v.v.v.v.v.v.v.v', NULL, NULL, NULL),
(4, '', '', 'manager', '$2y$10$nhHE23lRdtMkFXzqJFZnOu/KzvUna9/NbI4BJj1qNlYzusPCXSRxu', 'mendozamarielaakim@gmail.com', NULL, NULL),
(0, '', '', 'superadmin', '$2y$10$Xs5IMBFLNArTEsKpvcBNn.7Fzjs0OCmH2aMHjCr6s7Y/q.NtoI1TO', NULL, NULL, NULL),
(0, '', '', 'itsupport', '$2y$10$SWCPZcduHrsaAJnAcjXdq.SUzvwBEjprt5ufOZAhiU8tYygOSPUei', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `username`, `action`, `description`, `ip_address`, `created_at`) VALUES
(1, 0, 'superadmin', 'logout', 'User \'superadmin\' logged out', '::1', '2026-03-24 18:53:01'),
(2, 4, 'manager', 'login', 'User \'manager\' logged in', '::1', '2026-03-24 18:54:37'),
(3, 4, 'manager', 'logout', 'User \'manager\' logged out', '::1', '2026-03-24 18:54:39'),
(4, 0, 'itsupport', 'login', 'User \'itsupport\' logged in', '::1', '2026-03-24 18:54:47'),
(5, 0, 'itsupport', 'logout', 'User \'itsupport\' logged out', '::1', '2026-03-24 18:54:51'),
(6, 0, 'superadmin', 'login', 'User \'superadmin\' logged in', '::1', '2026-03-24 18:54:58'),
(7, 0, 'superadmin', 'logout', 'User \'superadmin\' logged out', '::1', '2026-03-24 19:17:09'),
(8, 0, 'itsupport', 'login', 'User \'itsupport\' logged in', '::1', '2026-03-24 19:17:15'),
(9, 0, 'itsupport', 'logout', 'User \'itsupport\' logged out', '::1', '2026-03-24 19:20:48'),
(10, 0, 'superadmin', 'login', 'User \'superadmin\' logged in', '::1', '2026-03-24 19:20:56'),
(11, 0, 'superadmin', 'logout', 'User \'superadmin\' logged out', '::1', '2026-03-24 19:32:14');

-- --------------------------------------------------------

--
-- Table structure for table `departure_times`
--

CREATE TABLE `departure_times` (
  `id` int(11) NOT NULL,
  `time_value` varchar(10) NOT NULL,
  `display_label` varchar(50) NOT NULL,
  `trip_type` enum('Incoming','Outgoing','Both') NOT NULL DEFAULT 'Both'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departure_times`
--

INSERT INTO `departure_times` (`id`, `time_value`, `display_label`, `trip_type`) VALUES
(1, '06:20', '6:20 AM', 'Incoming'),
(2, '06:30', '6:30 AM', 'Incoming'),
(3, '07:20', '7:20 AM', 'Incoming'),
(4, '07:30', '7:30 AM', 'Incoming'),
(5, '09:30', '9:30 AM - Guest Shuttle', 'Incoming'),
(6, '10:30', '10:30 AM', 'Incoming'),
(7, '12:30', '12:30 PM', 'Incoming'),
(8, '14:20', '2:20 PM', 'Both'),
(9, '22:30', '10:30 PM - Guest Shuttle', 'Both');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`) VALUES
(1, 'Juan Dela Cruz'),
(4, 'Alex');

-- --------------------------------------------------------

--
-- Table structure for table `guards`
--

CREATE TABLE `guards` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `signature_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guards`
--

INSERT INTO `guards` (`id`, `name`, `signature_file`) VALUES
(1, 'Officer Rambo', 'sig_placeholder.png'),
(3, 'John Patrick', 'jpatrick'),
(4, 'Patrick', 'sig_1772888692_8904.png'),
(5, 'Nathan', 'sig_1772889453_6142.png'),
(6, 'Islam', 'sig_1773104475_3523.png'),
(12, 'Leo', 'sig_1773192691_3875.png');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `trip_type` enum('Incoming','Outgoing','Special Trip') NOT NULL,
  `trip_date` date NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `time_from` time DEFAULT NULL,
  `time_to` time DEFAULT NULL,
  `gw_pax` int(11) DEFAULT 0,
  `fw_pax` int(11) DEFAULT 0,
  `arrival_time` varchar(20) DEFAULT NULL,
  `guard_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `trip_type`, `trip_date`, `driver_id`, `vehicle_id`, `time_from`, `time_to`, `gw_pax`, `fw_pax`, `arrival_time`, `guard_id`, `created_at`) VALUES
(11, 'Special Trip', '2026-02-17', 1, 2, '00:42:00', '00:42:00', 3, 0, '10:40:57 AM', 1, '2026-02-17 02:40:58'),
(12, 'Incoming', '2026-02-17', 1, 1, '11:28:00', '02:29:00', 0, 0, '11:26:32 AM', 1, '2026-02-17 03:26:32'),
(13, 'Outgoing', '2026-02-17', 1, 3, '14:55:00', '15:55:00', 1, 2, '02:56:04 PM', 1, '2026-02-17 06:56:07'),
(16, 'Outgoing', '2026-02-26', 1, 1, '06:30:00', '07:30:00', 2, 2, '09:54:51 AM', 3, '2026-02-26 01:54:52'),
(18, 'Outgoing', '2026-03-03', 4, 1, '07:30:00', '09:42:00', 3, 2, '08:41:55 PM', 1, '2026-03-03 12:41:56'),
(20, 'Outgoing', '2026-03-07', 4, 3, '06:30:00', '07:09:00', 2, 2, '09:05:30 PM', 4, '2026-03-07 13:05:30'),
(22, 'Outgoing', '2026-03-10', 4, 1, '06:20:00', '10:02:00', 2, 2, '09:02:15 AM', 6, '2026-03-10 01:02:16'),
(25, 'Outgoing', '2026-03-11', 4, 3, '14:20:00', '15:38:00', 3, 2, '09:32:14 AM', 12, '2026-03-11 01:32:14'),
(26, 'Incoming', '2026-03-12', 1, 4, '07:30:00', '08:02:00', 2, 3, '08:01:28 AM', 6, '2026-03-12 00:01:29'),
(27, 'Incoming', '2026-03-12', 4, 3, '10:30:00', '09:04:00', 3, 3, '08:02:28 AM', 6, '2026-03-12 00:02:29'),
(28, 'Incoming', '2026-03-12', 4, 1, '10:30:00', '11:06:00', 3, 2, '08:03:22 AM', 6, '2026-03-12 00:03:22');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `plate_number` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `plate_number`) VALUES
(1, 'ABC-1234'),
(3, '5425'),
(4, 'kjhgbn'),
(6, 'wcwvrwv');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departure_times`
--
ALTER TABLE `departure_times`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guards`
--
ALTER TABLE `guards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `departure_times`
--
ALTER TABLE `departure_times`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `guards`
--
ALTER TABLE `guards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
