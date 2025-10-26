-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2024 at 02:56 PM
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
-- Database: `vrrh`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `RegistrationDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `role`, `Username`, `Password`, `Email`, `RegistrationDate`) VALUES
(1, 'admin', 'nygil83', 'Nygil@83', 'nygilbinoy83@gmail.com', '2024-08-28 09:04:58');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `shop_id` int(10) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `shop_name` varchar(50) NOT NULL,
  `rating_value` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `comments` text DEFAULT NULL,
  `review_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `shop_id`, `Username`, `shop_name`, `rating_value`, `email`, `comments`, `review_date`) VALUES
(1, 28, 'nygil84', 'TATA CS', 3, 'nygilbinoy83@gmail.com', 'Satisfied with the service. Prompt response and professional mechanics.', '2024-09-21 13:05:10'),
(2, 28, 'nygil84', 'TATA CS', 4, 'nygilbinoy83@gmail.com', 'Overall experience was good. The mechanics were knowledgeable and explained the repairs clearly.', '2024-09-21 13:05:10'),
(3, 28, 'sonet', 'TATA CS', 2, 'sonetshaji5@gmail.com', 'Needs improvement in waiting time.', '2024-09-21 13:05:10'),
(4, 28, 'nygil84', 'TATA CS', 1, 'nygilbinoy83@gmail.com', 'Disappointed with the recent service.', '2024-10-14 12:30:54'),
(5, 28, 'nygil83', 'TATA CS', 5, 'nygilbinoy83@gmail.com', 'Would definitely return to TATA CS for future car repairs. Great customer service!', '2024-10-15 21:30:38');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `inquiry_id` int(11) NOT NULL,
  `role` enum('user','shop') NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` varchar(100) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`inquiry_id`, `role`, `user_id`, `subject`, `name`, `email`, `message`, `created_at`, `status`) VALUES
(1, 'shop', 28, 'Technical Support', 'Jane Smith', 'janesmith@example.com', 'I need help with...', '2024-10-16 20:44:20', 'pending'),
(2, 'user', 4, 'Product Inquiry', 'John Doe', 'johndoe@example.com', 'I have a question about your product...', '2024-10-16 20:44:20', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `mechanics`
--

CREATE TABLE `mechanics` (
  `mechanic_id` int(10) NOT NULL,
  `shop_id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(100) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanics`
--

INSERT INTO `mechanics` (`mechanic_id`, `shop_id`, `name`, `email`, `status`, `mobile`, `password`) VALUES
(1, 15, 'John Doe', 'johndoe@gmail.com', 'busy', '9876543210', '$2y$10$CpSsivb/K5bLIgG6Ct/zUOoYoNpw6Gcwwq0gbr8IKsde9EscvSiEO'),
(2, 15, 'Jane Smith', '', 'busy', '8765432109', ''),
(3, 15, 'Robert Brown', '', 'busy', '7654321098', ''),
(4, 15, 'Michael Johnson', '', 'busy', '6543210987', ''),
(5, 7, 'Emily Davis', '', 'busy', '5432109876', ''),
(6, 46, 'sourav', 'sourav@gmail.com', 'busy', '8907654321', '$2y$10$llp1jVJxFmQWFnVByay4m.JF.nEznli71kg7kG3xBu3ymZvEYl6Li'),
(7, 7, 'adam', 'adam@gmail.com', 'busy', '0987654321', '$2y$10$llp1jVJxFmQWFnVByay4m.JF.nEznli71kg7kG3xBu3ymZvEYl6Li');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `mechanic_id` int(10) NOT NULL,
  `request_id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `response_id` int(11) NOT NULL,
  `admin_id` int(10) NOT NULL,
  `feedback_id` int(11) DEFAULT NULL,
  `response_text` text DEFAULT NULL,
  `item_type` varchar(200) NOT NULL,
  `response_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `responses`
--

INSERT INTO `responses` (`response_id`, `admin_id`, `feedback_id`, `response_text`, `item_type`, `response_date`) VALUES
(1, 1, NULL, 'ok i\'ll resolve it', 'inquiry', '2024-10-23 16:12:26'),
(2, 1, NULL, 'ok', 'inquiry', '2024-10-23 16:13:10');

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `request_id` int(11) NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `descriptions` text DEFAULT NULL,
  `fuel_type` varchar(250) DEFAULT 'Petrol',
  `number_name` varchar(100) DEFAULT NULL,
  `tyre_image` varchar(1000) DEFAULT NULL,
  `post_accident` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `delay_reason` varchar(255) NOT NULL,
  `response_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `delay_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `mechanic_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`request_id`, `shop_id`, `user_id`, `descriptions`, `fuel_type`, `number_name`, `tyre_image`, `post_accident`, `created_at`, `status`, `delay_reason`, `response_time`, `delay_time`, `mechanic_id`) VALUES
