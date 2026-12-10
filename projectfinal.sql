-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2025 at 09:12 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

CREATE DATABASE IF NOT EXISTS `projectfinal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `projectfinal`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projectfinal`
--

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

CREATE TABLE `orderitems` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `size` varchar(10) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderitems`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `users_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','paid','shipped','completed','canceled') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `method` enum('credit_card','paypal','bank_transfer') DEFAULT NULL,
  `payment_status` enum('pending','completed','failed') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `name`, `description`, `price`, `stock_quantity`, `category`, `image_url`) VALUES
(1, 'Adidas 3-Stripes - Collegiate Green', 'A modern t-shirt with a design inspired by \'70s sportswear', 790.00, 54, 'Clothes', 'pic/clothes/clo1.png'),
(2, 'STUSSY', 'Premium streetwear fashion', 8450.00, 100, 'Clothes', 'pic/clothes/clo2.png'),
(3, 'Nike Sportswear', 'High-quality sports apparel', 2500.00, 100, 'Clothes', 'pic/clothes/clo3.png'),
(4, 'H&M Ribbed T-shirt', 'Casual ribbed t-shirt from H&M', 399.00, 100, 'Clothes', 'pic/clothes/clo4.png'),
(5, 'Work, Work, Work', 'Comfortable workwear for daily use', 389.00, 100, 'Clothes', 'pic/clothes/clo5.png'),
(6, 'TCHER T-SHIRT', 'Trendy and affordable t-shirt', 201.00, 100, 'Clothes', 'pic/clothes/clo6.png'),
(7, 'MLB - New York Yankees', 'Official MLB New York Yankees merchandise', 3450.00, 100, 'Clothes', 'pic/clothes/clo7.png'),
(8, 'Apichat Farm TaeBanswn', 'Unique local fashion piece', 1690.00, 100, 'Clothes', 'pic/clothes/clo8.png'),
(9, 'Dino Park - Blue', 'Fun and colorful t-shirt', 89.00, 100, 'Clothes', 'pic/clothes/clo9.png'),
(10, 'Power Rangers Hoody', 'Power Rangers themed hoodie', 390.00, 100, 'Clothes', 'pic/clothes/clo10.png'),
(11, 'Adidas Shoulder Bag', 'Stylish and practical shoulder bag from Adidas', 1800.00, 100, 'Bags', 'pic/bag/b01.png'),
(12, 'STAND OIL Bubble Bag', 'Trendy bubble bag from STAND OIL', 2189.00, 100, 'Bags', 'pic/bag/b02.png'),
(13, 'Longchamp LE PLIAGE', 'Elegant and durable Longchamp LE PLIAGE bag', 6300.00, 100, 'Bags', 'pic/bag/b03.png'),
(14, 'Bao Bao Issey Miyake', 'Unique Bao Bao Issey Miyake bag', 14900.00, 100, 'Bags', 'pic/bag/b04.png'),
(15, 'COACH HOUSTON FLIGHT', 'Stylish COACH HOUSTON FLIGHT bag', 5850.00, 100, 'Bags', 'pic/bag/b05.png'),
(16, 'Nike Gym Tote Bag', 'Versatile Nike Gym Tote Bag', 1350.00, 100, 'Bags', 'pic/bag/b06.png'),
(17, 'Adidas Duffel Bag', 'Practical Adidas Duffel Bag for the gym', 1300.00, 100, 'Bags', 'pic/bag/b07.png'),
(18, 'GENTLEWOMAN', 'Chic and stylish GENTLEWOMAN bag', 990.00, 100, 'Bags', 'pic/bag/b08.png'),
(19, 'NIKE Unisex Training Duffel', 'Unisex NIKE Training Duffel bag', 1500.00, 100, 'Bags', 'pic/bag/b09.png'),
(20, 'กระเป๋ากระสอบ', 'Simple and affordable กระเป๋ากระสอบ bag', 29.00, 100, 'Bags', 'pic/bag/b010.png'),
(21, 'Seiko SRPD79', 'Seiko SRPD79 wristwatch', 13300.00, 100, 'Watches', 'pic/watch/w01.png'),
(22, 'TUDOR Black Bay Chrono', 'TUDOR Black Bay Chrono wristwatch', 4535.00, 100, 'Watches', 'pic/watch/w02.png'),
(23, 'CITIZEN Strap 180 Day-Date', 'CITIZEN Strap 180 Day-Date wristwatch', 3640.00, 100, 'Watches', 'pic/watch/w03.png'),
(24, 'MIDO Commander II', 'MIDO Commander II wristwatch', 36314.00, 100, 'Watches', 'pic/watch/w04.png'),
(25, 'TISSOT Tradition', 'TISSOT Tradition Thin White wristwatch', 21390.00, 100, 'Watches', 'pic/watch/w05.png'),
(26, 'Revel Rev It Up', 'Revel Rev It Up wristwatch', 7900.00, 100, 'Watches', 'pic/watch/w06.png'),
(27, 'Revel Speedway', 'Revel Speedway wristwatch', 2890.00, 100, 'Watches', 'pic/watch/w07.png'),
(28, 'Ray-Ban RB3025', 'Ray-Ban RB3025 wristwatch', 6290.00, 100, 'Watches', 'pic/watch/w08.png'),
(29, 'warby parker Esme', 'warby parker Esme wristwatch', 1290.00, 100, 'Watches', 'pic/watch/w09.png'),
(30, 'Zunnies - Wrap-Around', 'Zunnies Wrap-Around wristwatch', 870.00, 100, 'Watches', 'pic/watch/w10.png'),
(31, 'Nintendo Switch', 'Nintendo Switch gaming console', 11690.00, 100, 'Electronics', 'pic/electronics/e01.png'),
(32, 'TOSHIBA Rice cooker', 'TOSHIBA Rice cooker for cooking rice', 849.00, 100, 'Electronics', 'pic/electronics/e02.png'),
(33, 'TEFAL Oil-free fryer', 'TEFAL Oil-free fryer for healthy cooking', 2990.00, 100, 'Electronics', 'pic/electronics/e03.png'),
(34, 'TOSHIBA Stainless kettle', 'TOSHIBA Stainless steel kettle', 799.00, 100, 'Electronics', 'pic/electronics/e04.png'),
(35, 'SONY WH-1000XM5', 'SONY WH-1000XM5 Wireless headphones', 10990.00, 100, 'Electronics', 'pic/electronics/e05.png'),
(36, 'PHILIPS Air purifier', 'PHILIPS Air purifier for fresh air', 7990.00, 100, 'Electronics', 'pic/electronics/e06.png'),
(37, 'DYSON Bladeless fan', 'DYSON Bladeless fan for cooling', 9900.00, 100, 'Electronics', 'pic/electronics/e07.png'),
(38, 'ELECTROLUX vacuum', 'ELECTROLUX vacuum cleaner', 2090.00, 100, 'Electronics', 'pic/electronics/e08.png'),
(39, 'JBL Go 4 Bluetooth', 'JBL Go 4 Bluetooth Speaker', 1990.00, 100, 'Electronics', 'pic/electronics/e09.png'),
(40, 'TEFAL Portable blender', 'TEFAL Portable blender for smoothies', 1450.00, 100, 'Electronics', 'pic/electronics/e10.png'),
(41, 'SAMSUNG Tab S9', 'SAMSUNG Tab S9 tablet', 23900.00, 100, 'Mobile', 'pic/mobile/M01.png'),
(42, 'SAMSUNG A55 5G', 'SAMSUNG A55 5G smartphone', 12999.00, 100, 'Mobile', 'pic/mobile/M02.png'),
(43, 'ASUS ROG Phone 8 Black', 'ASUS ROG Phone 8 Black smartphone', 24990.00, 100, 'Mobile', 'pic/mobile/M03.png'),
(44, 'iPhone 16 Pro', 'iPhone 16 Pro smartphone', 39900.00, 100, 'Mobile', 'pic/mobile/M04.png'),
(45, 'iPad Air', 'iPad Air table', 21900.00, 100, 'Mobile', 'pic/mobile/M05.png');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `report_id` int(10) NOT NULL,
  `report_name` varchar(100) NOT NULL,
  `report_email` varchar(100) NOT NULL,
  `report_message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `telephone` int(10) DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `orderItems_fk_orders` (`order_id`),
  ADD KEY `orderItems_fk_product` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `orders_fk_user` (`users_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `payment_fk_orders` (`order_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orderitems`
--
ALTER TABLE `orderitems`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `report_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD CONSTRAINT `fk_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orderItems_fk_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `orderItems_fk_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
