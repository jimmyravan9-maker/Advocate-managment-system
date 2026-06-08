-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 10, 2026 at 12:49 PM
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
-- Database: `court_case_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `admin_id` int(11) NOT NULL,
  `admin_first_name` varchar(50) NOT NULL,
  `admin_last_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `phone_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`admin_id`, `admin_first_name`, `admin_last_name`, `email`, `password`, `phone_no`) VALUES
(1, 'test', 'test', 'test@test', '$2y$10$TraCEh6Dmy74N9.JhDWxLO/XCTi45hZhFYUbKVyLLf8Ryvg/c3DTi', NULL),
(2, 'test2', 'test2', 'test2@test2', 'qwertyuio', 1234567890);

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `case_id` int(11) NOT NULL,
  `case_type` varchar(50) NOT NULL,
  `case_details` varchar(200) NOT NULL,
  `next_hearing_date` date DEFAULT NULL,
  `prev_hearing_date` date DEFAULT NULL,
  `case_status` varchar(50) NOT NULL,
  `court_name` varchar(50) DEFAULT NULL,
  `lawyer_id_assigned` int(11) NOT NULL,
  `lawyer_status` varchar(20) DEFAULT 'not yet accepted',
  `clientforcase_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`case_id`, `case_type`, `case_details`, `next_hearing_date`, `prev_hearing_date`, `case_status`, `court_name`, `lawyer_id_assigned`, `lawyer_status`, `clientforcase_id`) VALUES
(1, 'idk_type', 'random case details', '2012-12-12', '2011-11-11', 'pending', 'supreme court', 0, '', 0),
(2, 'murder', 'Murder of mr hritik from mumbai', '2011-12-12', '2010-12-12', 'pending', 'high court', 0, '', 0),
(3, 'test-type', 'test-details', '2011-12-12', '2010-12-12', 'pending', 'high court', 0, '', 0),
(4, 'test-type-updated', 'test-details', '2011-12-12', '2010-12-12', 'pending', 'high court', 0, '', 0),
(5, 'test-type', 'test-details', '2011-12-12', '2010-12-12', 'pending', 'high court', 0, '', 0),
(6, 'test-type', 'test-details', '2011-12-12', '2010-12-12', 'finished', 'high court', 0, '', 0),
(7, 'test-type', 'test-details', '2011-12-12', '2010-12-12', 'finished', 'high court', 0, '', 0),
(8, 'test-type', 'test-details', '2011-12-12', '2010-12-12', 'finished', 'high court', 0, '', 0),
(9, 'test-type', 'test-details', '2011-12-12', '2010-12-12', 'finished', 'high court', 0, '', 0),
(11, 'testing-add-case-feature', 'testing feature', NULL, NULL, 'pending', NULL, 9, 'not yet accepted', 3),
(12, 'dvs', 'vsd', NULL, NULL, 'pending', NULL, 7, 'not yet accepted', 5),
(13, 'adit', 'murder', NULL, NULL, 'pending', NULL, 10, 'accepted', 5),
(14, 'murder', 'khun', NULL, NULL, 'pending', NULL, 10, 'not yet accepted', 5);

-- --------------------------------------------------------

--
-- Table structure for table `case_invoices`
--

CREATE TABLE `case_invoices` (
  `case_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `image_proof` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `client_id` int(11) NOT NULL,
  `client_first_name` varchar(50) NOT NULL,
  `client_last_name` varchar(50) NOT NULL,
  `client_email` varchar(50) NOT NULL,
  `client_password` varchar(200) NOT NULL,
  `phone_no` int(11) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`client_id`, `client_first_name`, `client_last_name`, `client_email`, `client_password`, `phone_no`, `address`) VALUES
(1, 'testclient', 'clienttest', 'test@testclient', '$2y$10$opHKtn0ZmDD6YfgX8nONje4OyBineFj01lvjXspvtjufOPm/n1vX.', NULL, NULL),
(2, 'test', 'test', 'test@test', '$2y$10$Iqa4IJuL0ibFdEQM8MvCy.w9zYRl7IVFJnhdtz7tU/ZR9PNb4NM9W', NULL, NULL),
(3, 'test12', 'test12', 'test12@test12', '$2y$10$cR1MpwRFgGjJiKY93UmDI.fWdZFqDxl3.TYieX2JlNNL79JRrfCP2', 101010, 'test-address testing update info'),
(4, 'test123', 'test1212', 'test11', '$2y$10$dUnFEsSM0dDqEfxiVNq8x.JCd.L.E/catCF3vq0keGsh2iLeqLusi', NULL, NULL),
(5, 'mayour', 'son', 'Example@gmail.com', '$2y$10$nr0B1x.osUBc6zLn8ugEU.mvP/LaedrlizDfVCqrxD3MnNLBYKuBO', NULL, NULL),
(6, 'mayour', 'son', 'f@gmail.com', '$2y$10$hBLroqM3UZU8JmFf0F06K.Yk7bWEaOMHe3R5xj2BedRiFcUtn5ZoK', NULL, NULL),
(7, 'Aryan', 'Rithe', 'aryan@gmail.com', '@newpass', 1234567890, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `client_notifications`
--

CREATE TABLE `client_notifications` (
  `client_id` int(11) NOT NULL,
  `notification` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(200) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `Case_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`feedback_id`, `feedback_content`, `user_name`, `Case_id`) VALUES
