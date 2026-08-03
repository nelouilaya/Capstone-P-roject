-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2026 at 07:41 AM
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
-- Database: `groove_monkey_bistro`
--

-- --------------------------------------------------------

--
-- Table structure for table `address_table`
--

CREATE TABLE `address_table` (
  `address_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `street` varchar(255) NOT NULL,
  `barangay` varchar(255) NOT NULL,
  `city_municipality` varchar(255) DEFAULT 'Oton',
  `province` varchar(255) DEFAULT 'Iloilo',
  `country` varchar(255) DEFAULT 'Philippines',
  `landmark` text DEFAULT NULL,
  `latitude` decimal(11,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `phone_number` varchar(25) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cancelled_orders_table`
--

CREATE TABLE `cancelled_orders_table` (
  `cancelled_order_id` int(11) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `cancel_reason` text NOT NULL,
  `cancelled_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts_table`
--

CREATE TABLE `carts_table` (
  `cart_id` int(11) NOT NULL,
  `added_by` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories_table`
--

CREATE TABLE `categories_table` (
  `category_id` int(11) NOT NULL,
  `feature_photo` varchar(255) DEFAULT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_description` text DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(255) DEFAULT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_updated_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inbox_table`
--

CREATE TABLE `inbox_table` (
  `inbox_id` int(11) NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_by` varchar(255) DEFAULT NULL,
  `date_added` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ingredients_table`
--

CREATE TABLE `ingredients_table` (
  `ingredient_id` int(11) NOT NULL,
  `feature_photo` varchar(255) DEFAULT NULL,
  `ingredient_name` varchar(255) NOT NULL,
  `amount` int(11) NOT NULL,
  `unit` enum('g','ml','pcs') DEFAULT 'g',
  `ingredient_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_updated_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ordered_items_table`
--

CREATE TABLE `ordered_items_table` (
  `order_item_id` int(11) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `price_each` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `ordered_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders_table`
--

CREATE TABLE `orders_table` (
  `order_id` varchar(255) NOT NULL,
  `ordered_by` varchar(255) NOT NULL,
  `delivery_address` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT 'Cash on Delivery',
  `order_status` enum('Pending','Confirmed','Preparing Order','Out for Delivery','Delivered','Cancelled') DEFAULT 'Pending',
  `ordered_at` datetime DEFAULT current_timestamp(),
  `processed_by` varchar(255) DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `transportation_type` enum('Bicycle','Tricycle','Motorcycle','Car','E-Bike') DEFAULT NULL,
  `delivered_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products_table`
--

CREATE TABLE `products_table` (
  `product_id` int(11) NOT NULL,
  `feature_photo` varchar(255) DEFAULT NULL,
  `product_code` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_category` int(11) DEFAULT NULL,
  `product_description` text DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `product_solds` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(255) DEFAULT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_updated_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_ingredients_table`
--

CREATE TABLE `product_ingredients_table` (
  `ingredient_item_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `quantity` decimal(10,2) DEFAULT 1.00,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users_logs_table`
--

CREATE TABLE `users_logs_table` (
  `log_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `action_description` text DEFAULT NULL,
  `action_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_logs_table`
--

INSERT INTO `users_logs_table` (`log_id`, `username`, `action`, `action_description`, `action_date`) VALUES
(399, 'AdminGener123', 'Log In', 'Logged in', '2026-06-07 13:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `users_table`
--

CREATE TABLE `users_table` (
  `user_id` int(11) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Others') DEFAULT 'Others',
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `main_phone_number` varchar(255) DEFAULT NULL,
  `user_type` enum('Admin','Staff','Rider','Customer') DEFAULT 'Customer',
  `verification_token` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `reset_password_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_table`
--

INSERT INTO `users_table` (`user_id`, `profile_picture`, `username`, `first_name`, `middle_name`, `last_name`, `gender`, `email_address`, `password`, `main_phone_number`, `user_type`, `verification_token`, `is_verified`, `reset_password_token`, `reset_token_expiry`, `created_at`, `updated_at`) VALUES
(20, NULL, 'AdminGener123', 'Jan Harvie', NULL, 'Gener', 'Male', 'jangener6@gmail.com', '$2y$10$DbC7nkq.I1YsCMjix.oSa.C2GLE8O2DJObh4uzjeJjqWFB5GKnnAS', '09123456789', 'Admin', NULL, 1, NULL, NULL, '2026-06-07 05:40:29', '2026-06-07 05:40:29');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist_table`
--

CREATE TABLE `wishlist_table` (
  `wishlist_id` int(11) NOT NULL,
  `added_by` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address_table`
--
ALTER TABLE `address_table`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `address_table_ibfk_2` (`username`);

--
-- Indexes for table `cancelled_orders_table`
--
ALTER TABLE `cancelled_orders_table`
  ADD PRIMARY KEY (`cancelled_order_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `carts_table`
--
ALTER TABLE `carts_table`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `added_by` (`added_by`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories_table`
--
ALTER TABLE `categories_table`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `last_updated_by` (`last_updated_by`);

--
-- Indexes for table `inbox_table`
--
ALTER TABLE `inbox_table`
  ADD PRIMARY KEY (`inbox_id`),
  ADD KEY `recipient` (`recipient`),
  ADD KEY `sent_by` (`sent_by`);

--
-- Indexes for table `ingredients_table`
--
ALTER TABLE `ingredients_table`
  ADD PRIMARY KEY (`ingredient_id`),
  ADD KEY `added_by` (`added_by`),
  ADD KEY `last_update_by` (`last_updated_by`);

--
-- Indexes for table `ordered_items_table`
--
ALTER TABLE `ordered_items_table`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders_table`
--
ALTER TABLE `orders_table`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `ordered_by` (`ordered_by`),
  ADD KEY `delivery_address` (`delivery_address`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `delivered_by` (`delivered_by`);

--
-- Indexes for table `products_table`
--
ALTER TABLE `products_table`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_code` (`product_code`),
  ADD KEY `product_category` (`product_category`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `last_updated_by` (`last_updated_by`);

--
-- Indexes for table `product_ingredients_table`
--
ALTER TABLE `product_ingredients_table`
  ADD PRIMARY KEY (`ingredient_item_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `ingredient_id` (`ingredient_id`);

--
-- Indexes for table `users_logs_table`
--
ALTER TABLE `users_logs_table`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `users_table`
--
ALTER TABLE `users_table`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email_address` (`email_address`);

--
-- Indexes for table `wishlist_table`
--
ALTER TABLE `wishlist_table`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD KEY `added_by` (`added_by`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address_table`
--
ALTER TABLE `address_table`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cancelled_orders_table`
--
ALTER TABLE `cancelled_orders_table`
  MODIFY `cancelled_order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `carts_table`
--
ALTER TABLE `carts_table`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `categories_table`
--
ALTER TABLE `categories_table`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `inbox_table`
--
ALTER TABLE `inbox_table`
  MODIFY `inbox_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `ingredients_table`
--
ALTER TABLE `ingredients_table`
  MODIFY `ingredient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ordered_items_table`
--
ALTER TABLE `ordered_items_table`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products_table`
--
ALTER TABLE `products_table`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_ingredients_table`
--
ALTER TABLE `product_ingredients_table`
  MODIFY `ingredient_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users_logs_table`
--
ALTER TABLE `users_logs_table`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401;

--
-- AUTO_INCREMENT for table `users_table`
--
ALTER TABLE `users_table`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `wishlist_table`
--
ALTER TABLE `wishlist_table`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `address_table`
--
ALTER TABLE `address_table`
  ADD CONSTRAINT `address_table_ibfk_2` FOREIGN KEY (`username`) REFERENCES `users_table` (`username`) ON DELETE CASCADE;

--
-- Constraints for table `cancelled_orders_table`
--
ALTER TABLE `cancelled_orders_table`
  ADD CONSTRAINT `cancelled_orders_table_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders_table` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `carts_table`
--
ALTER TABLE `carts_table`
  ADD CONSTRAINT `carts_table_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users_table` (`username`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_table_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products_table` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `categories_table`
--
ALTER TABLE `categories_table`
  ADD CONSTRAINT `categories_table_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL,
  ADD CONSTRAINT `categories_table_ibfk_2` FOREIGN KEY (`last_updated_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL;

--
-- Constraints for table `inbox_table`
--
ALTER TABLE `inbox_table`
  ADD CONSTRAINT `inbox_table_ibfk_1` FOREIGN KEY (`recipient`) REFERENCES `users_table` (`username`) ON DELETE CASCADE,
  ADD CONSTRAINT `inbox_table_ibfk_2` FOREIGN KEY (`sent_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL;

--
-- Constraints for table `ingredients_table`
--
ALTER TABLE `ingredients_table`
  ADD CONSTRAINT `ingredients_table_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL,
  ADD CONSTRAINT `ingredients_table_ibfk_2` FOREIGN KEY (`last_updated_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL;

--
-- Constraints for table `ordered_items_table`
--
ALTER TABLE `ordered_items_table`
  ADD CONSTRAINT `ordered_items_table_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders_table` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ordered_items_table_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products_table` (`product_id`) ON DELETE SET NULL;

--
-- Constraints for table `orders_table`
--
ALTER TABLE `orders_table`
  ADD CONSTRAINT `orders_table_ibfk_1` FOREIGN KEY (`ordered_by`) REFERENCES `users_table` (`username`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_table_ibfk_2` FOREIGN KEY (`delivery_address`) REFERENCES `address_table` (`address_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_table_ibfk_3` FOREIGN KEY (`processed_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_table_ibfk_4` FOREIGN KEY (`delivered_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL;

--
-- Constraints for table `products_table`
--
ALTER TABLE `products_table`
  ADD CONSTRAINT `products_table_ibfk_1` FOREIGN KEY (`product_category`) REFERENCES `categories_table` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_table_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_table_ibfk_3` FOREIGN KEY (`last_updated_by`) REFERENCES `users_table` (`username`) ON DELETE SET NULL;

--
-- Constraints for table `product_ingredients_table`
--
ALTER TABLE `product_ingredients_table`
  ADD CONSTRAINT `product_ingredients_table_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products_table` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_ingredients_table_ibfk_2` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients_table` (`ingredient_id`) ON DELETE CASCADE;

--
-- Constraints for table `users_logs_table`
--
ALTER TABLE `users_logs_table`
  ADD CONSTRAINT `users_logs_table_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users_table` (`username`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist_table`
--
ALTER TABLE `wishlist_table`
  ADD CONSTRAINT `wishlist_table_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users_table` (`username`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_table_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products_table` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
