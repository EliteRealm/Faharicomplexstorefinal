-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2026 at 07:36 PM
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
-- Database: `store`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', 'electronics', NULL, 'Phones, TVs, laptops, appliances...', 1, '2026-01-29 08:01:55', NULL),
(2, 'Furniture', 'furniture', NULL, 'Sofas, beds, tables, chairs...', 1, '2026-01-29 08:01:55', NULL),
(3, 'Home & Kitchen', 'home-kitchen', NULL, 'Kitchenware, decor, appliances...', 1, '2026-01-29 08:01:55', NULL),
(4, 'Smartphones', 'smartphones', 1, NULL, 1, '2026-01-29 08:01:55', NULL),
(5, 'Laptops', 'laptops', 1, NULL, 1, '2026-01-29 08:01:55', NULL),
(6, 'Televisions', 'televisions', 1, NULL, 1, '2026-01-29 08:01:55', NULL),
(7, 'Sofas & Couches', 'sofas-couches', 2, NULL, 1, '2026-01-29 08:01:55', NULL),
(8, 'Beds & Mattresses', 'beds-mattresses', 2, NULL, 1, '2026-01-29 08:01:55', NULL),
(9, 'Dining Tables', 'dining-tables', 2, NULL, 1, '2026-01-29 08:01:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `short_description` varchar(350) DEFAULT NULL,
  `condition` enum('new','like_new','good','fair','used') DEFAULT 'good',
  `location` varchar(100) DEFAULT 'Nairobi',
  `views` int(11) NOT NULL DEFAULT 0,
  `weight_kg` decimal(8,3) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `image_url` varchar(255) DEFAULT NULL,
  `images` text DEFAULT NULL COMMENT 'JSON array of image paths or comma separated'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `category_id`, `sku`, `price`, `sale_price`, `stock_quantity`, `description`, `short_description`, `condition`, `location`, `views`, `weight_kg`, `is_featured`, `is_active`, `is_available`, `created_at`, `updated_at`, `image_url`, `images`) VALUES
(5, 'Bed 4*6', 'bed-4x6', 1, NULL, 9000.00, NULL, 0, NULL, 'Good condition double bed frame', 'good', 'Nairobi', 6, NULL, 0, 1, 1, '2026-01-29 08:54:10', '2026-01-31 13:23:03', 'images/bed2.jpg.jpeg', NULL),
(6, 'JBL subwoofer', 'jbl-subwoofer', 2, NULL, 3000.00, NULL, 0, NULL, 'Powerful bass, barely used', 'good', 'Nairobi', 0, NULL, 0, 1, 1, '2026-01-29 08:54:10', NULL, 'images/Jbl subwoofer.jpg.webp', NULL),
(7, 'Sofa set', 'sofa-set', 1, NULL, 8500.00, NULL, 0, NULL, '3+2+1 piece sofa set', 'good', 'Nairobi', 1, NULL, 0, 1, 1, '2026-01-29 08:54:10', '2026-01-29 23:13:55', 'images/sofa.jpg.jpeg', NULL),
(8, 'Washing machine', 'washing-machine', 3, NULL, 12000.00, NULL, 0, NULL, '7kg front loader', 'good', 'Nairobi', 0, NULL, 0, 1, 1, '2026-01-29 08:54:10', NULL, 'images/washing machine.jpg.webp', NULL),
(11, 'Basin', 'basin', 3, NULL, 400.00, NULL, 0, NULL, 'Hard plastic', 'good', 'Nairobi', 1, NULL, 0, 1, 1, '2026-01-31 13:14:28', '2026-01-31 13:14:37', 'uploads/1769883268_697e468432712.jpg', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_categories_parent_id` (`parent_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_products_category_id` (`category_id`),
  ADD KEY `idx_products_price` (`price`),
  ADD KEY `idx_products_is_active` (`is_active`),
  ADD KEY `idx_products_is_featured` (`is_featured`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
