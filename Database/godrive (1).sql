-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Oct 08, 2025 at 08:06 AM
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
-- Database: `godrive`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$BvPtMibZqquCcb1t.MmFieqAce2idXGXMphs7ANyvzCX7aSXKHzXK');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `car_id` int(11) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `drop_date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `booking_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `license_image` varchar(255) DEFAULT NULL,
  `pickup_location` varchar(255) DEFAULT NULL,
  `destination_location` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `car_id`, `pickup_date`, `drop_date`, `address`, `payment_method`, `total_amount`, `booking_status`, `created_at`, `license_image`, `pickup_location`, `destination_location`, `transaction_id`, `cancellation_reason`) VALUES
(1, 13, 6, '2025-10-07', '2025-10-07', 'ahaha', 'Razorpay', 15000.00, 'Cancelled', '2025-10-07 08:32:23', '1759825943_picsart_25-03-27_20-03-03-855.jpg', 'jaja', 'haha', 'pay_RQWBhxM21ycQzB', 'sorry '),
(2, 13, 6, '2025-10-08', '2025-10-08', 'hahnajna', 'Razorpay', 15000.00, 'Accepted', '2025-10-07 08:33:53', '1759826033_picsart_25-03-27_20-03-03-855.jpg', 'hahaha', 'nanana', 'pay_RQWDGdxIHStze2', NULL),
(3, 13, 3, '2025-10-07', '2025-10-08', 'hahha', 'Wallet', 2500.00, 'Accepted', '2025-10-07 10:55:17', '1759834517_picsart_25-03-27_20-03-03-855.jpg', 'hahh', 'nanan', '', NULL),
(4, 13, 4, '2025-10-07', '2025-10-08', 'naa', 'Cash', 3500.00, 'Accepted', '2025-10-07 10:58:52', '1759834732_picsart_25-03-27_20-03-03-855.jpg', 'ajaj', 'nana', '', NULL),
(5, 13, 7, '2025-10-07', '2025-10-16', 'hello', 'Cash', 18000.00, 'Cancelled', '2025-10-07 11:09:20', '1759835360_picsart_25-03-27_20-03-03-855.jpg', 'hahah', 'nanan', '', NULL),
(6, 13, 2, '2025-10-07', '2025-10-09', 'hanahanha', 'Cash', 11000.00, 'Cancelled', '2025-10-07 11:23:52', '1759836232_picsart_25-03-27_20-03-03-855.jpg', 'hahahah', 'nnanan', '', 'Not avilabale soo'),
(7, 13, 3, '2025-10-09', '2025-10-11', 'hanahanan', 'Cash', 5000.00, 'Cancelled', '2025-10-07 11:39:10', '1759837150_picsart_25-03-27_20-03-03-855.jpg', 'hahah', 'ananna', '', 'hello '),
(8, 13, 6, '2025-10-09', '2025-10-10', 'hello', 'Cash', 15000.00, 'Pending', '2025-10-07 12:03:55', '1759838635_picsart_25-03-27_20-03-03-855.jpg', 'hahha', 'nanan', '', NULL),
(9, 13, 6, '2025-10-07', '2025-10-08', 'haidj', 'Razorpay', 15000.00, 'Confirmed', '2025-10-07 12:07:22', '1759838842_picsart_25-03-27_20-03-03-855.jpg', 'hellp', 'nooo', 'pay_RQZqne2iK69DK3', NULL),
(10, 13, 5, '2025-10-07', '2025-10-08', 'hello', 'Cash', 3500.00, 'Cancelled', '2025-10-07 12:12:59', '1759839179_picsart_25-03-27_20-03-03-855.jpg', 'hhahah', 'nananan', '', 'nothing'),
(11, 13, 2, '2025-10-23', '2025-10-24', 'Try20', 'Cash', 5500.00, 'Cancelled', '2025-10-07 12:17:25', '1759839445_picsart_25-03-27_20-03-03-855.jpg', 'hello', 'hello', '', 'cancel\r\n'),
(12, 13, 2, '2025-10-15', '2025-10-16', '1234', 'Cash', 5500.00, 'Accepted', '2025-10-07 12:29:50', '1759840190_picsart_25-03-27_20-03-03-855.jpg', 'hello', 'hello', '', NULL),
(13, 13, 2, '2025-10-17', '2025-10-18', 'hellojiii', 'Cash', 5500.00, 'Rejected', '2025-10-07 12:39:56', '1759840796_picsart_25-03-27_20-03-03-855.jpg', 'hahah', 'nanana', '', NULL),
(14, 13, 6, '2025-10-23', '2025-10-25', 'heheheh', 'Cash', 30000.00, 'Accepted', '2025-10-07 12:45:14', '1759841114_picsart_25-03-27_20-03-03-855.jpg', 'heheheh', 'ahahha', '', NULL),
(15, 13, 4, '2025-10-16', '2025-10-18', 'hhah', 'Cash', 7000.00, 'Rejected', '2025-10-07 12:48:40', '1759841320_picsart_25-03-27_20-03-03-855.jpg', ' ananna', 'nannan', '', NULL),
(16, 13, 7, '2025-10-09', '2025-10-17', 'hahah', 'Cash', 16000.00, 'Accepted', '2025-10-07 14:25:38', '1759847138_picsart_25-03-27_20-03-03-855.jpg', 'ahaha', 'hhahah', '', NULL),
(17, 13, 6, '2025-10-15', '2025-10-22', 'bmnb', 'Cash', 105000.00, 'Rejected', '2025-10-08 03:50:56', '1759895456_picsart_25-03-27_20-03-03-855.jpg', 'jbj', 'bjhb', '', NULL),
(18, 14, 4, '2025-10-23', '2025-10-24', 'haabha', 'Cash', 3500.00, 'Pending', '2025-10-08 04:09:19', '1759896559_picsart_25-03-27_20-03-03-855.jpg', 'hhahah', ' aa', '', NULL),
(19, 13, 6, '2025-10-30', '2025-10-31', 'hello', 'Razorpay', 15000.00, 'Cancelled', '2025-10-08 04:12:45', '1759896765_picsart_25-03-27_20-03-03-855.jpg', 'hhahah', 'nnanana', 'pay_RQqIRvevRPhQKV', 'sorry'),
(20, 13, 5, '2025-10-08', '2025-10-09', 'jajahdgasjh', 'Wallet', 3500.00, 'Cancelled', '2025-10-08 04:29:27', '1759897767_picsart_25-03-27_20-03-03-855.jpg', 'kana', 'manana', '', 'sorry \r\n'),
(21, 13, 6, '2025-10-28', '2025-10-29', 'xbsjdbjs', 'Razorpay', 15000.00, 'Cancelled', '2025-10-08 05:24:06', '1759901046_picsart_25-03-27_20-03-03-855.jpg', 'Hahahah', 'nannna', 'pay_RQrVoBwYpG29iz', 'sorry \r\n'),
(22, 13, 6, '2025-10-13', '2025-10-13', 'jcdkjcb', 'Razorpay', 15000.00, 'Cancelled', '2025-10-08 05:42:30', '1759902150_picsart_25-03-27_20-03-03-855.jpg', 'jcndsoqj', 'hcbcksb', 'pay_RQrpDxpRcEIQ2x', 'agshd'),
(23, 13, 6, '2025-10-11', '2025-10-12', 'dhjsg', 'Wallet', 15000.00, 'Cancelled', '2025-10-08 05:45:20', '1759902320_picsart_25-03-27_20-03-03-855.jpg', 'hszhsah', 'hdbhbcj', '', 'sorry for ');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `fuel_type` varchar(50) DEFAULT NULL,
  `transmission` varchar(50) DEFAULT NULL,
  `seat_count` varchar(10) DEFAULT NULL,
  `car_type` varchar(50) DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `name`, `image1`, `image2`, `image3`, `fuel_type`, `transmission`, `seat_count`, `car_type`, `price`, `active`) VALUES
