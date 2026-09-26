-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2026 at 01:27 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `exotiveg_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Leafy Greens', 'Fresh and premium leafy vegetables', '2026-09-04 07:19:15'),
(2, 'Premium Vegetables', 'High-quality exotic vegetables', '2026-09-04 07:19:15'),
(3, 'Root Vegetables', 'Premium exotic root vegetables', '2026-09-04 07:19:15'),
(4, 'Mushrooms', 'Fresh exotic mushroom varieties', '2026-09-04 07:19:15'),
(5, 'Salad Vegetables', 'Fresh vegetables suitable for salads', '2026-09-04 07:19:15'),
(6, 'Test Vegetables', 'Temporary category for testing admin category management.', '2026-09-26 07:38:18');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('New','Read','Replied') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Pranav Chougule', 'pran@gmail.com', '7418529630', 'product inquiry', 'i want know more about product', 'New', '2026-09-26 10:45:02'),
(2, 'Pranav Chougule', 'pran@gmail.com', '7418529630', 'product inquiry', 'i want inquery about product quality', 'Read', '2026-09-26 10:45:35');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash on Delivery',
  `order_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `address`, `city`, `state`, `pincode`, `total_amount`, `status`, `payment_method`, `order_status`, `created_at`) VALUES
(1, 1, 'Pran Ch', 'pran@gmail.com', '7418529630', 'shaniwar peth pune', 'Pune', 'Maharashatra', '411130', '990.00', 'Delivered', 'Cash on Delivery', 'Delivered', '2026-09-24 13:23:55'),
(2, 2, 'Tejas Aute', 'tejas@gmail.com', '7418529631', 'ghokhale nagar', 'Pune', 'Maharashatra', '411301', '440.00', 'Processing', 'Cash on Delivery', 'Processing', '2026-09-26 08:37:25'),
(3, 2, 'Tejas Aute', 'tejas@gmail.com', '7418529631', 'wd adfs fsgsv dfv', 'dfe', 'erfe', '411231', '930.00', 'Processing', 'Cash on Delivery', 'Processing', '2026-09-26 09:56:44'),
(4, 2, 'Tejas Aute', 'tejas@gmail.com', '7418529631', 'dczx erf erf3re', 'efas', 'Maharashatra', '411234', '900.00', 'Cancelled', 'Cash on Delivery', 'Cancelled', '2026-09-26 10:03:29');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 2, 'Asparagus', '1.00', '320.00', '320.00'),
(2, 1, 4, 'Exotic Mushrooms', '1.00', '450.00', '450.00'),
(3, 1, 5, 'Cherry Tomatoes', '1.00', '220.00', '220.00'),
(4, 2, 5, 'Cherry Tomatoes', '2.00', '220.00', '440.00'),
(5, 3, 2, 'Asparagus', '1.00', '320.00', '320.00'),
(6, 3, 3, 'Zucchini', '1.00', '160.00', '160.00'),
(7, 3, 4, 'Exotic Mushrooms', '1.00', '450.00', '450.00'),
(8, 4, 4, 'Exotic Mushrooms', '2.00', '450.00', '900.00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(20) DEFAULT 'kg',
  `stock_quantity` decimal(10,2) DEFAULT 0.00,
  `origin` varchar(100) DEFAULT NULL,
  `shelf_life` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `unit`, `stock_quantity`, `origin`, `shelf_life`, `image`, `status`, `created_at`) VALUES
(1, 2, 'Broccoli', 'Fresh premium broccoli suitable for healthy meals and salads.', '180.00', 'kg', '25.00', 'Maharashtra', '5-7 Days', 'broccoli.jpg', 'active', '2026-09-04 07:19:29'),
(2, 2, 'Asparagus', 'Premium fresh asparagus with excellent taste and texture.', '320.00', 'kg', '13.00', 'Maharashtra', '4-6 Days', 'asparagus.jpg', 'active', '2026-09-04 07:19:29'),
(3, 2, 'Zucchini', 'Fresh green zucchini suitable for cooking and salads.', '160.00', 'kg', '19.00', 'Maharashtra', '5-7 Days', 'zucchini.jpg', 'active', '2026-09-04 07:19:29'),
(4, 4, 'Exotic Mushrooms', 'Fresh premium exotic mushrooms.', '450.00', 'kg', '8.00', 'Maharashtra', '3-5 Days', 'mushrooms.jpg', 'active', '2026-09-04 07:19:29'),
(5, 5, 'Cherry Tomatoes', 'Fresh and naturally sweet premium cherry tomatoes.', '220.00', 'kg', '27.00', 'Maharashtra', '5-7 Days', 'cherry-tomatoes.jpg', 'active', '2026-09-04 07:19:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Pranav Chougule', 'pran@gmail.com', '7418529630', '$2y$10$eF.n3Rr5u2PHKf2na4DCvOXLFqxund.3gpBTIZIePrgWwgtgWTf5a', 'admin', '2026-09-24 13:00:14'),
(2, 'Tejas Aute', 'tejas@gmail.com', '7418529631', '$2y$10$Lq3S34LmO0lO.wauGwxS.uuctzEulQuCmsC8Aw1ubt6aDkRCFlPNe', 'customer', '2026-09-26 08:35:47'),
(3, 'Test Customer', 'testcustomer@example.com', '9876543210', '$2y$10$ynjgHUpX5rrJOAPH3SOXD.ao77a0Kh6La8ici9n3s865.rYIpTHie', 'customer', '2026-09-26 09:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
