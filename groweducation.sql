-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 04, 2026 at 11:10 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `groweducation`
--

-- --------------------------------------------------------

--
-- Table structure for table `latihan`
--

CREATE TABLE `latihan` (
  `id` int NOT NULL,
  `bab` int NOT NULL,
  `soal` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `latihan`
--

INSERT INTO `latihan` (`id`, `bab`, `soal`, `jawaban`, `created_at`, `updated_at`) VALUES
(1, 1, 'Apa itu IPA?', 'Ilmu Pengetahuan Alam', '2025-11-24 22:30:15', '2025-11-24 22:30:15'),
(2, 1, 'Sebutkan tiga sistem tubuh manusia!', 'Pencernaan, Peredaran, Pernapasan', '2025-11-24 22:30:15', '2025-11-24 22:30:15'),
(3, 2, 'Apa yang dimaksud energi kinetik?', 'Energi yang dimiliki benda karena geraknya', '2025-11-24 22:30:15', '2025-11-24 22:30:15');

-- --------------------------------------------------------

--
-- Table structure for table `latihan_bab`
--

CREATE TABLE `latihan_bab` (
  `id` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `instruksi` text COLLATE utf8mb4_general_ci NOT NULL,
  `deadline` date DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `waktu_menit` int NOT NULL DEFAULT '30',
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `latihan_bab`
--

INSERT INTO `latihan_bab` (`id`, `judul`, `instruksi`, `deadline`, `catatan`, `waktu_menit`, `gambar`, `created_at`) VALUES
(17, 'A', 'Kerjakan latihan ini dengan jujur sesuai pemahaman kamu. Selamat mengerjakan!', NULL, '', 30, NULL, '2026-01-18 15:15:18'),
(18, 'B', 'Kerjakan latihan ini dengan jujur sesuai pemahaman kamu. Selamat mengerjakan!', NULL, '', 30, NULL, '2026-01-18 15:15:40');

-- --------------------------------------------------------

--
-- Table structure for table `latihan_nilai`
--

CREATE TABLE `latihan_nilai` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `bab_id` int NOT NULL,
  `jumlah_benar` int DEFAULT '0',
  `total_soal` int DEFAULT '0',
  `nilai` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `latihan_nilai`
--

INSERT INTO `latihan_nilai` (`id`, `user_id`, `bab_id`, `jumlah_benar`, `total_soal`, `nilai`, `created_at`) VALUES
(1, 1, 2, 0, 2, 0, '2025-11-25 03:42:32'),
(2, 1, 2, 0, 2, 0, '2025-11-25 03:44:43'),
(3, 1, 2, 0, 2, 0, '2025-11-25 06:26:02'),
(4, 1, 2, 0, 0, 0, '2025-11-25 06:29:19'),
(5, 1, 2, 0, 0, 1, '2025-11-25 06:29:22'),
(6, 1, 2, 0, 0, 1, '2025-11-26 16:34:13'),
(7, 1, 2, 0, 0, 0, '2025-11-26 16:49:31'),
(8, 1, 2, 0, 0, 0, '2025-11-26 16:49:59'),
(9, 1, 2, 0, 0, 1, '2025-11-26 16:50:14'),
(10, 1, 2, 0, 0, 1, '2025-11-26 17:11:37'),
(11, 3, 2, 0, 0, 0, '2025-11-26 17:17:41'),
(12, 1, 3, 0, 0, 1, '2025-11-26 17:24:10'),
(13, 1, 4, 0, 0, 2, '2025-11-26 18:53:34'),
(14, 1, 4, 0, 0, 4, '2025-11-26 18:54:59'),
(15, 1, 3, 0, 0, 0, '2025-11-26 19:16:39'),
(16, 1, 6, 0, 0, 0, '2025-11-26 20:02:55'),
(17, 1, 6, 0, 0, 0, '2025-11-26 20:03:49'),
(18, 1, 6, 0, 0, 1, '2025-11-26 20:04:31'),
(19, 1, 9, 0, 0, 1, '2025-11-26 21:42:10'),
(20, 1, 11, 0, 0, 1, '2025-11-26 21:52:25'),
(21, 1, 11, 0, 0, 1, '2025-11-26 21:52:59'),
(22, 1, 11, 0, 0, 1, '2025-11-26 21:53:51'),
(23, 1, 11, 0, 0, 1, '2025-11-26 21:54:06'),
(24, 1, 12, 0, 0, 0, '2025-11-26 22:05:08'),
(25, 1, 13, 0, 0, 1, '2025-11-26 22:44:36'),
(26, 1, 14, 0, 0, 50, '2025-12-02 04:35:13'),
(27, 2, 14, 0, 0, 50, '2025-12-02 04:37:57'),
(28, 1, 15, 0, 0, 100, '2025-12-02 06:54:04'),
(29, 1, 16, 0, 0, 0, '2026-01-18 15:09:22'),
(30, 2, 16, 0, 0, 0, '2026-01-18 15:10:48'),
(31, 2, 17, 0, 0, 0, '2026-01-18 15:18:07'),
(32, 2, 18, 0, 0, 0, '2026-01-18 15:18:27'),
(33, 1, 17, 0, 0, 0, '2026-01-18 15:34:04');

-- --------------------------------------------------------

--
-- Table structure for table `latihan_soal`
--

CREATE TABLE `latihan_soal` (
  `id` int NOT NULL,
  `bab_id` int NOT NULL,
  `nomor_soal` int NOT NULL,
  `pertanyaan` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar_soal` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tipe_soal` enum('pg','essay','benar_salah') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pg',
  `pilihan_a` text COLLATE utf8mb4_general_ci,
  `pilihan_b` text COLLATE utf8mb4_general_ci,
  `pilihan_c` text COLLATE utf8mb4_general_ci,
  `pilihan_d` text COLLATE utf8mb4_general_ci,
  `pilihan_e` text COLLATE utf8mb4_general_ci,
  `kunci_jawaban` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jawaban_essay` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `latihan_soal`
--

INSERT INTO `latihan_soal` (`id`, `bab_id`, `nomor_soal`, `pertanyaan`, `gambar_soal`, `tipe_soal`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `pilihan_e`, `kunci_jawaban`, `jawaban_essay`) VALUES
(25, 17, 1, 'Anjay', NULL, 'pg', 'a', 's', 'd', 'f', '', 'A', NULL),
(26, 18, 1, 'Anjir', NULL, 'pg', 'z', 'x', 'c', 'xv', '', 'A', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int NOT NULL,
  `bab` int NOT NULL,
  `urutan` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `bab`, `urutan`, `judul`, `konten`, `created_at`, `updated_at`) VALUES
(9, 2, 4, 'ekosistem', '<p>halooo wor\r\nDFGDkmkjhhdsijknjdhfjk\r\ndsncnmdfnjg\r\nsdf,e\r\n\r\nfdkmknhrjmskdmf</p><div style=\'text-align:center;margin:30px 0;\'>\r\n                            <img src=\'../assets/materi/materi_1764225349_6927f14588979.png\' alt=\'Gambar materi\' style=\'max-width:100%;height:auto;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);\'>\r\n                        </div><div style=\'text-align:center;margin:40px 0;position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.15);\'>\r\n                                <iframe src=\'https://www.youtube.com/embed/JeMx0ftqtf8\' \r\n                                        style=\'position:absolute;top:0;left:0;width:100%;height:100%;border:0;\' \r\n                                        allowfullscreen title=\'Video YouTube\' loading=\'lazy\'></iframe>\r\n                            </div><p>jndjjhksmdjhwujiodxnncms\r\ncxndjshd</p><p>cnjsznfdkdmvnjhijskm</p>', '2025-11-26 22:35:49', '2025-11-26 22:37:19'),
(11, 3, 3, 'cpnyp', '<p>ha;*lo halo</p>', '2025-12-02 06:49:30', '2025-12-02 06:49:30');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_latihan`
--

CREATE TABLE `nilai_latihan` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `bab_id` int NOT NULL,
  `jumlah_soal` int NOT NULL,
  `jumlah_benar` int NOT NULL DEFAULT '0',
  `jumlah_salah` int NOT NULL DEFAULT '0',
  `nilai` decimal(5,2) NOT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nilai_latihan`
--

INSERT INTO `nilai_latihan` (`id`, `user_id`, `bab_id`, `jumlah_soal`, `jumlah_benar`, `jumlah_salah`, `nilai`, `tanggal`) VALUES
(1, 1, 14, 2, 2, 0, 100.00, '2025-12-02 12:15:49'),
(2, 1, 14, 2, 0, 2, 0.00, '2025-12-02 12:16:23'),
(3, 1, 14, 2, 1, 1, 50.00, '2025-12-02 12:16:30'),
(4, 1, 14, 2, 2, 0, 100.00, '2025-12-02 12:20:16'),
(5, 1, 14, 2, 2, 0, 100.00, '2025-12-02 12:20:53');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_siswa`
--

CREATE TABLE `nilai_siswa` (
  `id` int NOT NULL,
  `siswa_id` int DEFAULT NULL,
  `latihan_id` int DEFAULT NULL,
  `skor` int DEFAULT NULL,
  `total_soal` int DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('murid','guru') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'murid',
  `kelas` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nip` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `kelas`, `nip`, `foto`, `created_at`) VALUES
(1, 'syafa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Syafa Yuliandra', 'murid', 'X-RPL-1', NULL, 'default.jpg', '2025-11-24 22:30:15'),
(2, 'budi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'murid', 'XI-AK-2', NULL, 'default.jpg', '2025-11-24 22:30:15'),
(3, 'pakde', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pak Dedi S.Pd', 'guru', NULL, '198001012003', 'default.jpg', '2025-11-24 22:30:15'),
(4, 'buana', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bu Ana Maria M.Pd', 'guru', NULL, '198512342007', 'default.jpg', '2025-11-24 22:30:15'),
(5, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'guru', NULL, NULL, 'default.jpg', '2025-11-24 22:30:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `latihan`
--
ALTER TABLE `latihan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bab` (`bab`);

--
-- Indexes for table `latihan_bab`
--
ALTER TABLE `latihan_bab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `latihan_nilai`
--
ALTER TABLE `latihan_nilai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `latihan_soal`
--
ALTER TABLE `latihan_soal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bab_id` (`bab_id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bab_urutan` (`bab`,`urutan`),
  ADD KEY `idx_judul` (`judul`);

--
-- Indexes for table `nilai_latihan`
--
ALTER TABLE `nilai_latihan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai_siswa`
--
ALTER TABLE `nilai_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `latihan`
--
ALTER TABLE `latihan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `latihan_bab`
--
ALTER TABLE `latihan_bab`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `latihan_nilai`
--
ALTER TABLE `latihan_nilai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `latihan_soal`
--
ALTER TABLE `latihan_soal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `nilai_latihan`
--
ALTER TABLE `nilai_latihan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nilai_siswa`
--
ALTER TABLE `nilai_siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `latihan_soal`
--
ALTER TABLE `latihan_soal`
  ADD CONSTRAINT `latihan_soal_ibfk_1` FOREIGN KEY (`bab_id`) REFERENCES `latihan_bab` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