(2, 'XUV 700', 'xuv.jpg', 'city.jpg', 'banner2.jpg', 'Petrol', 'Manual', '7', 'SUV', 5500, 1),
(3, 'I20', 'i20.jpg', 'i20.jpg', 'i20.jpg', 'Petrol', 'Manual', '4', 'Hatchback', 2500, 1),
(4, 'Honda City', 'city.jpg', 'xuv.jpg', 'i20.jpg', 'Diesel', 'Auto', '5', 'Sedan', 3500, 1),
(5, 'Honda City', 'city.jpg', 'xuv.jpg', 'i20.jpg', 'Diesel', 'Auto', '5', 'Sedan', 3500, 1),
(6, 'BMW Sports', 'BMW1.png', 'bmw2.png', 'bmw3.png', 'Diesel', 'Manual', '4', 'Sport', 15000, 1),
(7, 'Tata Nexon Ev', 'N1.jpg', 'N2.jpg', 'N3.jpg', 'EV', 'Auto', '5', 'Sedan', 2000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'karan', 'karanprajapati9033@gmail.com', 'Nice Website\r\n', '2025-07-09 14:53:13'),
(2, 'kakkaka', 'karanprajapati9033@gmail.com', 'Done ', '2025-10-08 04:35:14');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'Success',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `user_id`, `amount`, `payment_method`, `transaction_id`, `payment_status`, `created_at`) VALUES
(1, 20, 10, 105000.00, 'Wallet', '', 'Success', '2025-07-12 14:02:18'),
(2, 21, 10, 17500.00, 'Razorpay', 'pay_QsBSl1gFoNob99', 'Success', '2025-07-12 14:08:15'),
(3, 22, 10, 38500.00, 'Cash', '', 'Success', '2025-07-12 14:20:14'),
(4, 23, 10, 38500.00, 'Cash', '', 'Success', '2025-07-12 14:20:44'),
(5, 24, 10, 38500.00, 'Razorpay', 'pay_QsBiBoOmaLCL4v', 'Success', '2025-07-12 14:22:51'),
(6, 25, 6, 14000.00, 'Razorpay', 'pay_QsXf081rj3ve1K', 'Success', '2025-07-13 11:51:04'),
(7, 26, 6, 105000.00, 'Wallet', '', 'Success', '2025-07-13 11:53:09'),
(8, 27, 6, 17500.00, 'Razorpay', 'pay_QsXkd4EbRBh06A', 'Success', '2025-07-13 11:56:24'),
(9, 28, 6, 105000.00, 'Razorpay', 'pay_Qsa7jRS4jjWGgM', 'Success', '2025-07-13 14:15:38'),
(10, 29, 6, 105000.00, 'Cash', '', 'Success', '2025-07-13 14:25:40'),
(11, 30, 6, 14000.00, 'Wallet', '', 'Success', '2025-07-13 14:28:33'),
(12, 31, 12, 105000.00, 'Wallet', '', 'Success', '2025-07-13 14:40:34'),
(13, 32, 12, 105000.00, 'Razorpay', 'pay_QsaZ0Rmb9cU613', 'Success', '2025-07-13 14:41:29'),
(14, 33, 12, 105000.00, 'Cash', '', 'Success', '2025-07-13 14:41:53'),
(15, 34, 12, 105000.00, 'Wallet', '', 'Success', '2025-07-13 14:45:37'),
(16, 35, 12, 105000.00, 'Wallet', '', 'Success', '2025-07-13 16:36:37'),
(17, 36, 12, 14000.00, 'Wallet', '', 'Success', '2025-07-13 16:47:20'),
(18, 37, 12, 14000.00, 'Wallet', '', 'Success', '2025-07-13 16:47:25'),
(19, 38, 12, 17500.00, 'Wallet', '', 'Success', '2025-07-13 16:58:28'),
(20, 39, 13, 3500.00, 'Cash', '', 'Success', '2025-10-07 08:27:31'),
(21, 1, 13, 15000.00, 'Razorpay', 'pay_RQWBhxM21ycQzB', 'Success', '2025-10-07 08:32:23'),
(22, 2, 13, 15000.00, 'Razorpay', 'pay_RQWDGdxIHStze2', 'Success', '2025-10-07 08:33:53'),
(23, 3, 13, 2500.00, 'Wallet', '', 'Success', '2025-10-07 10:55:17'),
(24, 4, 13, 3500.00, 'Cash', '', 'Success', '2025-10-07 10:58:52'),
(25, 5, 13, 18000.00, 'Cash', '', 'Success', '2025-10-07 11:09:20'),
(26, 6, 13, 11000.00, 'Cash', '', 'Success', '2025-10-07 11:23:52'),
(27, 7, 13, 5000.00, 'Cash', '', 'Success', '2025-10-07 11:39:10'),
(28, 8, 13, 15000.00, 'Cash', '', 'Success', '2025-10-07 12:03:55'),
(29, 9, 13, 15000.00, 'Razorpay', 'pay_RQZqne2iK69DK3', 'Success', '2025-10-07 12:07:22'),
(30, 10, 13, 3500.00, 'Cash', '', 'Success', '2025-10-07 12:12:59'),
(31, 11, 13, 5500.00, 'Cash', '', 'Success', '2025-10-07 12:17:25'),
(32, 12, 13, 5500.00, 'Cash', '', 'Success', '2025-10-07 12:29:50'),
(33, 13, 13, 5500.00, 'Cash', '', 'Success', '2025-10-07 12:39:56'),
(34, 14, 13, 30000.00, 'Cash', '', 'Success', '2025-10-07 12:45:14'),
(35, 15, 13, 7000.00, 'Cash', '', 'Success', '2025-10-07 12:48:40'),
(36, 16, 13, 16000.00, 'Cash', '', 'Success', '2025-10-07 14:25:38'),
(37, 17, 13, 105000.00, 'Cash', '', 'Success', '2025-10-08 03:50:56'),
(39, 19, 13, 15000.00, 'Razorpay', 'pay_RQqIRvevRPhQKV', 'Success', '2025-10-08 04:12:45'),
(40, 20, 13, 3500.00, 'Wallet', '', 'Success', '2025-10-08 04:29:27'),
(41, 21, 13, 15000.00, 'Razorpay', 'pay_RQrVoBwYpG29iz', 'Success', '2025-10-08 05:24:06'),
(42, 22, 13, 15000.00, 'Razorpay', 'pay_RQrpDxpRcEIQ2x', 'Success', '2025-10-08 05:42:30'),
(43, 23, 13, 15000.00, 'Wallet', '', 'Success', '2025-10-08 05:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `license_no` varchar(50) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `wallet_balance` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `phone`, `license_no`, `address`, `created_at`, `wallet_balance`) VALUES
(6, 'karan Prajapati', 'karanprajapati9033@gmail.com', '$2y$10$KNmPwsGfsREaKNBZvDve7.lBLwK01FN2/ngm0RPn.UvIo8eE6xkiO', '09773163986', 'Gj01MK2254', 'Ahmedabad\r\n', '2025-07-08 14:59:37', 0.00),
(7, 'KP', 'karanprajapati9624@gmail.com', '$2y$10$Bx/61J1r5FJyl8E/1JjzcuPolkJTiAndd1yMiwYHFKg09JOXBy6nO', '9157631232', 'GJ01MM3563', 'AHmedabad\r\n', '2025-07-09 13:43:45', 0.00),
(10, 'Priyansh ', 'errorac1310@gmail.com', '$2y$10$TgDDBhq4rIcIZXKOAD0xF.W6fldw4iHQ3KJvUh.oSAQMcAYIO8oVa', '9632587412', 'GJ01MM3564', 'Isanpur', '2025-07-12 13:58:38', 0.00),
(12, 'Preet Prajapati', 'preetprajapati8511@gmail.com', '$2y$10$eft/6Fmx8s9eDSpq7/D9WOGlapu/fI7PsWtNCgbVJg9d0hLzLDYwe', '9157631232', 'Gj01PK1505', 'Visat MOtera', '2025-07-13 14:37:25', 0.00),
(13, 'Karan', 'karanprajapati9157@gmail.com', '$2y$10$ny/sHMEaiqedV2BadGI/M.XG23GZ0OrdaHlCbWR1T2LwaLqGIAl9O', '9157631795', 'Gj18mt1884', 'Gandhinagar', '2025-10-07 08:25:35', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `updated_at`) VALUES
(1, 10, 4964500.00, '2025-07-12 14:29:06'),
(2, 10, 4963500.00, '2025-07-12 14:29:06'),
(3, 10, 4962500.00, '2025-07-12 14:29:06'),
(4, 10, 4964500.00, '2025-07-12 14:29:06'),
(5, 10, 4864500.00, '2025-07-12 14:29:06'),
(6, 10, 4865000.00, '2025-07-12 14:29:06'),
(7, 10, 4955000.00, '2025-07-12 14:29:06'),
(8, 10, 4950000.00, '2025-07-12 14:29:06'),
(9, 10, -50000.00, '2025-07-12 14:29:06'),
(10, 6, 386000.00, '2025-07-13 14:28:33'),
(11, 6, -114000.00, '2025-07-13 14:28:33'),
(12, 12, 100000.00, '2025-07-13 17:09:30'),
(13, 12, 0.00, '2025-07-13 17:09:30'),
(14, 12, 50000.00, '2025-07-13 17:09:30'),
(15, 12, -4635000.00, '2025-07-13 17:09:30'),
(16, 12, 100000.00, '2025-07-13 17:09:30'),
(17, 12, -422000.00, '2025-07-13 17:09:30'),
(22, 12, -372000.00, '2025-07-13 17:09:30'),
(23, 12, 100000.00, '2025-07-13 17:09:30'),
(24, 12, 99995.00, '2025-07-13 17:09:30'),
(25, 13, 289000.00, '2025-10-08 05:45:20'),
(26, 13, 241500.00, '2025-10-08 05:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('Credit','Debit') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `user_id`, `type`, `amount`, `reason`, `created_at`, `description`) VALUES
(1, 10, 'Credit', 1000.00, NULL, '2025-07-12 14:00:33', ''),
(2, 10, 'Credit', 1000.00, NULL, '2025-07-12 14:00:39', ''),
(3, 10, 'Debit', 2000.00, NULL, '2025-07-12 14:00:48', ''),
(4, 10, 'Credit', 100000.00, NULL, '2025-07-12 14:00:56', ''),
(5, 10, 'Debit', 500.00, NULL, '2025-07-12 14:01:04', ''),
(6, 10, 'Credit', 15000.00, NULL, '2025-07-12 14:01:09', ''),
(7, 10, 'Debit', 105000.00, NULL, '2025-07-12 14:02:18', NULL),
(8, 10, 'Credit', 5000.00, NULL, '2025-07-12 14:28:52', ''),
(9, 10, 'Credit', 5000000.00, NULL, '2025-07-12 14:29:00', ''),
(10, 10, 'Debit', 50000.00, NULL, '2025-07-12 14:29:06', ''),
(11, 6, 'Credit', 500000.00, NULL, '2025-07-13 11:52:35', ''),
(12, 6, 'Credit', 5000.00, NULL, '2025-07-13 11:52:39', ''),
(13, 6, 'Debit', 105000.00, NULL, '2025-07-13 11:53:09', NULL),
(14, 6, 'Debit', 14000.00, NULL, '2025-07-13 14:28:33', NULL),
(15, 12, 'Credit', 100000.00, NULL, '2025-07-13 14:38:56', 'Credit amount'),
(16, 12, 'Debit', 50000.00, NULL, '2025-07-13 14:39:07', 'Debit amount'),
(17, 12, 'Credit', 5000000.00, NULL, '2025-07-13 14:39:14', 'c'),
(18, 12, 'Debit', 105000.00, NULL, '2025-07-13 14:40:34', NULL),
(19, 12, 'Debit', 105000.00, NULL, '2025-07-13 14:45:37', NULL),
(20, 12, 'Debit', 105000.00, NULL, '2025-07-13 16:36:37', NULL),
(21, 12, 'Debit', 4735000.00, NULL, '2025-07-13 16:37:05', ''),
(22, 12, 'Credit', 500000.00, NULL, '2025-07-13 16:46:53', ''),
(23, 12, 'Debit', 14000.00, NULL, '2025-07-13 16:47:20', NULL),
(24, 12, 'Debit', 14000.00, NULL, '2025-07-13 16:47:25', NULL),
(25, 12, 'Credit', 50000.00, NULL, '2025-07-13 16:52:27', 'Wallet top-up via Razorpay. Txn ID: pay_QscnQMgvWuKANt'),
(26, 12, 'Debit', 50000.00, NULL, '2025-07-13 16:53:29', ''),
(27, 12, 'Debit', 472000.00, NULL, '2025-07-13 16:53:55', ''),
(28, 12, 'Credit', 5.00, NULL, '2025-07-13 16:54:02', ''),
(29, 12, 'Debit', 5.00, NULL, '2025-07-13 16:54:08', ''),
(30, 12, 'Credit', 50000.00, NULL, '2025-07-13 16:57:39', 'Wallet top-up via Razorpay. Txn ID: pay_QscstJvn1Hon1f'),
(31, 12, 'Debit', 17500.00, NULL, '2025-07-13 16:58:28', NULL),
(32, 12, 'Credit', 500.00, NULL, '2025-07-13 17:00:30', 'Wallet top-up via Razorpay. Txn ID: pay_QscvvTrZidFYJL'),
(33, 12, 'Credit', 7000.00, NULL, '2025-07-13 17:04:37', 'Wallet top-up via Razorpay. Txn ID: pay_Qsd0Eg14SYqOzn'),
(34, 12, 'Credit', 60000.00, NULL, '2025-07-13 17:09:30', 'Wallet top-up via Razorpay. Txn ID: pay_Qsd5PqmVuSMMGc'),
(35, 13, 'Credit', 50000.00, NULL, '2025-10-07 08:38:51', ''),
(36, 13, 'Debit', 2500.00, NULL, '2025-10-07 10:55:17', NULL),
(37, 13, 'Credit', 60000.00, NULL, '2025-10-08 03:55:37', ''),
(38, 13, 'Credit', 50000.00, NULL, '2025-10-08 03:56:19', 'Wallet top-up via Razorpay. Txn ID: pay_RQq12zNLlvCpgn'),
(39, 13, 'Credit', 100000.00, NULL, '2025-10-08 03:56:57', 'Wallet top-up via Razorpay. Txn ID: pay_RQq1jjWBttntJJ'),
(40, 13, 'Credit', 50000.00, NULL, '2025-10-08 04:22:51', 'Wallet top-up via Razorpay. Txn ID: pay_RQqT6l7wJEoYXY'),
(41, 13, 'Debit', 3500.00, NULL, '2025-10-08 04:29:27', NULL),
(42, 13, 'Debit', 15000.00, NULL, '2025-10-08 05:45:20', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `license_no` (`license_no`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `wallets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `wallet_transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
