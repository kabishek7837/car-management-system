-- phpMyAdmin SQL Dump
-- version 4.9.5deb2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 02, 2023 at 06:35 PM
-- Server version: 8.0.32-0ubuntu0.20.04.2
-- PHP Version: 7.4.3-4ubuntu2.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `users_id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL,
  `status` enum('0','1') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `users_id`, `name`, `description`, `status`, `created_at`, `modified_at`) VALUES
(1, 1, 'Maruti Suzuki Nexa', 'test', '1', '2023-01-19 12:15:50', '2023-01-20 12:15:50');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int NOT NULL,
  `users_id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `brands_id` int NOT NULL,
  `model` varchar(50) NOT NULL,
  `make` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` enum('0','1') NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `modified_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `users_id`, `name`, `brands_id`, `model`, `make`, `color`, `description`, `image`, `status`, `created_at`, `modified_at`) VALUES
(3, 1, 'Sigma', 1, 'Baleno Sigma', '2022', 'Blue', 'Driven by innovation, NEXA has always aspired ', 'wp3921794-suzuki-baleno-wallpapers.jpg', '0', '2023-01-31 12:19:15.958000', '2023-01-31 12:19:15.959000'),
(4, 1, 'Delta', 1, 'Baleno Delta', '2023', 'White', 'Driven by innovation, NEXA has always aspired	', 'nexawhite.webp', '0', '2023-01-31 12:22:57.711000', '2023-01-31 12:22:57.712000'),
(5, 1, 'AMT', 1, 'Baleno Delta AMT', '2023', 'Red', 'Driven by innovation, NEXA has always aspired	', 'nexared.png', '0', '2023-01-31 12:26:44.918000', '2023-01-31 12:26:44.918000'),
(6, 1, 'CNG', 1, 'Baleno Delta CNG', '2023', 'Grey', 'Driven by innovation, NEXA has always aspired	', 'nexagrey.jpg', '0', '2023-01-31 12:27:31.912000', '2023-01-31 12:27:31.913000'),
(7, 1, 'Zeta', 1, 'Baleno Zeta', '2023', 'Black', 'Driven by innovation, NEXA has always aspired	', 'nexabrown.jpg', '1', '2023-02-01 04:34:46.707717', '2023-02-01 04:34:46.707717'),
(11, 1, 'Alpha', 1, 'Baleno Alpha', '2023', 'Brown', 'Driven by innovation, NEXA has always aspired	', 'nexabrown.webp', '1', '2023-02-01 05:07:40.256469', '2023-02-01 05:07:40.256469'),
(13, 1, 'Nexa', 1, 'Baleno Sigma', '2023', 'Red', 'test', 'wp3921794-suzuki-baleno-wallpapers.jpg', '1', '2023-02-01 07:59:40.269420', '2023-02-01 07:59:40.269420');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `users_id` int NOT NULL,
  `cars_id` int NOT NULL,
  `rating` float NOT NULL,
  `review` varchar(255) NOT NULL,
  `status` enum('0','1') NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `users_id`, `cars_id`, `rating`, `review`, `status`, `created_at`) VALUES
(1, 1, 3, 4, 'excellent', '1', '2023-02-02 06:05:04.293000'),
(2, 1, 3, 5, 'excellent', '1', '2023-02-02 06:16:45.192000'),
(3, 1, 3, 4, 'excellent', '1', '2023-02-02 06:19:51.542637'),
(5, 1, 3, 1, 'Good', '1', '2023-02-02 06:58:52.641391'),
(6, 1, 3, 1, 'Good', '1', '2023-02-02 06:59:19.883284'),
(7, 1, 3, 1, 'Excellent', '1', '2023-02-02 06:59:29.758223'),
(8, 1, 3, 1, 'Good', '1', '2023-02-02 07:14:46.338507'),
(9, 1, 3, 1, 'Good', '1', '2023-02-02 07:20:23.998682'),
(10, 1, 3, 1, 'Good', '1', '2023-02-02 07:20:31.507634'),
(11, 1, 3, 1, 'Good', '1', '2023-02-02 07:22:11.707467'),
(12, 1, 3, 1, 'Good', '1', '2023-02-02 07:22:17.007700'),
(13, 1, 3, 1, 'Good', '1', '2023-02-02 07:22:22.967793'),
(14, 1, 3, 1, 'Good', '1', '2023-02-02 07:25:21.659296'),
(15, 1, 3, 1, 'Good', '1', '2023-02-02 10:09:46.016199');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('0','1') NOT NULL,
  `role` enum('0','1') NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `modified_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `status`, `role`, `created_at`, `modified_at`, `token`) VALUES
(1, 'test', 'test', 'test', '1', '1', '2023-01-26 12:07:12.000000', '2023-01-27 12:07:12.000000', NULL),
(2, 'test', 'test3@gmail.com', '1234556', '1', '1', '2023-01-30 12:51:41.080000', '2023-01-30 12:51:41.081000', ''),
(3, 'Abishek Kumar', 'kabishek@teqmavens.com', '123456', '1', '1', '2023-01-31 04:07:03.636306', '2023-01-31 04:07:03.636306', NULL),
(4, 'Abishek', 'kadbishek@teqmavens.com', '5255', '1', '1', '2023-01-31 04:07:45.764612', '2023-01-31 04:07:45.764612', NULL),
(5, 'dfdfd', 'dfdf@gmail.com', '1212', '1', '1', '2023-01-31 05:09:32.848214', '2023-01-31 05:09:32.848214', NULL),
(6, 'Abishek', 'test31@gmail.com', '1234', '1', '1', '2023-01-31 06:20:41.954669', '2023-01-31 06:20:41.954669', NULL),
(7, 'test', 'test1@gmail.com', '123456', '1', '1', '2023-01-31 07:44:53.728750', '2023-01-31 07:44:53.728750', NULL),
(8, 'test', 'test4@gmail.com', '123456', '1', '1', '2023-01-31 07:45:48.454369', '2023-01-31 07:45:48.454369', NULL),
(9, 'nexa', 'nexa@gmail.com', '$2y$10$Uz8t3Tv9sxlVvDlFNBmAP.5wxil/Sq8bfB/sJPcpQ6bbPaDseC7OG', '0', '0', '2023-01-31 08:47:28.755265', '2023-01-31 08:47:28.755265', NULL),
(10, 'Abishek', 'kabishe12k@teqmavens.com', '$2y$10$Oefc1JvptHsM6.6weIm7puWMGKXUcyoUQ9gX3GmRxz4Tn5qCtAAxO', '1', '1', '2023-02-02 05:02:36.333054', '2023-02-02 05:02:36.333054', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