(1, 15, 1, NULL, 'petrol', NULL, NULL, NULL, '2024-10-18 08:21:47', 'assigned', '', '2024-10-25 15:55:00', '2024-10-26 16:41:07', 1),
(2, 15, 1, NULL, NULL, 'KL 69 7890,suv', NULL, NULL, '2024-10-18 08:24:02', 'assigned', '', '2024-10-25 15:55:00', '2024-10-26 16:41:07', 2),
(3, 15, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-19 11:37:17', 'assigned', '', '2024-10-25 15:56:00', '2024-10-26 16:41:07', 3),
(4, 15, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:42:55', 'assigned', '', '0000-00-00 00:00:00', '2024-10-26 16:41:07', 4),
(5, 15, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:43:13', 'completed', '', '0000-00-00 00:00:00', '2024-10-26 16:41:07', 5),
(6, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:44:23', 'pending', '', '2024-10-19 11:44:23', '2024-10-26 16:41:07', 0),
(7, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:49:33', 'pending', '', '2024-10-19 11:49:33', '2024-10-26 16:41:07', 0),
(8, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:52:19', 'pending', '', '2024-10-19 11:52:19', '2024-10-26 16:41:07', 0),
(9, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:52:30', 'pending', '', '2024-10-19 11:52:30', '2024-10-26 16:41:07', 0),
(10, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 11:52:47', 'pending', '', '2024-10-19 11:52:47', '2024-10-26 16:41:07', 0),
(11, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:01:36', 'pending', '', '2024-10-19 12:01:36', '2024-10-26 16:41:07', 0),
(12, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:03:19', 'pending', '', '2024-10-19 12:03:19', '2024-10-26 16:41:07', 0),
(13, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:07:51', 'pending', '', '2024-10-19 12:07:51', '2024-10-26 16:41:07', 0),
(14, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:10:06', 'pending', '', '2024-10-19 12:10:06', '2024-10-26 16:41:07', 0),
(15, 1, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:10:22', 'pending', '', '2024-10-19 12:10:22', '2024-10-26 16:41:07', 0),
(16, 49, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:17:54', 'pending', '', '2024-10-19 12:17:54', '2024-10-26 16:41:07', 0),
(17, 15, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 12:18:57', 'assigned', '', '0000-00-00 00:00:00', '2024-10-26 16:41:07', 0),
(18, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 13:15:56', 'pending', '', '2024-10-19 13:15:56', '2024-10-26 16:41:07', 0),
(19, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 13:16:40', 'pending', '', '2024-10-19 13:16:40', '2024-10-26 16:41:07', 0),
(20, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 13:17:28', 'pending', '', '2024-10-19 13:17:28', '2024-10-26 16:41:07', 0),
(21, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 14:05:43', 'pending', '', '2024-10-19 14:05:43', '2024-10-26 16:41:07', 0),
(22, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:03:17', 'pending', '', '2024-10-19 15:03:17', '2024-10-26 16:41:07', 0),
(23, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:07:10', 'pending', '', '2024-10-19 15:07:10', '2024-10-26 16:41:07', 0),
(24, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:07:16', 'pending', '', '2024-10-19 15:07:16', '2024-10-26 16:41:07', 0),
(25, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:08:31', 'pending', '', '2024-10-19 15:08:31', '2024-10-26 16:41:07', 0),
(26, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:09:23', 'pending', '', '2024-10-19 15:09:23', '2024-10-26 16:41:07', 0),
(27, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:20:34', 'pending', '', '2024-10-19 15:20:34', '2024-10-26 16:41:07', 0),
(28, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:22:39', 'pending', '', '2024-10-19 15:22:39', '2024-10-26 16:41:07', 0),
(29, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:24:13', 'pending', '', '2024-10-19 15:24:13', '2024-10-26 16:41:07', 0),
(30, 15, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:25:43', 'in-progress', 'bad weather', '0000-00-00 00:00:00', '2024-10-26 16:41:07', 1),
(31, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:27:05', 'pending', '', '2024-10-19 15:27:05', '2024-10-26 16:41:07', 0),
(32, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:27:19', 'pending', '', '2024-10-19 15:27:19', '2024-10-26 16:41:07', 0),
(33, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:27:32', 'pending', '', '2024-10-19 15:27:32', '2024-10-26 16:41:07', 0),
(34, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:28:35', 'pending', '', '2024-10-19 15:28:35', '2024-10-26 16:41:07', 0),
(35, 4, 1, NULL, NULL, NULL, NULL, 'breakdown', '2024-10-19 15:30:53', 'pending', '', '2024-10-19 15:30:53', '2024-10-26 16:41:07', 0),
(36, 46, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-19 15:56:58', 'assigned', '', '2024-10-28 06:00:00', '2024-10-26 16:41:07', 0),
(37, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-19 15:57:47', 'pending', '', '2024-10-19 15:57:47', '2024-10-26 16:41:07', 0),
(38, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-19 16:03:46', 'pending', '', '2024-10-19 16:03:46', '2024-10-26 16:41:07', 0),
(39, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 10:50:27', 'pending', '', '2024-10-20 10:50:27', '2024-10-26 16:41:07', 0),
(40, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 10:53:59', 'pending', '', '2024-10-20 10:53:59', '2024-10-26 16:41:07', 0),
(41, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 10:56:00', 'pending', '', '2024-10-20 10:56:00', '2024-10-26 16:41:07', 0),
(42, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 10:56:22', 'pending', '', '2024-10-20 10:56:22', '2024-10-26 16:41:07', 0),
(43, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:00:03', 'pending', '', '2024-10-20 11:00:03', '2024-10-26 16:41:07', 0),
(44, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:11:58', 'pending', '', '2024-10-20 11:11:58', '2024-10-26 16:41:07', 0),
(45, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:12:39', 'pending', '', '2024-10-20 11:12:39', '2024-10-26 16:41:07', 0),
(46, 24, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:17:10', 'pending', '', '2024-10-20 11:17:10', '2024-10-26 16:41:07', 0),
(47, 24, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:21:00', 'pending', '', '2024-10-20 11:21:00', '2024-10-26 16:41:07', 0),
(48, 15, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:23:32', 'assigned', '', '0000-00-00 00:00:00', '2024-10-26 16:41:07', 0),
(49, 24, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:25:25', 'pending', '', '2024-10-20 11:25:25', '2024-10-26 16:41:07', 0),
(50, 24, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:26:19', 'pending', '', '2024-10-20 11:26:19', '2024-10-26 16:41:07', 0),
(51, 24, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-20 11:26:42', 'pending', '', '2024-10-20 11:26:42', '2024-10-26 16:41:07', 0),
(52, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-21 04:46:12', 'pending', '', '2024-10-21 04:46:12', '2024-10-26 16:41:07', 0),
(53, 56, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-21 05:01:47', 'pending', '', '2024-10-21 05:01:47', '2024-10-26 16:41:07', 0),
(54, 46, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-28 05:43:52', 'pending', '', '2024-10-28 05:43:52', '2024-10-28 05:43:52', 0),
(55, 46, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-28 05:45:07', 'pending', '', '2024-10-28 05:45:07', '2024-10-28 05:45:07', 0),
(56, 46, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-28 17:55:14', 'pending', '', '2024-10-28 17:55:14', '2024-10-28 17:55:14', 0),
(57, 1, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 06:44:28', 'pending', '', '2024-10-29 06:44:28', '2024-10-29 06:44:28', 0),
(58, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 06:56:38', 'pending', '', '2024-10-29 06:56:38', '2024-10-29 06:56:38', 0),
(59, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:00:07', 'pending', '', '2024-10-29 07:00:07', '2024-10-29 07:00:07', 0),
(60, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:00:56', 'pending', '', '2024-10-29 07:00:56', '2024-10-29 07:00:56', 0),
(61, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:01:23', 'pending', '', '2024-10-29 07:01:23', '2024-10-29 07:01:23', 0),
(62, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:02:05', 'pending', '', '2024-10-29 07:02:05', '2024-10-29 07:02:05', 0),
(63, 4, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:04:39', 'pending', '', '2024-10-29 07:04:39', '2024-10-29 07:04:39', 0),
(64, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:06:54', 'pending', '', '2024-10-29 07:06:54', '2024-10-29 07:06:54', 0),
(65, 8, 1, NULL, NULL, NULL, NULL, NULL, '2024-10-29 07:10:27', 'pending', '', '2024-10-29 07:10:27', '2024-10-29 07:10:27', 0),
(66, 8, 1, 'LOW FUEL', 'Petrol', '', NULL, '', '2024-10-29 07:11:05', 'pending', '', '2024-10-29 07:11:05', '2024-10-29 07:11:05', 0),
(67, 8, 1, 'LOW FUEL', 'Petrol', '', NULL, '', '2024-10-29 07:12:06', 'pending', '', '2024-10-29 07:12:06', '2024-10-29 07:12:06', 0),
(68, 4, 1, 'tow ', '', 'suv kl24 B 2024', NULL, 'breakdown', '2024-10-29 07:19:19', 'pending', '', '2024-10-29 07:19:19', '2024-10-29 07:19:19', 0),
(69, 7, 1, ';klh', '', '', NULL, '', '2024-10-29 07:23:27', 'completed', '', '2024-10-29 07:23:27', '2024-10-29 07:23:27', 5),
(70, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:27:06', 'completed', '', '2024-10-29 07:27:06', '2024-10-29 07:27:06', 5),
(71, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:28:07', 'completed', '', '2024-10-29 07:28:07', '2024-10-29 07:28:07', 5),
(72, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:28:56', 'completed', '', '2024-10-29 07:28:56', '2024-10-29 07:28:56', 5),
(73, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:29:47', 'completed', '', '2024-10-29 07:29:47', '2024-10-29 07:29:47', 5),
(74, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:31:15', 'completed', '', '2024-10-29 07:31:15', '2024-10-29 07:31:15', 5),
(75, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:34:28', 'completed', '', '2024-10-29 07:34:28', '2024-10-29 07:34:28', 5),
(76, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:50:19', 'completed', '', '2024-10-29 07:50:19', '2024-10-29 07:50:19', 5),
(77, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:52:08', 'completed', '', '2024-10-29 07:52:08', '2024-10-29 07:52:08', 5),
(78, 7, 1, 'flat tyre', '', '', NULL, '', '2024-10-29 07:54:10', 'assigned', '', '2024-10-29 07:54:10', '2024-10-29 07:54:10', 0),
(79, 7, 1, 'flat tyre', '', '', '672095035d1c2_level0-Page-8.drawio.png', '', '2024-10-29 07:55:55', 'completed', '', '0000-00-00 00:00:00', '2024-10-29 07:55:55', 7),
(80, 31, 1, 'ww', '', '', NULL, '', '2024-10-29 07:56:50', 'pending', '', '2024-10-29 07:56:50', '2024-10-29 07:56:50', 0),
(81, 31, 1, 'ww', '', '', NULL, '', '2024-10-29 08:01:36', 'pending', '', '2024-10-29 08:01:36', '2024-10-29 08:01:36', 0),
(82, 31, 1, 'ww', '', '', NULL, '', '2024-10-29 08:03:06', 'pending', '', '2024-10-29 08:03:06', '2024-10-29 08:03:06', 0),
(83, 31, 1, 'jgoyf', '', '', NULL, '', '2024-10-29 08:07:36', 'pending', '', '2024-10-29 08:07:36', '2024-10-29 08:07:36', 0),
(84, 31, 1, 'jgoyf', '', '', NULL, '', '2024-10-29 08:08:36', 'pending', '', '2024-10-29 08:08:36', '2024-10-29 08:08:36', 0),
(85, 31, 1, 'glo', '', '', NULL, '', '2024-10-29 08:09:14', 'pending', '', '2024-10-29 08:09:14', '2024-10-29 08:09:14', 0),
(86, 31, 1, 'gkk', '', '', NULL, '', '2024-10-29 08:10:33', 'pending', '', '2024-10-29 08:10:33', '2024-10-29 08:10:33', 0),
(87, 31, 1, 'ugifi7', '', '', NULL, '', '2024-10-29 08:11:37', 'pending', '', '2024-10-29 08:11:37', '2024-10-29 08:11:37', 0),
(88, 31, 1, 'ugifi7', '', '', NULL, '', '2024-10-29 08:13:33', 'pending', '', '2024-10-29 08:13:33', '2024-10-29 08:13:33', 0),
(89, 31, 1, 'goug', '', '', NULL, '', '2024-10-29 08:18:48', 'pending', '', '2024-10-29 08:18:48', '2024-10-29 08:18:48', 0),
(90, 31, 1, 'goug', '', '', NULL, '', '2024-10-29 08:24:39', 'pending', '', '2024-10-29 08:24:39', '2024-10-29 08:24:39', 0),
(91, 31, 1, 'kg', '', '', NULL, '', '2024-10-29 08:24:59', 'pending', '', '2024-10-29 08:24:59', '2024-10-29 08:24:59', 0);

-- --------------------------------------------------------

--
-- Table structure for table `shopowners`
--

CREATE TABLE `shopowners` (
  `shop_id` int(10) NOT NULL,
  `shop_name` varchar(100) NOT NULL,
  `owner_name` varchar(150) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `locality` enum('Nedumkandam','Kallar','Kattappana','Erattayar','Thookkupalam','Vettikuzhakavala') NOT NULL,
  `service_type` enum('Breakdown Assistance','Flat Tyres','Fuel Delivery','Tow Trucking','Taxi Service') NOT NULL,
  `vehicle_type` enum('two_wheeler','three_wheeler','four_wheeler') DEFAULT NULL,
  `mechanics` int(11) NOT NULL,
  `is_authorized` enum('authorized','unauthorized') NOT NULL DEFAULT 'unauthorized',
  `registration_date` datetime DEFAULT current_timestamp(),
  `availability` enum('available','not-available','busy') DEFAULT 'available',
  `registration_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `vehicle_name` varchar(50) DEFAULT NULL,
  `status` varchar(150) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shopowners`
--

INSERT INTO `shopowners` (`shop_id`, `shop_name`, `owner_name`, `Password`, `email`, `mobile`, `locality`, `service_type`, `vehicle_type`, `mechanics`, `is_authorized`, `registration_date`, `availability`, `registration_status`, `vehicle_name`, `status`) VALUES
(1, 'Asif Auto Works', 'Asif Muhammed', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'asifmuhammed@gmail.com', '9876543210', 'Kattappana', 'Breakdown Assistance', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(2, 'Roy Motors', 'Thomas Roy', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'thomasroy@gmail.com', '9847536210', 'Nedumkandam', 'Flat Tyres', 'two_wheeler', 2, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(3, 'Arun Service Center', 'Arun Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'arunkumar@gmail.com', '9123456780', 'Kallar', 'Fuel Delivery', NULL, 1, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(4, 'Mechanic Mathew', 'Mathew Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'mathewjoseph@gmail.com', '8907654321', 'Erattayar', 'Tow Trucking', 'four_wheeler', 4, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(5, 'Rani Tyre Shop', 'Rani Pillai', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'ranipillai@gmail.com', '9876501234', 'Thookkupalam', 'Taxi Service', 'four_wheeler', 0, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', 'skoda slavia', 'active'),
(6, 'Vineeth Auto Garage', 'Vineeth Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'vineethnair@gmail.com', '8765439870', 'Vettikuzhakavala', 'Breakdown Assistance', 'two_wheeler', 1, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(7, 'Suresh Repair Shop', 'Suresh Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'sureshmenon@gmail.com', '9087651234', 'Kattappana', 'Flat Tyres', 'four_wheeler', -10, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'busy'),
(8, 'Auto Care', 'Joseph Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'josephthomas@gmail.com', '7890654321', 'Nedumkandam', 'Fuel Delivery', NULL, 3, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(9, 'Bike Fix', 'Gokul Das', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'gokuldas@gmail.com', '9870543210', 'Kallar', 'Tow Trucking', 'two_wheeler', 1, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', NULL, 'active'),
(10, 'Wheel Works', 'Anu George', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'anugeorge@gmail.com', '8097654321', 'Erattayar', 'Taxi Service', 'three_wheeler', 2, 'unauthorized', '2024-10-16 21:08:11', 'available', 'Approved', 'skoda slavia', 'active'),
(11, 'Jose Auto Repairs', 'Jose Paul', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'josepaul@gmail.com', '9876543211', 'Nedumkandam', 'Breakdown Assistance', 'two_wheeler', 2, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(12, 'Kumar Tyre Center', 'Kumar Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'kumarnair@gmail.com', '9876543212', 'Kallar', 'Flat Tyres', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(13, 'Mechanic Mini', 'Mini Mathew', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'minimathew@gmail.com', '9876543213', 'Kattappana', 'Fuel Delivery', NULL, 1, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(14, 'Auto Solutions', 'Rajeev Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'rajeevmenon@gmail.com', '9876543214', 'Erattayar', 'Tow Trucking', 'two_wheeler', 4, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(15, 'Express Garage', 'Maya Pillai', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'mayapillai@gmail.com', '9876543215', 'Thookkupalam', 'Taxi Service', 'four_wheeler', 0, 'authorized', '2024-10-16 21:11:29', 'busy', 'Approved', 'skoda slavia', 'active'),
(16, 'Ajith Motors', 'Ajith Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'ajithkumar@gmail.com', '9876543216', 'Vettikuzhakavala', 'Breakdown Assistance', 'three_wheeler', 1, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(17, 'Fast Fix', 'Priya Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'priyan Nair@gmail.com', '9876543217', 'Nedumkandam', 'Flat Tyres', 'two_wheeler', 2, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(18, 'Vehicle Care', 'Sreejith Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'sreejithmenon@gmail.com', '9876543218', 'Kallar', 'Fuel Delivery', NULL, 3, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(19, 'Roadside Assist', 'Deepa Paul', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'deepaul@gmail.com', '9876543219', 'Kattappana', 'Tow Trucking', 'three_wheeler', 1, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(20, 'Mobile Mechanic', 'Manu Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'manunair@gmail.com', '9876543220', 'Erattayar', 'Taxi Service', 'two_wheeler', 4, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', 'skoda slavia', 'active'),
(21, 'George Garage', 'George Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'georgejoseph@gmail.com', '9876543221', 'Thookkupalam', 'Breakdown Assistance', 'four_wheeler', 2, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(22, 'Quick Service', 'Anoop Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'anoopkumar@gmail.com', '9876543222', 'Vettikuzhakavala', 'Flat Tyres', 'three_wheeler', 1, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(23, 'Expert Repairs', 'Reshma Pillai', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'reshmapillai@gmail.com', '9876543223', 'Nedumkandam', 'Fuel Delivery', NULL, 2, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(24, 'Tyre World', 'Jayan Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'jayanthomas@gmail.com', '9876543224', 'Kallar', 'Tow Trucking', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(25, 'Auto Care Center', 'Sheela Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'sheelamenon@gmail.com', '9876543225', 'Kattappana', 'Taxi Service', 'three_wheeler', 1, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', 'skoda slavia', 'active'),
(26, 'Best Service', 'Rahul Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'rahulnair@gmail.com', '9876543226', 'Erattayar', 'Breakdown Assistance', 'two_wheeler', 4, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(27, 'Reliable Repairs', 'Bindu Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'bindukumar@gmail.com', '9876543227', 'Thookkupalam', 'Flat Tyres', 'four_wheeler', 2, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(28, 'Super Service', 'Vinod Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'vinodmenon@gmail.com', '9876543228', 'Vettikuzhakavala', 'Fuel Delivery', NULL, 1, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(29, 'Top Mechanics', 'Jisha Paul', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'jishapaul@gmail.com', '9876543229', 'Nedumkandam', 'Tow Trucking', 'two_wheeler', 2, 'authorized', '2024-10-16 21:11:29', 'available', 'Approved', NULL, 'active'),
(30, 'City Auto', 'Nithin Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'nithinthomas@gmail.com', '9876543230', 'Kallar', 'Taxi Service', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:11:29', 'available', 'Approved', 'skoda slavia', 'active'),
(31, 'Sunrise Auto', 'Anjali Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'anjalinair@gmail.com', '9876543231', 'Nedumkandam', 'Breakdown Assistance', 'four_wheeler', 3, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(32, 'Mechanic Manoj', 'Manoj Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'manojkumar@gmail.com', '9876543232', 'Kallar', 'Flat Tyres', 'two_wheeler', 2, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(33, 'Fix It Fast', 'Leena Pillai', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'leenapillai@gmail.com', '9876543233', 'Kattappana', 'Fuel Delivery', NULL, 1, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(34, 'Road Runner', 'Sooraj Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'soorajmenon@gmail.com', '9876543234', 'Erattayar', 'Tow Trucking', 'four_wheeler', 4, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(35, 'Reliable Auto', 'Reena Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'reenajoseph@gmail.com', '9876543235', 'Thookkupalam', 'Taxi Service', 'two_wheeler', 2, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', 'skoda slavia', 'active'),
(36, 'Premier Motors', 'Pradeep Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'pradeepnair@gmail.com', '9876543236', 'Vettikuzhakavala', 'Breakdown Assistance', 'three_wheeler', 1, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(37, 'Expert Auto', 'Smitha Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'smithakumar@gmail.com', '9876543237', 'Nedumkandam', 'Flat Tyres', 'four_wheeler', 2, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(38, 'Quality Service', 'Dileep Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'dileepmenon@gmail.com', '9876543238', 'Kallar', 'Fuel Delivery', NULL, 3, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(39, 'On Time Service', 'Teena Paul', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'teenapaul@gmail.com', '9876543239', 'Kattappana', 'Tow Trucking', 'three_wheeler', 1, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(40, 'City Garage', 'Jithin Jose', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'jithinjose@gmail.com', '9876543240', 'Erattayar', 'Taxi Service', 'four_wheeler', 4, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', 'skoda slavia', 'active'),
(41, 'Five Star Auto', 'Neena Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'neenathomas@gmail.com', '9876543241', 'Thookkupalam', 'Breakdown Assistance', 'two_wheeler', 2, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(42, 'Super Fast Fix', 'Renjith Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'renjithkumar@gmail.com', '9876543242', 'Vettikuzhakavala', 'Flat Tyres', 'three_wheeler', 1, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(43, 'Perfect Service', 'Anu Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'anujjoseph@gmail.com', '9876543243', 'Nedumkandam', 'Fuel Delivery', NULL, 2, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(44, 'AAA Auto', 'Salim Muhammed', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'salimmuhammed@gmail.com', '9876543244', 'Kallar', 'Tow Trucking', 'two_wheeler', 3, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(45, 'Best Fix', 'Susan Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'susanthomas@gmail.com', '9876543245', 'Kattappana', 'Taxi Service', 'three_wheeler', 1, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', 'skoda slavia', 'active'),
(46, 'Highway Assist', 'Vishnu Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'vishnunair@gmail.com', '9876543246', 'Erattayar', 'Breakdown Assistance', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(47, 'Tyre Experts', 'Lissy Mathew', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'lissymathew@gmail.com', '9876543247', 'Thookkupalam', 'Flat Tyres', 'two_wheeler', 2, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(48, 'Mobile Tyre Service', 'Binoy Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'binoykumar@gmail.com', '9876543248', 'Vettikuzhakavala', 'Fuel Delivery', NULL, 1, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(49, 'Reliable Rescue', 'Jyothi Pillai', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'jyothipillai@gmail.com', '9876543249', 'Nedumkandam', 'Tow Trucking', 'four_wheeler', 2, 'authorized', '2024-10-16 21:12:57', 'available', 'Approved', NULL, 'active'),
(50, 'Auto Doc', 'Sajan Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'sajanjoseph@gmail.com', '9876543250', 'Kallar', 'Taxi Service', 'two_wheeler', 3, 'unauthorized', '2024-10-16 21:12:57', 'available', 'Approved', 'skoda slavia', 'active'),
(51, 'Apex Auto', 'Aby Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'abythomas@gmail.com', '9876543251', 'Nedumkandam', 'Breakdown Assistance', 'three_wheeler', 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(52, 'Mechanic Midhun', 'Midhun Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'midhunnair@gmail.com', '9876543252', 'Kallar', 'Flat Tyres', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(53, 'Repair Right', 'Nisha Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'nishajoseph@gmail.com', '9876543253', 'Kattappana', 'Fuel Delivery', NULL, 1, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(54, 'Swift Service', 'Deepu Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'deepukumar@gmail.com', '9876543254', 'Erattayar', 'Tow Trucking', 'three_wheeler', 4, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(55, 'Auto Masters', 'Rekha Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'rekhamenon@gmail.com', '9876543255', 'Thookkupalam', 'Taxi Service', 'four_wheeler', 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', 'skoda slavia', 'active'),
(56, 'Prime Auto', 'Prasad Paul', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'prasadpaul@gmail.com', '9876543256', 'Vettikuzhakavala', 'Breakdown Assistance', 'two_wheeler', 1, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(57, 'Expert Fix', 'Sumi Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'suminair@gmail.com', '9876543257', 'Nedumkandam', 'Flat Tyres', 'three_wheeler', 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(58, 'Quality Motors', 'Dinesh Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'dineshkumar@gmail.com', '9876543258', 'Kallar', 'Fuel Delivery', NULL, 3, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(59, 'On Road Service', 'Tina Jose', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'tinajose@gmail.com', '9876543259', 'Kattappana', 'Tow Trucking', 'two_wheeler', 1, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(60, 'Urban Garage', 'Jishnu Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'jishnuthomas@gmail.com', '9876543260', 'Erattayar', 'Taxi Service', 'three_wheeler', 4, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', 'skoda slavia', 'active'),
(61, 'Four Wheel Drive', 'Neethu Mathew', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'neethumathew@gmail.com', '9876543261', 'Thookkupalam', 'Breakdown Assistance', 'four_wheeler', 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(62, 'Super Quick Fix', 'Renju Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'renjunair@gmail.com', '9876543262', 'Vettikuzhakavala', 'Flat Tyres', 'two_wheeler', 1, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(63, 'Perfect Fix', 'Anoop Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'anoopmenon@gmail.com', '9876543263', 'Nedumkandam', 'Fuel Delivery', NULL, 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(64, 'ABC Auto', 'Salman Joseph', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'salmanjoseph@gmail.com', '9876543264', 'Kallar', 'Tow Trucking', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(65, 'Best Care', 'Suja Paul', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'sujapaul@gmail.com', '9876543265', 'Kattappana', 'Taxi Service', 'two_wheeler', 1, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', 'skoda slavia', 'active'),
(66, 'Highway Rescue', 'Vimal Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'vimalkumar@gmail.com', '9876543266', 'Erattayar', 'Breakdown Assistance', 'three_wheeler', 4, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(67, 'Wheel Wizards', 'Liji Nair', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'lijinair@gmail.com', '9876543267', 'Thookkupalam', 'Flat Tyres', 'four_wheeler', 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(68, 'Mobile Repair Squad', 'Biju Menon', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'bijumenon@gmail.com', '9876543268', 'Vettikuzhakavala', 'Fuel Delivery', NULL, 1, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(69, 'Reliable Roadside', 'Jyothi Thomas', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'jyothithomas@gmail.com', '9876543269', 'Nedumkandam', 'Tow Trucking', 'three_wheeler', 2, 'authorized', '2024-10-16 21:15:02', 'available', 'Approved', NULL, 'active'),
(70, 'Auto Experts', 'Sajeev Kumar', '$2y$10$KOtSEIcVfab1ipgPw0jQMOsdgvlYDeRQpavEAB3g2hoajZuGsBhny', 'sajeevkumar@gmail.com', '9876543270', 'Kallar', 'Taxi Service', 'four_wheeler', 3, 'unauthorized', '2024-10-16 21:15:02', 'available', 'Approved', 'skoda slavia', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_id` int(10) NOT NULL,
  `role` varchar(40) NOT NULL DEFAULT 'user',
  `Username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile_no` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_id`, `role`, `Username`, `password`, `email`, `mobile_no`, `created_at`) VALUES
(1, 'user', 'nygil84', '$2y$10$veeAikD.jq9QNTE4AN0aRO30m0jkaNzGDL8.xIrLv066vfvwXfQAe', 'nygilbinoy83@gmail.com', '6282344288', '2024-08-28 02:02:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`inquiry_id`);

--
-- Indexes for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD PRIMARY KEY (`mechanic_id`);

--
-- Indexes for table `responses`
--
ALTER TABLE `responses`
  ADD PRIMARY KEY (`response_id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `FOREIGN` (`user_id`,`shop_id`);

--
-- Indexes for table `shopowners`
--
ALTER TABLE `shopowners`
  ADD PRIMARY KEY (`shop_id`) USING BTREE;

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_id`),
  ADD UNIQUE KEY `username` (`Username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `inquiry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `responses`
--
ALTER TABLE `responses`
  MODIFY `response_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `shopowners`
--
ALTER TABLE `shopowners`
  MODIFY `shop_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `User_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