(1, 'This is a random feedback , generated for testing', 'Random user', NULL),
(2, 'This is a random feedback generated for testing again.', 'random user 2', NULL),
(3, 'This is a random feedback generated for testing again.', 'random user 2', NULL),
(4, 'This is a random feedback generated for testing again.', 'random user 2', NULL),
(5, 'This is a random feedback generated for testing again.', 'random user 2', NULL),
(6, 'This is a random feedback generated for testing again.', 'random user 2', NULL),
(7, 'This is a random feedback generated for testing again.', 'random user 2', NULL),
(8, 'random feedback', 'testuser', NULL),
(9, 'ok good', 'aditya', 1),
(10, 'rgrrvrrf4', 'adityh', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `invoice_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `retainer` decimal(10,2) NOT NULL,
  `hearing` decimal(10,2) NOT NULL,
  `consulting` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`invoice_id`, `lawyer_id`, `retainer`, `hearing`, `consulting`) VALUES
(1, 11, 2000.00, 4543.00, 4554.00);

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_login`
--

CREATE TABLE `lawyer_login` (
  `lawyer_id` int(11) NOT NULL,
  `lawyer_first_name` varchar(50) NOT NULL,
  `lawyer_last_name` varchar(50) NOT NULL,
  `lawyer_email` varchar(50) NOT NULL,
  `lawyer_password` varchar(200) NOT NULL,
  `lawyer_phone_no` int(11) DEFAULT NULL,
  `lawyer_city` varchar(100) DEFAULT NULL,
  `lawyer_address` varchar(200) DEFAULT NULL,
  `lawyer_rating` int(11) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `lawyer_image` blob DEFAULT NULL,
  `image_type` varchar(23) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lawyer_login`
--

INSERT INTO `lawyer_login` (`lawyer_id`, `lawyer_first_name`, `lawyer_last_name`, `lawyer_email`, `lawyer_password`, `lawyer_phone_no`, `lawyer_city`, `lawyer_address`, `lawyer_rating`, `specialization`, `lawyer_image`, `image_type`) VALUES
(11, 'Aditya', 'chavan', 'aditya@gmail.com', 'abcd', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_notifications`
--

CREATE TABLE `lawyer_notifications` (
  `lawyer_id` int(11) NOT NULL,
  `notification` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notif_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `case_type` varchar(100) NOT NULL,
  `case_detail` text NOT NULL,
  `accepted_status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `invoice_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `upi_id` varchar(256) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `referral_code` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`invoice_id`, `client_id`, `lawyer_id`, `name`, `phone`, `email`, `upi_id`, `transaction_id`, `referral_code`, `created_at`) VALUES
(7, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '', '', '2024-10-20 08:34:18'),
(8, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '', '', '2024-10-20 08:34:24'),
(9, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '11111111133', '', '2024-10-20 08:37:37'),
(10, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '11111111133', '', '2024-10-20 08:46:48'),
(11, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '11111111133', '', '2024-10-20 08:47:11'),
(12, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '11111111133', '', '2024-10-20 08:59:29'),
(13, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '11111111133', '', '2024-10-20 09:01:37'),
(14, 7, 0, 'adityh', '+911234567890', 'anilchavanac5@gmail.com', 'hhruhbrnun@sbi', '11111111133', '', '2024-10-20 09:03:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`case_id`);

--
-- Indexes for table `case_invoices`
--
ALTER TABLE `case_invoices`
  ADD KEY `foreign_key_to_case_id` (`case_id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`invoice_id`),
  ADD KEY `lawyer_id` (`lawyer_id`);

--
-- Indexes for table `lawyer_login`
--
ALTER TABLE `lawyer_login`
  ADD PRIMARY KEY (`lawyer_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notif_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `lawyer_id` (`lawyer_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`invoice_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `lawyer_id` (`lawyer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `case_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lawyer_login`
--
ALTER TABLE `lawyer_login`
  MODIFY `lawyer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `case_invoices`
--
ALTER TABLE `case_invoices`
  ADD CONSTRAINT `foreign_key_to_case_id` FOREIGN KEY (`case_id`) REFERENCES `cases` (`case_id`);

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer_login` (`lawyer_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer_login` (`lawyer_id`) ON DELETE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
