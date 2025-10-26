-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql105.byetcluster.com
-- Waktu pembuatan: 25 Okt 2025 pada 05.32
-- Versi server: 11.4.7-MariaDB
-- Versi PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `b15_40251191_xyra_database`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `message_type` enum('info','announcement','warning','success','urgent') DEFAULT 'info',
  `template_used` varchar(50) DEFAULT 'default',
  `is_read` tinyint(1) DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `message_type`, `template_used`, `is_read`, `created_by`, `created_at`) VALUES
(1, 2, 'Slamat Datang New User', 'Slamat Datang Di Xyra Shop, Smoga Beta Disini Dan Bisa Berjualan Denggan Aman.', 'info', 'congratulations', 1, 1, '2025-10-24 19:00:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_source` enum('admin','user') DEFAULT 'admin',
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `payment_method` enum('DANA','OVO','SeaBank') NOT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `account_details` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_settings`
--

CREATE TABLE `payment_settings` (
  `id` int(11) NOT NULL,
  `payment_method` enum('DANA','OVO','SeaBank') NOT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `qr_code_url` varchar(255) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payment_settings`
--

INSERT INTO `payment_settings` (`id`, `payment_method`, `account_number`, `account_name`, `qr_code_url`, `instructions`, `is_active`, `updated_at`) VALUES
(1, 'DANA', '081234567890', 'Xyra Official', NULL, 'Transfer ke nomor DANA di atas, lalu upload bukti transfer', 1, '2025-10-24 18:32:36'),
(2, 'OVO', '081234567890', 'Xyra Official', NULL, 'Transfer ke nomor OVO di atas, lalu upload bukti transfer', 1, '2025-10-24 18:32:36'),
(3, 'SeaBank', '9012345678', 'Xyra Official', NULL, 'Transfer ke rekening SeaBank di atas, lalu upload bukti transfer', 1, '2025-10-24 18:32:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `level` int(11) NOT NULL,
  `rank_tier` varchar(50) DEFAULT NULL,
  `diamonds` int(11) DEFAULT 0,
  `skins` int(11) DEFAULT 0,
  `characters` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 1,
  `status` enum('available','sold','reserved') DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `title`, `description`, `level`, `rank_tier`, `diamonds`, `skins`, `characters`, `price`, `image_url`, `stock`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Free Fire Account - Heroic Level 65', 'Akun Free Fire dengan banyak skin langka dan karakter premium', 65, 'Heroic', 15000, 45, 'Chrono, K, Alok, Skyler, DJ Alok', '750000.00', NULL, 1, 'available', '2025-10-24 18:32:36', '2025-10-24 18:32:36'),
(2, 'Free Fire Account - Grand Master Level 72', 'Akun sultan dengan koleksi bundle eksklusif', 72, 'Grand Master', 25000, 78, 'Semua karakter tersedia', '1500000.00', NULL, 1, 'available', '2025-10-24 18:32:36', '2025-10-24 18:32:36'),
(3, 'Free Fire Account - Diamond Level 58', 'Akun siap push rank dengan skin keren', 58, 'Diamond', 8000, 32, 'Chrono, Alok, K, Hayato', '500000.00', NULL, 1, 'available', '2025-10-24 18:32:36', '2025-10-24 18:32:36'),
(4, 'Free Fire Account - Platinum Level 45', 'Akun starter dengan beberapa skin bagus', 45, 'Platinum', 5000, 18, 'DJ Alok, K, Hayato', '300000.00', NULL, 1, 'available', '2025-10-24 18:32:36', '2025-10-24 18:32:36'),
(5, 'Free Fire Account - Master Level 68', 'Akun siap tournament dengan emote langka', 68, 'Master', 18000, 56, 'Chrono, K, Alok, Skyler, Wukong', '950000.00', NULL, 1, 'available', '2025-10-24 18:32:36', '2025-10-24 18:32:36'),
(6, 'Free Fire Account - Elite Level 52', 'Akun dengan koleksi pet dan skin vehicle', 52, 'Elite', 6500, 24, 'Alok, K, Hayato, Moco', '400000.00', NULL, 1, 'available', '2025-10-24 18:32:36', '2025-10-24 18:32:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'gemini_api_key', 'AIzaSyDD4f1A2OJhGUoW_sLmz0LvUD9BIqW73ww', 'Google Gemini API Key untuk AI Chat', '2025-10-25 05:14:04'),
(2, 'gemini_api_url', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent', 'Google Gemini API URL', '2025-10-25 05:14:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_muted` tinyint(1) DEFAULT 0,
  `is_banned` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `profile_photo`, `address`, `is_admin`, `is_verified`, `is_muted`, `is_banned`, `created_at`, `updated_at`) VALUES
(1, 'xyraofficial', 'admin@xyraofficial.com', '$2y$10$SOOq4dWmpi.GZ4O7jA00H.TkieSzTFnFRwrDlsTxirNH66vvKxTUO', 'Xyra Official', NULL, 'uploads/profiles/profile_1_1761357161.png', NULL, 1, 1, 0, 0, '2025-10-24 18:32:36', '2025-10-25 01:52:41'),
(2, 'testuser', 'testuser@gmail.com', '$2y$10$KsOrTgBTms7mJ8hEwcPBd.BRsAYJGsJ.b94RZakWbnBvL.fgmzYom', 'test user saja', '0895325844493', 'uploads/profiles/profile_2_1761355431.png', 'JL. ELANG TARA TARA LINGKUNGAN 2 SULAWESI UTARA', 0, 0, 1, 0, '2025-10-24 18:56:33', '2025-10-25 02:28:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_products`
--

CREATE TABLE `user_products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `level` int(11) NOT NULL,
  `rank_tier` varchar(50) DEFAULT NULL,
  `diamonds` int(11) DEFAULT 0,
  `skins` int(11) DEFAULT 0,
  `characters` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `account_email` varchar(255) DEFAULT NULL,
  `account_password` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','sold') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `payment_settings`
--
ALTER TABLE `payment_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_method` (`payment_method`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `user_products`
--
ALTER TABLE `user_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payment_settings`
--
ALTER TABLE `payment_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `user_products`
--
ALTER TABLE `user_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_products`
--
ALTER TABLE `user_products`
  ADD CONSTRAINT `user_products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
