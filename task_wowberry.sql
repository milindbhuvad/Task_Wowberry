-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2025 at 08:22 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `task_wowberry`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit`
--

CREATE TABLE `audit` (
  `audit_id` int(11) NOT NULL,
  `table_name` varchar(50) NOT NULL,
  `record_id` int(11) NOT NULL,
  `field_name` varchar(50) NOT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `changed_by_user_id` int(11) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `audit`
--

INSERT INTO `audit` (`audit_id`, `table_name`, `record_id`, `field_name`, `old_value`, `new_value`, `changed_by_user_id`, `changed_at`) VALUES
(1, 'Entries', 1, 'Status', 'Created', 'Active', 1, '2025-12-29 18:30:12'),
(2, 'Entries', 1, 'account_name', '1234', '12345', 1, '2025-12-29 18:30:28'),
(3, 'Entries', 2, 'is_deleted', 'FALSE', 'TRUE', 1, '2025-12-30 18:17:35'),
(4, 'Users', 2, 'is_active', '1', '0', 1, '2025-12-30 18:31:03'),
(5, 'Users', 6, 'is_active', '1', '0', 1, '2025-12-30 19:12:57'),
(6, 'Users', 7, 'Status', 'Created', 'Active', NULL, '2025-12-30 19:13:33'),
(7, 'Entries', 2, 'Status', 'Created', 'Active', 1, '2025-12-30 19:18:21');

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE `entries` (
  `entry_id` int(11) NOT NULL,
  `account_name` varchar(100) NOT NULL,
  `narration` text DEFAULT NULL,
  `currency` varchar(3) DEFAULT 'USD',
  `credit` decimal(15,2) DEFAULT 0.00,
  `debit` decimal(15,2) DEFAULT 0.00,
  `created_by_user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`entry_id`, `account_name`, `narration`, `currency`, `credit`, `debit`, `created_by_user_id`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, '12345', 'Test Narration', 'USD', '200.00', '100.00', 1, '2025-12-29 18:30:12', '2025-12-29 18:30:28', 0),
(2, '11111', 'Narration Text', 'INR', '5.00', '10.00', 1, '2025-12-30 19:18:21', '2025-12-30 19:18:21', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `login_id` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `login_id`, `password_hash`, `full_name`, `is_active`, `created_at`) VALUES
(1, 'milind', '$2y$10$YvvUk7bfMnh/EgI5cPHfyuREXHq4J5NkOry3XRS45b8D0lwnOogsO', 'Milind N Bhuvad', 1, '2025-12-29 18:17:06'),
(2, 'Test', '$2y$10$ddmoe5eSzdioVQERY5gEuuhNhtCqM9QjezcarL2MeWRfxSgoGAVny', 'Test', 0, '2025-12-30 18:16:49'),
(4, 'Test12', '$2y$10$LII2pQOEtF.H/ovWE2vxDOCJj5D6wgTJYn2VyPPrOY5nRs9lAG8iO', 'Test', 0, '2025-12-30 18:41:52'),
(6, 'Test123', '$2y$10$Ts7NL.d6XrZf3qjShmbWzuCYLiovh0jrTvadEz0.7M2bqr.5.AEUe', 'Test', 0, '2025-12-30 19:03:05'),
(7, 'milind_bhuvad', '$2y$10$9gjSkSk85JC3Z39jM0iIMuwp3mVRkC23NUhu2iCOjmmnjz1b8l3jW', 'Milind Bhuvad', 1, '2025-12-30 19:13:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit`
--
ALTER TABLE `audit`
  ADD PRIMARY KEY (`audit_id`),
  ADD KEY `changed_by_user_id` (`changed_by_user_id`);

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`entry_id`),
  ADD KEY `created_by_user_id` (`created_by_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `login_id` (`login_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit`
--
ALTER TABLE `audit`
  MODIFY `audit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `entry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit`
--
ALTER TABLE `audit`
  ADD CONSTRAINT `audit_ibfk_1` FOREIGN KEY (`changed_by_user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `entries`
--
ALTER TABLE `entries`
  ADD CONSTRAINT `entries_ibfk_1` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
