-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2025 at 02:06 PM
-- Server version: 8.0.44-0ubuntu0.24.04.2
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `silakewa`
--

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `status_id` bigint UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `admin_notes` text,
  `admin_response_desc` text,
  `admin_response_loc` varchar(255) DEFAULT NULL,
  `admin_response_photo` varchar(255) DEFAULT NULL,
  `closed_by_user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id`, `user_id`, `status_id`, `title`, `description`, `location`, `image_path`, `admin_notes`, `admin_response_desc`, `admin_response_loc`, `admin_response_photo`, `closed_by_user_id`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 'Sampah Menumpuk di Sudut Blok A', 'Sudah 3 hari sampah tidak diangkut, bau menyengat.', 'Sudut Blok A dekat Pos Satpam', '/uploads/laporan/sampah_menumpuk.jpg', 'Tim Kebersihan sudah dikirim. Masalah teratasi.', 'Sampah telah diangkut seluruhnya dan area sudah disemprot disinfektan. Penanganan selesai pada 2025-12-09.', 'Area dekat Pos Satpam Blok A', '/uploads/bukti/sampah_terangkat.jpg', 1, '2025-12-10 04:49:48', '2025-12-10 04:49:48'),
(2, 3, 3, 'Kebocoran Pipa Air Utama', 'Tekanan air di rumah saya turun drastis sejak pagi, sepertinya ada kebocoran pipa utama.', 'Jalan Utama Blok B, depan rumah no. 5', '/uploads/laporan/pipa_bocor.jpg', 'Tim Teknik sudah dikerahkan. Diperlukan penggantian pipa hari ini.', NULL, NULL, NULL, NULL, '2025-12-10 04:49:48', '2025-12-11 16:41:20'),
(3, 2, 2, 'Pohon Tumbang Menghalangi Jalan', 'Ada pohon tumbang kecil menghalangi akses masuk mobil ke jalan Cendana.', 'Jalan Cendana, sebelum belokan', '/uploads/laporan/pohon_tumbang.jpg', NULL, NULL, NULL, NULL, NULL, '2025-12-10 04:49:48', '2025-12-11 15:25:17'),
(9, 0, 3, 'ada balap liar', 'balap liar diwaktu dini hari', 'jln.pantura', '', NULL, NULL, NULL, NULL, NULL, '2025-12-11 13:25:19', '2025-12-11 16:41:10'),
(12, 0, 1, 'hrekdjfkf', 'fkdsfj;kjfiouweknflkd dfkj dkfj dsjfaipe giug p', 'jln hahhdkjf', '1765471398_7.png', NULL, NULL, NULL, NULL, NULL, '2025-12-11 16:43:18', '2025-12-11 16:43:18'),
(13, 0, 1, 'kfirf', 'sFEWFWEF323', 'wefjiejfefwef', '', NULL, NULL, NULL, NULL, NULL, '2025-12-11 17:30:48', '2025-12-11 17:30:48'),
(14, 0, 4, 'OI498495894', 'kjiJJOIjklme;lkf;ewkf', 'ASDKFJEIFJO39FU923', '', 'anu', NULL, NULL, NULL, NULL, '2025-12-11 17:31:05', '2025-12-11 18:16:40'),
(15, 10, 3, 'alaaaah', 'kjfksdjfienvuoa f', 'jln madura', '', NULL, NULL, NULL, NULL, NULL, '2025-12-12 10:18:54', '2025-12-12 12:12:05'),
(16, 10, 4, 'qsQS', 'QsQS', 'QSQS', '', '23523', NULL, NULL, NULL, NULL, '2025-12-12 12:41:58', '2025-12-12 12:42:21'),
(17, 10, 1, 'jjjjgigy', 'gi', 'hui', '', NULL, NULL, NULL, NULL, NULL, '2025-12-12 12:43:06', '2025-12-12 12:43:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int UNSIGNED NOT NULL,
  `nik` varchar(20) NOT NULL COMMENT 'Nomor Induk Kependudukan (Untuk Login)',
  `nama_lengkap` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL COMMENT 'Digunakan untuk Verifikasi dan Reset Password',
  `role` varchar(50) NOT NULL DEFAULT 'warga' COMMENT 'Hak Akses: warga, admin',
  `foto_profil` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expiry` timestamp NULL DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nik`, `nama_lengkap`, `password`, `no_hp`, `role`, `foto_profil`, `created_at`, `otp_code`, `otp_expiry`, `is_verified`) VALUES
(4, '123', 'supri', '$2y$10$MDNMHU/xtOwf8qYDhorwlup3Seoc.1un9NpQWQYogBMSvv91J9AKO', '0812', 'admin', '4_1765537058.jpeg', '2025-12-11 20:20:07', '698397', '2025-12-11 23:23:27', 0),
(5, '44444', 'supri', '$2y$10$fyCAjoPJTG1d3oaEsgZ0YezNyHL89KpaVrLDi.2IHBdo2OGNf6Pe2', '0877', 'warga', 'default.jpg', '2025-12-11 21:48:30', NULL, NULL, 0),
(6, '777', 'anu', '$2y$10$tJAtYpVx0BC0DXXK89hIZu8FrR9ub8p0JVCNICqWdpFnLsrLuP34a', '0899', 'warga', 'default.jpg', '2025-12-11 21:57:30', NULL, NULL, 0),
(7, '000', 'bintang', '$2y$10$MX.WEEJtoUPLmScXhoS2EOnM3LVtP8FmpouOA5KK93ToZ7c2FPhSq', '08777', 'warga', 'default.jpg', '2025-12-11 22:01:48', NULL, NULL, 0),
(8, '666', 'ani', '$2y$10$H4ac0Jwft9y9otUkEumDI.hCgjegHq6iwQYR/7xFmNjr0c.WFn6SS', '087779', 'warga', 'default.jpg', '2025-12-11 22:14:26', NULL, NULL, 1),
(9, '969', 'azka', '$2y$10$FILXAb7M2i51blaxAeQw1eGvD2s0MTcT/grVRxxZm7LEQNw42DfLC', '1646', 'warga', 'default.jpg', '2025-12-12 05:59:20', NULL, NULL, 1),
(10, '12345678910', 'Azka Rijaalunnaafian', '$2y$10$DI/Z.zxrmCgRZkUiPqd8a.1pMiB2z3vTtgxhRrbDCxhIEW5qH3w/C', '085793774016', 'warga', '10_1765528603.jpeg', '2025-12-12 08:04:06', NULL, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `nik_unique` (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
