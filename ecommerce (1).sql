-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2025 at 08:08 PM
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
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `country` varchar(100) DEFAULT 'India',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `full_name`, `phone`, `address_line1`, `address_line2`, `city`, `state`, `pincode`, `country`, `created_at`) VALUES
(1, 2, 'AlluArjun', '6362724917', '#sheetal house ,  BOB colony , rose garden road', '', 'Bengaluru', 'KA', '560078', 'India', '2025-07-09 17:43:49');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(2, 1, 1, 2, '2025-07-09 19:15:39', '2025-07-09 19:15:39'),
(3, 1, 1, 2, '2025-07-09 19:21:28', '2025-07-09 19:21:28'),
(16, 2, 6, 3, '2025-07-20 16:10:27', '2025-07-20 16:15:44'),
(17, 2, 3, 3, '2025-07-21 09:16:40', '2025-07-21 15:39:49'),
(18, 2147483647, 2, 1, '2025-07-21 10:54:30', '2025-07-21 10:54:30'),
(19, 2147483647, 3, 1, '2025-07-21 10:54:37', '2025-07-21 10:54:37'),
(20, 2147483647, 3, 1, '2025-07-21 10:54:43', '2025-07-21 10:54:43'),
(21, 2147483647, 1, 1, '2025-07-21 11:14:58', '2025-07-21 11:14:58');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_code` varchar(100) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_id` varchar(100) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'success',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `total_amount`, `payment_id`, `payment_status`, `created_at`) VALUES
(1, 1, 'ORD-20250710-1-ABC123', 999.00, 'pay_test', 'success', '2025-07-10 00:39:20'),
(2, 2, 'ORD-20250709-2-BC72DB', 4999.00, 'pay_Qr5muxqh8GcB2b', 'success', '2025-07-10 01:32:41'),
(3, 2, 'ORD-20250709-2-A2C192', 4999.00, 'pay_Qr5muxqh8GcB2b', 'success', '2025-07-10 01:33:46'),
(4, 2, 'ORD-20250709-2-490517', 4999.00, 'pay_Qr64h6Bjappph5', 'success', '2025-07-10 01:44:43'),
(5, 2, 'ORD-20250710-2-C5B4EB', 4999.00, 'pay_QrJF5Xvp2XJ23n', 'success', '2025-07-10 14:37:36'),
(6, 2, 'ORD-20250713-2-F54B9F', 4999.00, 'pay_QscczzBiAiZsiT', 'success', '2025-07-13 22:14:21'),
(7, 2, 'ORD-20250715-2-3AF4F3', 6998.00, 'pay_QtKyqEhaut6CVv', 'success', '2025-07-15 17:37:35'),
(8, 2, 'ORD-20250717-2-1FA5DB', 14997.00, 'pay_Qu7haz48zQ7sP9', 'success', '2025-07-17 17:17:16'),
(9, 2, 'ORD-20250720-2-EDEA0C', 8997.00, 'COD-D7B74B1B', 'pending', '2025-07-20 21:19:00'),
(10, 2, 'ORD-20250720-2-77488E', 4999.00, 'COD-CC81B13A', 'pending', '2025-07-20 21:26:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`) VALUES
(1, 3, 1, 1, 4999.00, '2025-07-09 20:03:46'),
(2, 4, 3, 1, 4999.00, '2025-07-09 20:14:43'),
(3, 5, 3, 1, 4999.00, '2025-07-10 09:07:36'),
(4, 6, 1, 1, 4999.00, '2025-07-13 16:44:21'),
(5, 7, 2, 1, 1999.00, '2025-07-15 12:07:35'),
(6, 7, 3, 1, 4999.00, '2025-07-15 12:07:35'),
(7, 8, 1, 3, 4999.00, '2025-07-17 11:47:16'),
(8, 9, 4, 1, 1999.00, '2025-07-20 15:49:00'),
(9, 9, 2, 1, 1999.00, '2025-07-20 15:49:00'),
(10, 9, 1, 1, 4999.00, '2025-07-20 15:49:00'),
(11, 10, 1, 1, 4999.00, '2025-07-20 15:56:24');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `created_at`) VALUES
(1, 'denim jacket', 4999.00, 'blue color jacket ', 'Alluarjun2154.jpg', '2025-07-09 10:26:44'),
(2, 'black checkshirt', 1999.00, 'cotton fabric', 'alluarjun black checkshirt.jpg', '2025-07-09 17:21:36'),
(3, 'black color T- Shirt', 4999.00, 'balmain brand', 'alluarjun Balmain.jpeg', '2025-07-09 17:22:29'),
(4, 'marron shirt', 1999.00, 'stechable shirt', 'alluarjun maroon.jpg', '2025-07-09 17:23:19'),
(5, 'grey color hoodie', 2999.00, 'perfect in winter season', 'allu-arjun-grey color.jpg', '2025-07-09 17:24:31'),
(6, 'suit black color', 4999.00, 'marriage and functional wear', 'Allu_Arjun_2_black suit', '2025-07-09 17:25:19');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `rating` tinyint(1) NOT NULL,
  `review` text DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `user_name`, `rating`, `review`, `review_text`, `created_at`) VALUES
(2, 1, 2, NULL, 0, NULL, 'this jacket was fully fit and good with quality', '2025-07-18 11:41:38'),
(3, 1, 2, NULL, 5, NULL, 'worth for money', '2025-07-18 11:45:31'),
(4, 1, 2, NULL, 5, 'ddfbgfnhm,jmhngbfd', NULL, '2025-07-20 07:50:42'),
(5, 1, 2, NULL, 5, 'dfgjnbgfdhftfgd', NULL, '2025-07-20 07:51:00'),
(6, 1, 2, NULL, 5, 'ddfbgfnhm,jmhngbfd', NULL, '2025-07-20 09:58:41'),
(7, 2, 2, NULL, 5, 'pushpa fire', NULL, '2025-07-20 14:50:36'),
(8, 1, 2, NULL, 5, 'nmvbdyxcfgvhbjn m', NULL, '2025-07-20 17:31:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') DEFAULT 'user',
  `profile_pic` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `role`, `profile_pic`, `phone`, `mobile_number`) VALUES
(1, 'Kiran', 'kiransarjun00@gmail.com', '$2y$10$xmcMykYTk9uWxL/3JHEeUOpYQZm7w51Cyd5THQ0jgVKSDUxzqIHRW', '2025-07-09 09:58:50', 'admin', NULL, NULL, NULL),
(2, 'Arjun', 'kiransarjun@gmail.com', '$2y$10$YXVLGuWEaRqpR3AXUjHbp.3WwWt2Ef47MFp2caYi1sD8iKSQJVqqm', '2025-07-09 10:01:00', 'user', 'user_2_1752091603.jpeg', '6362724917', NULL),
(3, '', '', '', '2025-07-21 09:38:39', 'user', NULL, NULL, '6362724917'),
(4, '', 'sunilarya1314@gmail.com', '$2y$10$0sh1WYh3vEiLcR/ixv32AO26EEfZsZ60deCf/RLQYOTd/aVHrh6mC', '2025-07-21 10:35:59', 'user', NULL, NULL, NULL),
(5, '', 'arjun@gmail.com', '$2y$10$oUsh6zj6u7aRVWqh5fc8bevwmdhlzBZGm3cuiZheHZwuibk5gqiA.', '2025-07-21 10:39:11', 'user', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(7, 2, 3, '2025-07-21 17:26:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile_number` (`mobile_number`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
