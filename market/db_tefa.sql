-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 21, 2025 at 05:05 AM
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
-- Database: `db_tefa`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Cemilan'),
(2, 'Minuman'),
(3, 'Makanan Besar');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image_file` varchar(255) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `image_file`, `price`) VALUES
(15, 3, 'mie jebew', 'snapinstaapp-1080-309569018-1196084654453321-56613168461357732-n-cda57cb13307750e5d053ff3dd70bb69_600x400.jpg', 25000),
(17, 1, 'cilung', '6336c5233885a.jpg', 1000),
(21, 1, 'citul', 'd96f4e7be208eb43f44f8050c05fe038.jpg', 2500),
(22, 1, 'cireng kuah pedas', 'resep-viral-tiktok-cireng-kuah-pedas-23-juli-2022.jpg', 5000),
(23, 2, 'Boba Taro', 'OIP.jpeg', 5000),
(24, 2, 'Boba Durian', 'R.jpeg', 5000),
(25, 2, 'Boba Lavender', 'shutterstock_2164345273.jpg', 5000),
(27, 1, 'otak otak kripsy', 'Icip-icip-Otak-otak-Goreng-Krispi-Artha-Jaya-Jajanan-Anak-Sekolah-yang-Ngehits.jpg', 2500),
(29, 3, 'Nasi Goreng', 'OIP (1).jpeg', 15000),
(30, 3, 'Mie Goreng', 'mie.jpeg', 13000),
(31, 3, 'terong cabe', 'OIP (3).jpeg', 8000),
(32, 3, 'Tempe Cabe', 'Resep-Tempe-balado.jpg', 5000),
(33, 3, 'Ayam Geprek Nasi', '1ee47849c718834ca819976310bbd1b9.jpg', 10000),
(34, 2, 'Es teh Manis', '5d31ef90cd6c389e07bc48a08e583122.jpg', 3000),
(35, 1, 'Pisang Goreng Coklat Keju Maknyos', 'PISANG-KEJU.jpg', 5000),
(36, 1, 'Sosis Bakar Mekar', 'cara-membuat-sosis-bakar.jpg', 7000),
(37, 1, 'Corndog', 'c65bb18fe163e5e210d9f6d604392e14.jpg', 5000);

-- --------------------------------------------------------

--
-- Table structure for table `transactionproduct`
--

CREATE TABLE `transactionproduct` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactionproduct`
--

INSERT INTO `transactionproduct` (`id`, `transaction_id`, `product_id`, `price`, `qty`, `subtotal`) VALUES
(108, 60, 36, 7000, 1, 7000),
(109, 60, 35, 5000, 1, 5000),
(110, 60, 34, 3000, 1, 3000),
(111, 61, 22, 5000, 1, 5000),
(112, 62, 23, 5000, 1, 5000),
(113, 63, 22, 5000, 1, 5000),
(114, 64, 34, 3000, 1, 3000);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `grandtotal` int(11) NOT NULL,
  `payment_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `date`, `grandtotal`, `payment_status`) VALUES
(60, 29, '2025-10-15', 15000, 'paid'),
(61, 29, '2025-10-15', 5000, 'paid'),
(62, 31, '2025-10-15', 5000, 'paid'),
(63, 31, '2025-10-15', 5000, 'paid'),
(64, 30, '2025-10-15', 3000, 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `address`, `role`) VALUES
(18, 'admin@gmail.com', '$2y$10$nce.NdyQ2it6TSYsboaW5.KJT8RRfDLyieJWMsPiYaiT3N5R/fQP2', 'admin', 'Depok', 'admin'),
(29, 'rara@gmail.com', '$2y$10$EefTG1zgF/OKcPGJPOnOqecf/gTgdv/1NiaJHrcrQlFNLWkAtxcqq', 'rara', 'kukusan', 'admin'),
(30, 'yoni@gmail.com', '$2y$10$2iFElhZGl0Nl35kXOwW0sOMTtubqcO2J6sVuPqsqSnKAr3q7HroYq', 'yoni imut', 'jl. apa aja deh', 'customer'),
(31, 'chn@gmail.com', '$2y$10$xVgxo4jCLosmYoiz36TQ4.h5R39q9KKcz72ABRSpJ/1c9gfTJ3ujm', 'chann', 'psh', 'customer'),
(32, 'yanto@gmail.com', '$2y$10$iOLeoNJ8sRCWyIcBOd2oJ.ElkNJR6WsZA37tBKptvdLFxJwi8su3m', 'yanto', 'jl.nusantara', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `transactionproduct`
--
ALTER TABLE `transactionproduct`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `transactionproduct`
--
ALTER TABLE `transactionproduct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `transactionproduct`
--
ALTER TABLE `transactionproduct`
  ADD CONSTRAINT `transactionproduct_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`),
  ADD CONSTRAINT `transactionproduct_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
