-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 05:27 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kantingo`
--

-- --------------------------------------------------------

--
-- Table structure for table `canteens`
--

CREATE TABLE `canteens` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `canteens`
--

INSERT INTO `canteens` (`id`, `name`, `location`, `description`, `is_active`, `created_at`) VALUES
(1, 'Kantin Limo (mitos)', 'Alam Goib', 'area kantin goib, hanya orang tertentu yang dapat mengaksesnya', 1, '2026-12-12 12:25:45'),
(2, 'Kantin Pondok Labu', 'Parkiran APU', 'Kantin terpadu dekat perpustakaan dan parkiran', 1, '2026-12-12 12:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `sort_order`, `created_at`) VALUES
(1, 'Makanan Berat', 'bi-egg-fried', 1, '2026-12-12 12:25:45'),
(2, 'Minuman', 'bi-cup-straw', 2, '2026-12-12 12:25:45'),
(3, 'Camilan', 'bi-cookie', 3, '2026-12-12 12:25:45'),
(4, 'Paket Hemat', 'bi-box2-heart', 4, '2026-12-12 12:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(10) UNSIGNED NOT NULL,
  `warung_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `sold_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `warung_id`, `category_id`, `name`, `description`, `price`, `image_path`, `is_available`, `sold_count`, `created_at`) VALUES
(1, 1, 1, 'Nasi Ayam Geprek Sambal Bawang', 'Ayam goreng tepung renyah digeprek dengan sambal bawang pedas dan nasi hangat.', 15000, 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&auto=format&fit=crop&q=80', 1, 43, '2026-12-12 12:25:45'),
(2, 1, 1, 'Nasi Goreng Spesial', 'Nasi goreng kampung dengan telur mata sapi, suwiran ayam, dan kerupuk.', 16000, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600&auto=format&fit=crop&q=80', 1, 29, '2026-12-12 12:25:45'),
(3, 1, 2, 'Es Teh Manis Jumbo', 'Teh melati seduh segar dengan es batu dan gula asli.', 4000, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&auto=format&fit=crop&q=80', 1, 66, '2026-12-12 12:25:45'),
(4, 1, 4, 'Paket Geprek + Es Teh', 'Paket hemat nasi ayam geprek lengkap dengan es teh manis.', 18000, 'https://images.unsplash.com/photo-1562967914-608f82629710?w=600&auto=format&fit=crop&q=80', 1, 34, '2026-12-12 12:25:45'),
(5, 2, 1, 'Mie Ayam Bakso Komplit', 'Mie kenyal dengan topping ayam kecap, sawi hijau, dan 3 butir bakso sapi.', 14000, 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=600&auto=format&fit=crop&q=80', 1, 31, '2026-12-12 12:25:45'),
(6, 2, 2, 'Es Kopi Susu Gula Aren', 'Espresso house blend dengan susu segar dan gula aren.', 12000, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&auto=format&fit=crop&q=80', 1, 50, '2026-12-12 12:25:45'),
(7, 2, 3, 'Pisang Goreng Crispy', 'Pisang kepok goreng tepung renyah dengan taburan keju dan cokelat.', 8000, 'img_6b1f6fe1d221c1.68922426.jpg', 1, 19, '2026-12-12 12:25:45'),
(8, 2, 3, 'Tahu Crispy Sambal Kecap', 'Tahu goreng dadu renyah disajikan dengan cocolan sambal kecap pedas.', 7000, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80', 1, 22, '2026-12-12 12:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `warung_id` int(10) UNSIGNED NOT NULL,
  `pickup_time` varchar(50) DEFAULT NULL,
  `subtotal` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `service_fee` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('menunggu_pembayaran','diproses','siap','selesai','dibatalkan','kadaluarsa') NOT NULL DEFAULT 'menunggu_pembayaran',
  `notes` text DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `warung_id`, `pickup_time`, `subtotal`, `service_fee`, `total`, `status`, `notes`, `completed_at`, `created_at`) VALUES
(1, 'KG-261212-O4EY', 5, 1, '20:45', 16000, 2000, 18000, 'selesai', '', '2026-12-12 20:30:18', '2026-12-12 13:29:43'),
(2, 'KG-261214-LSTL', 5, 1, '10:40', 19000, 2000, 21000, 'selesai', '', '2026-12-14 11:18:21', '2026-12-14 03:23:36'),
(5, 'KG-261214-ZLVX', 5, 2, '11:05', 12000, 2000, 14000, 'kadaluarsa', '', NULL, '2026-12-14 03:47:53'),
(6, 'KG-261214-RJNV', 5, 2, '11:25', 12000, 2000, 14000, 'diproses', '', NULL, '2026-12-14 04:06:39');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` int(10) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `subtotal` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `menu_name`, `quantity`, `unit_price`, `notes`, `subtotal`) VALUES
(1, 1, 2, 'Nasi Goreng Spesial', 1, 16000, '', 16000),
(2, 2, 3, 'Es Teh Manis Jumbo', 1, 4000, '', 4000),
(3, 2, 1, 'Nasi Ayam Geprek Sambal Bawang', 1, 15000, '', 15000),
(4, 5, 6, 'Es Kopi Susu Gula Aren', 1, 12000, '', 12000),
(5, 6, 6, 'Es Kopi Susu Gula Aren', 1, 12000, '', 12000);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `method` enum('qris') NOT NULL DEFAULT 'qris',
  `amount` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','paid','expired') NOT NULL DEFAULT 'pending',
  `expires_at` datetime NOT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `code`, `method`, `amount`, `status`, `expires_at`, `paid_at`, `created_at`) VALUES
