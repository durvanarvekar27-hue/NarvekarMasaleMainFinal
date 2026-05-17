-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Mar 19, 2026 at 05:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `narvekar_masala`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(13, 'durva narvekar', 'durvanarvekar27@gmail.com', '$2y$10$ZZtu.HJ7rljdnIyjktPKreVi3LwuEy8LQS9/FUNCIB9izKaelBONK', '2026-03-12 13:36:40'),
(14, 'Sanika shetve', 'sanikashetve18@gmail.com', '$2y$10$A5q/l6rffAVvH28Z1Ii8oed15.M1ASEA6p6GI8QeJ8TAqIwz3ciA2', '2026-03-12 14:02:54');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_date` datetime DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `vendor` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `quantity`, `unit_price`, `price`, `slug`, `description`, `image`, `created_at`, `vendor`) VALUES
(1, 'Malvani Garam Masala', 0, 0.00, 600.00, 'malvani-garam-masala', 'Authentic Malvani spice blend for rich coastal flavor.', 'img1.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(2, 'Malvani Mutton & Chicken Masala', 0, 0.00, 700.00, 'malvani-mutton-chicken-masala', 'Special masala for tasty Malvani curries.', 'img2.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(3, 'Malvani Fish Masala', 0, 0.00, 600.00, 'malvani-fish-masala', 'Traditional spice mix for fish dishes.', 'img3.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(4, 'Bedagi Fish Masala', 0, 0.00, 800.00, 'bedagi-fish-masala', 'Mild aromatic masala for fish.', 'img4.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(5, 'Bedagi Garam Masala', 0, 0.00, 800.00, 'bedagi-garam-masala', 'Balanced spice mix.', 'img5.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(6, 'Bedagi Mutton & Chicken Masala', 0, 0.00, 900.00, 'bedagi-mutton-chicken-masala', 'Rich spicy masala.', 'img6.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(7, 'Malvani Chilli Powder', 0, 0.00, 600.00, 'malvani-chilli-powder', 'Spicy red chilli powder.', 'img7.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(8, 'Bedagi Chilli Powder', 0, 0.00, 800.00, 'bedagi-chilli-powder', 'Bright red mild chilli powder.', 'img8.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(9, 'Kashmiri Chilli Powder', 0, 0.00, 800.00, 'kashmiri-chilli-powder', 'Deep red color chilli.', 'img9.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(10, 'Teja Tikhat Mirchi Powder', 0, 0.00, 800.00, 'teja-tikhat-mirchi-powder', 'Extra spicy chilli powder.', 'img10.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(11, 'Dhana Powder', 0, 0.00, 500.00, 'dhana-powder', 'Fresh coriander powder.', 'img11.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(12, 'Turmeric Powder', 0, 0.00, 500.00, 'turmeric-powder', 'Pure turmeric powder.', 'img12.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(13, 'Miri Powder', 0, 0.00, 800.00, 'miri-powder', 'Black pepper powder.', 'img13.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(14, 'Jeera Powder', 0, 0.00, 800.00, 'jeera-powder', 'Roasted cumin powder.', 'img14.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(15, 'Lonche Masala', 0, 0.00, 700.00, 'lonche-masala', 'Pickle spice mix.', 'img15.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(16, 'Kanda Lasun Masala', 1, 500.00, 500.00, 'kanda-lasun-masala', 'Onion garlic masala.', 'img16.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(17, 'Goda Masala', 1, 700.00, 700.00, 'goda-masala', 'Maharashtrian sweet-spicy masala.', 'img17.jpg', '2026-02-13 16:18:59', 'Narvekar Masala'),
(22, 'Garam Saman Powder', 1, 1200.00, 1200.00, 'garam-saman-powder', 'Whole spices blend.', 'img 18.jpg', '2026-03-12 14:47:47', 'Narvekar Masala');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `phone`, `dob`, `address`, `created_at`) VALUES
(32, 'isha narvekar', 'ishanarvekar32@gmail.com', '$2y$10$etwbc0RUT5fIsu2.QlfBuu7PyLOfa4xLzbDtGlwQGc8PyVXkDSJhK', '+917358954826', '2005-09-27', 'sawarwad', '2026-03-07 14:22:55'),
(33, 'sunil narvekar', 'sunilnarvekar2@gmail.com', '$2y$10$zU5d4QhuyKQMsZgcgwBIve/X4LL3boJMkzpT1sY/DESdpXoTvDf7y', '+917856941230', '1968-07-15', 'b-335 vaishyawada sawantwadi', '2026-03-07 14:26:50'),
(34, 'arya shetve ', 'aryashetve12@gmail.com', '$2y$10$a8Q4qaCrfyJTDPxB8o9nSO76HLh24NcoBVLciRDMTH4URw5CT/rUC', '+915896748142', '2004-08-15', 'b-335 vaishyawada ', '2026-03-07 14:31:12'),
(35, 'aakash jadhav ', 'aakash@gmail.com', '$2y$10$lav.WZKyDG8gp.K4nlLD0euWr0EwjyiP1kLJs.276vSVnK3oX.cwi', '+919865741230', '2001-07-27', 'mumbai maharastra ', '2026-03-08 04:04:11'),
(36, 'taksh narvekar ', 'takshnarvekar05@gmail.com', '$2y$10$WwG0joIUFM6EROX5UBynOedS3dedrrnXxT2WBEQNOoKflYFkdsIhq', '+917538974652', '2007-03-05', 'b-335 vaishyawada sawantwadi', '2026-03-08 05:40:05'),
(37, 'test user', 'testuser@example.com', '$2y$10$1uvjEbxxNbQWtpbVJAi3wuCANb2k45GmZOZWyuxlwmpxlKcqnc9pq', '+919876543210', '2002-08-14', 'mumbai maharastra ', '2026-03-08 05:50:51'),
(43, 'durva narvekar', 'durvanarvkear78@gmail.com', '$2y$10$Gif.PlnkN.T8GO8OSCwRheE1SGIu6y./Nl3zQ8Hk/63UWJ2WfZfUW', '+919865784123', '2005-08-27', 'b-335 vaishyawada ', '2026-03-13 07:23:54'),
(44, 'Durva Narvekar', 'durvanarvekar09@gmail.com', '$2y$10$xyBBTpr5BapGOTYcnGUOYelhJGIgJqkanHwsyjmpaHShFf.u90hmW', '+919458612378', '2005-09-27', 'b-335 vaishyawada ', '2026-03-13 07:26:05');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `added_on`, `product_name`, `quantity`) VALUES
(58, 39, 1, '2026-03-09 13:42:34', 'Malvani Garam Masala', 1),
(59, 39, 2, '2026-03-09 13:42:42', 'Malvani Mutton & Chicken Masala', 1),
(61, 39, 4, '2026-03-09 13:43:11', 'Bedagi Fish Masala', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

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
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
