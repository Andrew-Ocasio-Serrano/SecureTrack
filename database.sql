-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 10:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `security_incidents_db`
--
CREATE DATABASE IF NOT EXISTS security_incidents_db;
USE security_incidents_db;
-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(2, 'Malware'),
(1, 'Phishing'),
(4, 'Policy Violation'),
(3, 'Unauthorized Access');

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `incident_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `severity` enum('Low','Medium','High','Critical') NOT NULL,
  `status` enum('Open','Investigating','Resolved') NOT NULL DEFAULT 'Open',
  `date_reported` datetime NOT NULL DEFAULT current_timestamp(),
  `evidence_image` varchar(255) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidents`
--

INSERT INTO `incidents` (`incident_id`, `title`, `description`, `severity`, `status`, `date_reported`, `evidence_image`, `category_id`, `user_id`) VALUES
(1, 'Suspicious Email Campaign', 'Employees received phishing emails pretending to be IT support.', 'High', 'Open', '2026-11-17 18:32:10', NULL, 1, 1),
(2, 'Fake Login Portal', 'User was directed to a fraudulent login page.', 'Medium', 'Investigating', '2026-11-17 18:32:10', NULL, 1, 2),
(3, 'Malware Infection Detected', 'Endpoint protection detected malicious software.', 'High', 'Open', '2026-11-17 18:32:10', NULL, 2, 3),
(4, 'Unauthorized Login Attempt', 'Several failed login attempts from an unknown IP address.', 'Medium', 'Investigating', '2026-11-17 18:32:10', NULL, 3, 1),
(5, 'Policy Violation Reported', 'Employee installed unapproved software on a company device.', 'Low', 'Open', '2026-11-17 18:32:10', NULL, 4, 2),
(6, 'Sensitive Data Shared', 'Confidential information was shared through an unauthorized channel.', 'Critical', 'Resolved', '2026-11-17 18:32:10', NULL, 4, 3),
(11, 'USB Found', 'This USB was found in the floor, specifically in the lobby.', 'High', 'Investigating', '2026-12-13 22:14:23', 'incident_6b1f5f0fef229.png', 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `full_name`) VALUES
(1, 'ricosi', '$2y$10$okp3pvgAZ7SCY/L22S4.NeL/PvsF9BH/wYXSalAuvSxouBgltP1U6', 'Rico Simon'),
(2, 'mumbi', '$2y$10$LFApthfyCzuTJjI9qDpDnuPsqFrwZX6B2o9RhS4oXFB5OE2PxjBGK', 'Mum Bilon'),
(3, 'Popiv', '$2y$10$5SD.a8zISDi0.07dFdcJBOXS2vWmD3D7r1pR0.BJlgNAc.3RAXL.K', 'Pop Vicus'),
(4, 'andrewsito', '$2y$10$FtdxERaXbs4mmkmzGZQPseRjA04tTHj0miwsT5EEaYXQbyQgLVrBy', 'Andrew Ocasio Serrano');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`incident_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `incident_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `incidents_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `incidents_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