(1, 1, 'PAY-6B1D4C47CA457', 'qris', 18000, 'paid', '2026-12-12 20:44:43', '2026-12-12 20:29:45', '2026-12-12 13:29:43'),
(2, 2, 'PAY-6B1F613855002', 'qris', 21000, 'paid', '2026-12-14 10:38:36', '2026-12-14 10:24:03', '2026-12-14 03:23:36'),
(3, 5, 'PAY-6B1F66E920A56', 'qris', 14000, 'expired', '2026-12-14 11:02:53', NULL, '2026-12-14 03:47:53'),
(4, 6, 'PAY-6B1F6B4F24F84', 'qris', 14000, 'paid', '2026-12-14 11:21:39', '2026-12-14 11:06:40', '2026-12-14 04:06:39');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `warung_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `warung_id`, `order_id`, `rating`, `comment`, `created_at`) VALUES
(1, 5, 1, 1, 5, 'nasgornya mantap, JOSJIS BOLO!!', '2026-12-12 13:30:34'),
(2, 5, 1, 2, 5, 'josjis', '2026-12-14 04:18:38');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES
('service_fee', '2000', NULL, '2026-12-12 12:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','warung_owner','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Admin KantinGO', 'admin@kantingo.test', '081200000001', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'admin', '2026-12-12 12:25:45'),
(2, 'Ibu Sari', 'mitra1@kantingo.test', '081200000002', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'warung_owner', '2026-12-12 12:25:45'),
(3, 'Mas Budi', 'mitra2@kantingo.test', '081200000003', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'warung_owner', '2026-12-12 12:25:45'),
(4, 'Teh Rina', 'mitra3@kantingo.test', '081200000004', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'warung_owner', '2026-12-12 12:25:45'),
(5, 'Andi Pratama', 'pembeli1@kantingo.test', '081200000005', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'customer', '2026-12-12 12:25:45'),
(6, 'Siti Rahma', 'pembeli2@kantingo.test', '081200000006', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'customer', '2026-12-12 12:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `wallet` enum('platform','warung') NOT NULL,
  `warung_id` int(10) UNSIGNED DEFAULT NULL,
  `order_id` int(10) UNSIGNED DEFAULT NULL,
  `withdrawal_id` int(10) UNSIGNED DEFAULT NULL,
  `entry_type` enum('payment_received','merchant_credit','withdrawal_request','withdrawal_refund') NOT NULL,
  `direction` enum('in','out') NOT NULL,
  `amount` int(10) UNSIGNED NOT NULL,
  `balance_after` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `wallet`, `warung_id`, `order_id`, `withdrawal_id`, `entry_type`, `direction`, `amount`, `balance_after`, `description`, `created_at`) VALUES
(1, 'platform', 1, 1, NULL, 'payment_received', 'in', 18000, NULL, 'Pembayaran pesanan KG-261212-O4EY', '2026-12-12 20:29:45'),
(2, 'platform', 1, 1, NULL, 'merchant_credit', 'out', 16000, NULL, 'Dana pesanan KG-261212-O4EY diteruskan ke mitra', '2026-12-12 20:30:06'),
(3, 'warung', 1, 1, NULL, 'merchant_credit', 'in', 16000, 16000, 'Penjualan pesanan KG-261212-O4EY', '2026-12-12 20:30:06'),
(4, 'platform', 1, 2, NULL, 'payment_received', 'in', 21000, NULL, 'Pembayaran pesanan KG-261214-LSTL', '2026-12-14 10:24:03'),
(5, 'platform', 2, 6, NULL, 'payment_received', 'in', 14000, NULL, 'Pembayaran pesanan KG-261214-RJNV', '2026-12-14 11:06:40'),
(6, 'platform', 1, 2, NULL, 'merchant_credit', 'out', 19000, NULL, 'Dana pesanan KG-261214-LSTL diteruskan ke mitra', '2026-12-14 11:18:07'),
(7, 'warung', 1, 2, NULL, 'merchant_credit', 'in', 19000, 35000, 'Penjualan pesanan KG-261214-LSTL', '2026-12-14 11:18:07');

-- --------------------------------------------------------

--
-- Table structure for table `warungs`
--

CREATE TABLE `warungs` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(10) UNSIGNED NOT NULL,
  `canteen_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `opening_hours` varchar(50) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `estimated_minutes` int(10) UNSIGNED NOT NULL DEFAULT 15,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 0.00,
  `review_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT 1,
  `wallet_balance` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `bank_name` varchar(50) DEFAULT NULL,
  `bank_account_number` varchar(30) DEFAULT NULL,
  `bank_account_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warungs`
--

INSERT INTO `warungs` (`id`, `owner_id`, `canteen_id`, `name`, `description`, `opening_hours`, `logo_path`, `estimated_minutes`, `rating_avg`, `review_count`, `status`, `rejection_reason`, `is_open`, `wallet_balance`, `bank_name`, `bank_account_number`, `bank_account_name`, `created_at`) VALUES
(1, 2, 1, 'Warung Bu Sari', 'Spesialis ayam geprek, nasi goreng, dan lauk rumahan hangat.', '07:00 - 16:00', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600&auto=format&fit=crop&q=80', 12, 5.00, 2, 'approved', NULL, 1, 35000, NULL, NULL, NULL, '2026-12-12 12:25:45'),
(2, 3, 2, 'Kedai Mie & Kopi Mas Budi', 'Aneka mie ayam, kopi susu kekinian, dan camilan gorengan hangat.', '08:00 - 17:00', 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600&auto=format&fit=crop&q=80', 15, 4.65, 10, 'approved', NULL, 1, 0, NULL, NULL, NULL, '2026-12-12 12:25:45'),
(3, 4, 1, 'Warung Seblak Teh Rina', 'Seblak kuah pedas dan jajanan khas Bandung.', '09:00 - 16:00', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&auto=format&fit=crop&q=80', 15, 0.00, 0, 'pending', NULL, 0, 0, NULL, NULL, NULL, '2026-12-12 12:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(10) UNSIGNED NOT NULL,
  `warung_id` int(10) UNSIGNED NOT NULL,
  `amount` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','paid','rejected') NOT NULL DEFAULT 'pending',
  `bank_name` varchar(50) NOT NULL,
  `bank_account_number` varchar(30) NOT NULL,
  `bank_account_name` varchar(100) NOT NULL,
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  `processed_by` int(10) UNSIGNED DEFAULT NULL,
  `reference_note` varchar(255) DEFAULT NULL,
  `rejection_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `canteens`
