-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 05:13 AM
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
-- Database: `db_latihan_mandiri`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('latihan_mandiri_cache_wilayah_provinces_v2', 'a:38:{i:0;a:2:{s:4:\"code\";s:2:\"11\";s:4:\"name\";s:4:\"Aceh\";}i:1;a:2:{s:4:\"code\";s:2:\"12\";s:4:\"name\";s:14:\"Sumatera Utara\";}i:2;a:2:{s:4:\"code\";s:2:\"13\";s:4:\"name\";s:14:\"Sumatera Barat\";}i:3;a:2:{s:4:\"code\";s:2:\"14\";s:4:\"name\";s:4:\"Riau\";}i:4;a:2:{s:4:\"code\";s:2:\"15\";s:4:\"name\";s:5:\"Jambi\";}i:5;a:2:{s:4:\"code\";s:2:\"16\";s:4:\"name\";s:16:\"Sumatera Selatan\";}i:6;a:2:{s:4:\"code\";s:2:\"17\";s:4:\"name\";s:8:\"Bengkulu\";}i:7;a:2:{s:4:\"code\";s:2:\"18\";s:4:\"name\";s:7:\"Lampung\";}i:8;a:2:{s:4:\"code\";s:2:\"19\";s:4:\"name\";s:25:\"Kepulauan Bangka Belitung\";}i:9;a:2:{s:4:\"code\";s:2:\"21\";s:4:\"name\";s:14:\"Kepulauan Riau\";}i:10;a:2:{s:4:\"code\";s:2:\"31\";s:4:\"name\";s:29:\"Daerah Khusus Ibukota Jakarta\";}i:11;a:2:{s:4:\"code\";s:2:\"32\";s:4:\"name\";s:10:\"Jawa Barat\";}i:12;a:2:{s:4:\"code\";s:2:\"33\";s:4:\"name\";s:11:\"Jawa Tengah\";}i:13;a:2:{s:4:\"code\";s:2:\"34\";s:4:\"name\";s:26:\"Daerah Istimewa Yogyakarta\";}i:14;a:2:{s:4:\"code\";s:2:\"35\";s:4:\"name\";s:10:\"Jawa Timur\";}i:15;a:2:{s:4:\"code\";s:2:\"36\";s:4:\"name\";s:6:\"Banten\";}i:16;a:2:{s:4:\"code\";s:2:\"51\";s:4:\"name\";s:4:\"Bali\";}i:17;a:2:{s:4:\"code\";s:2:\"52\";s:4:\"name\";s:19:\"Nusa Tenggara Barat\";}i:18;a:2:{s:4:\"code\";s:2:\"53\";s:4:\"name\";s:19:\"Nusa Tenggara Timur\";}i:19;a:2:{s:4:\"code\";s:2:\"61\";s:4:\"name\";s:16:\"Kalimantan Barat\";}i:20;a:2:{s:4:\"code\";s:2:\"62\";s:4:\"name\";s:17:\"Kalimantan Tengah\";}i:21;a:2:{s:4:\"code\";s:2:\"63\";s:4:\"name\";s:18:\"Kalimantan Selatan\";}i:22;a:2:{s:4:\"code\";s:2:\"64\";s:4:\"name\";s:16:\"Kalimantan Timur\";}i:23;a:2:{s:4:\"code\";s:2:\"65\";s:4:\"name\";s:16:\"Kalimantan Utara\";}i:24;a:2:{s:4:\"code\";s:2:\"71\";s:4:\"name\";s:14:\"Sulawesi Utara\";}i:25;a:2:{s:4:\"code\";s:2:\"72\";s:4:\"name\";s:15:\"Sulawesi Tengah\";}i:26;a:2:{s:4:\"code\";s:2:\"73\";s:4:\"name\";s:16:\"Sulawesi Selatan\";}i:27;a:2:{s:4:\"code\";s:2:\"74\";s:4:\"name\";s:17:\"Sulawesi Tenggara\";}i:28;a:2:{s:4:\"code\";s:2:\"75\";s:4:\"name\";s:9:\"Gorontalo\";}i:29;a:2:{s:4:\"code\";s:2:\"76\";s:4:\"name\";s:14:\"Sulawesi Barat\";}i:30;a:2:{s:4:\"code\";s:2:\"81\";s:4:\"name\";s:6:\"Maluku\";}i:31;a:2:{s:4:\"code\";s:2:\"82\";s:4:\"name\";s:12:\"Maluku Utara\";}i:32;a:2:{s:4:\"code\";s:2:\"91\";s:4:\"name\";s:5:\"Papua\";}i:33;a:2:{s:4:\"code\";s:2:\"92\";s:4:\"name\";s:11:\"Papua Barat\";}i:34;a:2:{s:4:\"code\";s:2:\"93\";s:4:\"name\";s:13:\"Papua Selatan\";}i:35;a:2:{s:4:\"code\";s:2:\"94\";s:4:\"name\";s:12:\"Papua Tengah\";}i:36;a:2:{s:4:\"code\";s:2:\"95\";s:4:\"name\";s:16:\"Papua Pegunungan\";}i:37;a:2:{s:4:\"code\";s:2:\"96\";s:4:\"name\";s:16:\"Papua Barat Daya\";}}', 1797523950),
('latihan_mandiri_cache_wilayah_regencies_v2_31', 'a:6:{i:0;a:2:{s:4:\"code\";s:5:\"31.01\";s:4:\"name\";s:39:\"Kabupaten Administrasi Kepulauan Seribu\";}i:1;a:2:{s:4:\"code\";s:5:\"31.71\";s:4:\"name\";s:31:\"Kota Administrasi Jakarta Pusat\";}i:2;a:2:{s:4:\"code\";s:5:\"31.72\";s:4:\"name\";s:31:\"Kota Administrasi Jakarta Utara\";}i:3;a:2:{s:4:\"code\";s:5:\"31.73\";s:4:\"name\";s:31:\"Kota Administrasi Jakarta Barat\";}i:4;a:2:{s:4:\"code\";s:5:\"31.74\";s:4:\"name\";s:33:\"Kota Administrasi Jakarta Selatan\";}i:5;a:2:{s:4:\"code\";s:5:\"31.75\";s:4:\"name\";s:31:\"Kota Administrasi Jakarta Timur\";}}', 1797523950);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_17_013536_create_personal_access_tokens_table', 1),
(5, '2026_12_17_013611_create_products_table', 2),
(6, '2026_12_17_013613_create_orders_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `province_code` varchar(20) NOT NULL,
  `province_name` varchar(100) NOT NULL,
  `city_code` varchar(20) NOT NULL,
  `city_name` varchar(100) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `description`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'Laptop ASUS', 'PRD-001', 'Laptop untuk kebutuhan perkuliahan.', 7500000.00, 10, '2026-12-16 18:53:07', '2026-12-16 18:53:07'),
(2, 'Mouse Wireless', 'PRD-002', 'Mouse wireless untuk komputer.', 150000.00, 25, '2026-12-16 18:53:07', '2026-12-16 18:53:07'),
(3, 'Keyboard Mechanical', 'PRD-003', 'Keyboard untuk kebutuhan komputer.', 450000.00, 15, '2026-12-16 18:53:07', '2026-12-16 18:53:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('jb0np21oRz9C9FsLno4UGQnVjpZPNdjE6f8dUSmB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 OPR/142.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidkxhRHc0dFBnOTVYVWVpcEtJOEk3cVRhM1h1WWticU1rSmVYZkZsSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797480749);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
