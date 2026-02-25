-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 15, 2026 at 02:48 AM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clinic_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `activity` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patient_code` varchar(50) DEFAULT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `region` varchar(50) DEFAULT NULL,
  `province` varchar(50) DEFAULT NULL,
  `municipality` varchar(50) DEFAULT NULL,
  `barangay` varchar(50) DEFAULT NULL,
  `purok_sitio` varchar(100) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_code`, `fullname`, `age`, `birthday`, `gender`, `region`, `province`, `municipality`, `barangay`, `purok_sitio`, `birthdate`, `contact`, `created_at`) VALUES
(4, 'P-35969', 'Kerrby Dizon', 24, '2001-11-05', 'Male', NULL, NULL, NULL, NULL, NULL, NULL, '09214755466', '2026-02-13 07:21:19'),
(3, 'P-32518', 'sam ple', 34, '1999-12-24', 'Male', NULL, NULL, NULL, NULL, NULL, NULL, '09128371241', '2026-02-13 07:09:45'),
(5, 'P-33232', 'kye', 25, '2000-11-23', 'Female', NULL, NULL, NULL, NULL, NULL, NULL, '09128371241', '2026-02-13 07:43:07'),
(6, 'P-32879', 'fer gramon', 28, '1998-01-23', 'Male', 'Region XII', 'South Cotabato', 'Surallah', 'Barangay East', 'zone 4', NULL, '09128371241', '2026-02-13 08:28:00'),
(7, 'P-38379', 'shan', 36, NULL, 'Female', 'Region XII', 'South Cotabato', 'Surallah', 'Barangay West', 'zone 4', '0000-00-00', '09128371241', '2026-02-13 08:35:38'),
(8, 'P-64003', 'joy albero', 11, NULL, 'Female', 'Region XII', 'South Cotabato', 'Surallah', 'Barangay North', 'zone 1', '0000-00-00', '09128371241', '2026-02-13 13:17:04'),
(9, 'P-28025', 'ana feng', 58, NULL, 'Female', 'Region XII', 'South Cotabato', 'Santo Niño', 'Barangay 1', 'zone 1', '0000-00-00', '09214755466', '2026-02-13 13:17:56'),
(10, 'P-39555', 'James Albert', 27, NULL, 'Male', 'Region XII', 'South Cotabato', 'Koronadal City', 'Zone 5', 'zone 1', '0000-00-00', '09128371241', '2026-02-13 13:18:44'),
(11, 'P-04402', 'Antonio Margareto', 25, NULL, 'Male', 'Region XII', 'South Cotabato', 'Polomolok', 'Bulok', 'zone 4', '0000-00-00', '09128371241', '2026-02-13 13:19:40'),
(12, 'P-84477', 'Althea Bendera', 23, NULL, 'Female', 'Region XII', 'South Cotabato', 'Santo Niño', 'Barangay 1', 'zone 4', '0000-00-00', '09128371241', '2026-02-13 13:20:35'),
(13, 'P-76621', 'Mary Grace Banda', 26, NULL, 'Female', 'Region XII', 'South Cotabato', 'Tantangan', 'Barangay B', 'zone 1', '0000-00-00', '09128371241', '2026-02-13 13:21:28');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `transaction_id` int DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

DROP TABLE IF EXISTS `tests`;
CREATE TABLE IF NOT EXISTS `tests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `test_name` varchar(150) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `test_name`, `price`, `created_at`) VALUES
(1, 'Urinalysis', '300.00', '2026-02-13 05:23:44'),
(2, 'Facalysis', '350.00', '2026-02-13 05:23:57'),
(6, 'Drug tests', '530.00', '2026-02-13 05:48:03');

-- --------------------------------------------------------

--
-- Table structure for table `test_categories`
--

DROP TABLE IF EXISTS `test_categories`;
CREATE TABLE IF NOT EXISTS `test_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `test_categories`
--

INSERT INTO `test_categories` (`id`, `category_name`) VALUES
(1, 'Laboratory'),
(2, 'X-Ray'),
(3, 'Drug Test');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `created_by` (`created_by`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `patient_id`, `total`, `created_by`, `created_at`) VALUES
(1, 3, '650.00', 3, '2026-02-13 07:09:45'),
(2, 4, '1180.00', 3, '2026-02-13 07:21:19'),
(3, 5, '530.00', 3, '2026-02-13 07:43:07'),
(4, 6, '300.00', 3, '2026-02-13 08:28:01'),
(5, 7, '650.00', 3, '2026-02-13 08:35:38'),
(6, 8, '650.00', 3, '2026-02-13 13:17:04'),
(7, 9, '650.00', 3, '2026-02-13 13:17:56'),
(8, 10, '530.00', 3, '2026-02-13 13:18:44'),
(9, 11, '830.00', 3, '2026-02-13 13:19:41'),
(10, 12, '1180.00', 3, '2026-02-13 13:20:35'),
(11, 13, '650.00', 3, '2026-02-13 13:21:28');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_tests`
--

DROP TABLE IF EXISTS `transaction_tests`;
CREATE TABLE IF NOT EXISTS `transaction_tests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `transaction_id` int NOT NULL,
  `test_id` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`),
  KEY `test_id` (`test_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `transaction_tests`
--

INSERT INTO `transaction_tests` (`id`, `transaction_id`, `test_id`, `price`) VALUES
(1, 1, 1, '300.00'),
(2, 1, 2, '350.00'),
(3, 2, 1, '300.00'),
(4, 2, 2, '350.00'),
(5, 2, 6, '530.00'),
(6, 3, 6, '530.00'),
(7, 4, 1, '300.00'),
(8, 5, 1, '300.00'),
(9, 5, 2, '350.00'),
(10, 6, 1, '300.00'),
(11, 6, 2, '350.00'),
(12, 7, 1, '300.00'),
(13, 7, 2, '350.00'),
(14, 8, 6, '530.00'),
(15, 9, 1, '300.00'),
(16, 9, 6, '530.00'),
(17, 10, 1, '300.00'),
(18, 10, 2, '350.00'),
(19, 10, 6, '530.00'),
(20, 11, 1, '300.00'),
(21, 11, 2, '350.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff') DEFAULT 'Staff',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`, `created_at`) VALUES
(3, 'kerrby', 'ker', '$2y$10$Mni.9.4x3wcCQaukbD7eNuvGJ4.b1ob36eqwRqciwLrgSPW3lBeTq', 'Admin', '2026-02-13 05:20:47'),
(4, 'danah', 'dan', '$2y$10$vwEM8EE712VRxMStQgkr4.whA38n1O5bRDljoJJE6.9nEsKY86E8m', 'Staff', '2026-02-13 05:21:06');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