--
ALTER TABLE `canteens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menus_warung` (`warung_id`),
  ADD KEY `fk_menus_category` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_orders_order_code` (`order_code`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `fk_orders_warung` (`warung_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_menu` (`menu_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_payments_code` (`code`),
  ADD KEY `fk_payments_order` (`order_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reviews_order_id` (`order_id`),
  ADD KEY `fk_reviews_user` (`user_id`),
  ADD KEY `fk_reviews_warung` (`warung_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`),
  ADD KEY `fk_settings_updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wallet_tx_order_entry` (`order_id`,`wallet`,`entry_type`),
  ADD KEY `idx_wallet_tx_warung_created` (`warung_id`,`created_at`),
  ADD KEY `fk_wallet_tx_withdrawal` (`withdrawal_id`);

--
-- Indexes for table `warungs`
--
ALTER TABLE `warungs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_warungs_owner` (`owner_id`),
  ADD KEY `fk_warungs_canteen` (`canteen_id`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_withdrawals_warung` (`warung_id`),
  ADD KEY `fk_withdrawals_processed_by` (`processed_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `canteens`
--
ALTER TABLE `canteens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `warungs`
--
ALTER TABLE `warungs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `fk_menus_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menus_warung` FOREIGN KEY (`warung_id`) REFERENCES `warungs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_warung` FOREIGN KEY (`warung_id`) REFERENCES `warungs` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_warung` FOREIGN KEY (`warung_id`) REFERENCES `warungs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `fk_settings_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `fk_wallet_tx_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wallet_tx_warung` FOREIGN KEY (`warung_id`) REFERENCES `warungs` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wallet_tx_withdrawal` FOREIGN KEY (`withdrawal_id`) REFERENCES `withdrawals` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `warungs`
--
ALTER TABLE `warungs`
  ADD CONSTRAINT `fk_warungs_canteen` FOREIGN KEY (`canteen_id`) REFERENCES `canteens` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_warungs_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `fk_withdrawals_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_withdrawals_warung` FOREIGN KEY (`warung_id`) REFERENCES `warungs` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
