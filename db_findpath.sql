-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 08:28 PM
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
-- Database: `db_findpath`
--

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_aktivitas`
--

CREATE TABLE `jawaban_aktivitas` (
  `jawaban_id` int(11) NOT NULL,
  `riwayat_id` varchar(20) NOT NULL,
  `kode_aktivitas` varchar(20) NOT NULL,
  `jawaban` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawaban_aktivitas`
--

INSERT INTO `jawaban_aktivitas` (`jawaban_id`, `riwayat_id`, `kode_aktivitas`, `jawaban`) VALUES
(1, 'rwy2', 'AK01', 1),
(2, 'rwy2', 'AK02', 0),
(3, 'rwy2', 'AK03', 1),
(4, 'rwy2', 'AK04', 0),
(5, 'rwy2', 'AK05', 1),
(6, 'rwy2', 'AK06', 0),
(7, 'rwy2', 'AK07', 1),
(8, 'rwy2', 'AK08', 0),
(9, 'rwy3', 'AK01', 0),
(10, 'rwy3', 'AK02', 0),
(11, 'rwy3', 'AK03', 0),
(12, 'rwy3', 'AK04', 0),
(13, 'rwy3', 'AK05', 0),
(14, 'rwy3', 'AK06', 0),
(15, 'rwy3', 'AK07', 0),
(16, 'rwy3', 'AK08', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_minat`
--

CREATE TABLE `jawaban_minat` (
  `jawaban_id` int(11) NOT NULL,
  `riwayat_id` varchar(20) NOT NULL,
  `kode_minat` varchar(20) NOT NULL,
  `jawaban` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawaban_minat`
--

INSERT INTO `jawaban_minat` (`jawaban_id`, `riwayat_id`, `kode_minat`, `jawaban`) VALUES
(1, 'rwy2', 'MN01', 0),
(2, 'rwy2', 'MN02', 1),
(3, 'rwy2', 'MN03', 0),
(4, 'rwy2', 'MN04', 1),
(5, 'rwy2', 'MN05', 0),
(6, 'rwy2', 'MN06', 1),
(7, 'rwy2', 'MN07', 0),
(8, 'rwy3', 'MN01', 0),
(9, 'rwy3', 'MN02', 0),
(10, 'rwy3', 'MN03', 0),
(11, 'rwy3', 'MN04', 0),
(12, 'rwy3', 'MN05', 0),
(13, 'rwy3', 'MN06', 0),
(14, 'rwy3', 'MN07', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_nilai`
--

CREATE TABLE `jawaban_nilai` (
  `jawaban_id` int(11) NOT NULL,
  `riwayat_id` varchar(20) NOT NULL,
  `kode_nilai` varchar(20) NOT NULL,
  `nilai_input` decimal(4,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawaban_nilai`
--

INSERT INTO `jawaban_nilai` (`jawaban_id`, `riwayat_id`, `kode_nilai`, `nilai_input`) VALUES
(1, 'rwy1', 'NL01', 6.00),
(2, 'rwy2', 'NL01', 6.00),
(3, 'rwy2', 'NL02', 4.00),
(4, 'rwy2', 'NL03', 5.00),
(5, 'rwy2', 'NL04', 7.00),
(6, 'rwy2', 'NL05', 3.00),
(7, 'rwy2', 'NL06', 6.00),
(8, 'rwy2', 'NL07', 3.00),
(9, 'rwy2', 'NL08', 5.00),
(10, 'rwy2', 'NL09', 1.00),
(11, 'rwy2', 'NL10', 2.00),
(12, 'rwy2', 'NL11', 4.00),
(13, 'rwy2', 'NL12', 2.00),
(14, 'rwy3', 'NL01', 5.00),
(15, 'rwy3', 'NL02', 5.00),
(16, 'rwy3', 'NL03', 5.00),
(17, 'rwy3', 'NL04', 5.00),
(18, 'rwy3', 'NL05', 5.00),
(19, 'rwy3', 'NL06', 5.00),
(20, 'rwy3', 'NL07', 5.00),
(21, 'rwy3', 'NL08', 5.00),
(22, 'rwy3', 'NL09', 5.00),
(23, 'rwy3', 'NL10', 5.00),
(24, 'rwy3', 'NL11', 5.00),
(25, 'rwy3', 'NL12', 5.00);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria_aktivitas`
--

CREATE TABLE `kriteria_aktivitas` (
  `kode_aktivitas` varchar(20) NOT NULL,
  `nama_kriteria` text NOT NULL,
  `bobot_persen` decimal(5,2) NOT NULL,
  `pro_rpl_poin` int(11) DEFAULT 0,
  `pro_sk_poin` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria_aktivitas`
--

INSERT INTO `kriteria_aktivitas` (`kode_aktivitas`, `nama_kriteria`, `bobot_persen`, `pro_rpl_poin`, `pro_sk_poin`) VALUES
('AK01', 'Terlibat dalam kegiatan perakitan, perawatan, atau perbaikan komputer/laptop', 12.50, 5, 25),
('AK02', 'Mengonfigurasi Jaringan (WiFi, LAN, Router) untuk kebutuhan pribadi atau kelompok', 12.50, 10, 20),
('AK03', 'Aktif di komunitas developer atau startup', 12.50, 30, 0),
('AK04', 'Freelance proyek aplikasi atau website', 12.50, 30, 0),
('AK05', 'Sering mengikuti bootcamp atau pelatihan coding', 12.50, 25, 5),
('AK06', 'Terbiasa melakukan debugging dan perbaikan kode program secara mandiri', 12.50, 20, 10),
('AK07', 'Membantu maintenance lab komputer kampus', 12.50, 0, 30),
('AK08', 'Menjadi teknisi acara kampus (setting jaringan, audio, CCTV)', 12.50, 5, 25);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria_minat`
--

CREATE TABLE `kriteria_minat` (
  `kode_minat` varchar(20) NOT NULL,
  `nama_kriteria` text NOT NULL,
  `bobot_persen` decimal(5,2) NOT NULL,
  `pro_rpl_poin` int(11) DEFAULT 0,
  `pro_sk_poin` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria_minat`
--

INSERT INTO `kriteria_minat` (`kode_minat`, `nama_kriteria`, `bobot_persen`, `pro_rpl_poin`, `pro_sk_poin`) VALUES
('MN01', 'Berminat mengembangkan aplikasi sederhana untuk membantu tugas sehari-hari.', 14.28, 25, 5),
('MN02', 'Senang mengotak-atik software/aplikasi baru di laptop atau HP', 14.28, 20, 10),
('MN03', 'Tertarik mengeksplorasi game modding atau membuat game kecil-kecilan', 14.28, 25, 5),
('MN04', 'Tertarik pada perangkat elektronik sederhana seperti Arduino, sensor, atau robot mini', 14.28, 5, 25),
('MN05', 'Tertarik dengan teknologi IoT dan perangkat pintar rumah', 14.28, 10, 20),
('MN06', 'Tertarik membuat desain UI, poster, atau konten digital sederhana', 14.28, 15, 5),
('MN07', 'Tertarik membuat website atau blog pribadi untuk menyalurkan ide', 14.32, 25, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria_nilai`
--

CREATE TABLE `kriteria_nilai` (
  `kode_nilai` varchar(20) NOT NULL,
  `mata_kuliah` varchar(100) NOT NULL,
  `arah_penjurusan` enum('RPL','SK') NOT NULL,
  `bobot_persen` decimal(5,2) NOT NULL,
  `nilai_batas_atas` int(11) NOT NULL DEFAULT 80,
  `skor_max` int(11) NOT NULL DEFAULT 75,
  `skor_min` int(11) NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria_nilai`
--

INSERT INTO `kriteria_nilai` (`kode_nilai`, `mata_kuliah`, `arah_penjurusan`, `bobot_persen`, `nilai_batas_atas`, `skor_max`, `skor_min`) VALUES
('NL01', 'Dasar-Dasar Pemrograman (DDP)', 'RPL', 8.33, 80, 75, 5),
('NL02', 'Struktur Data & Algoritma (SDA)', 'RPL', 8.33, 80, 75, 5),
('NL03', 'Sistem Basis Data (SBD)', 'RPL', 8.33, 80, 75, 5),
('NL04', 'Pemrograman Berorientasi Objek (PBO)', 'RPL', 8.33, 80, 75, 5),
('NL05', 'Pemrograman Web', 'RPL', 8.33, 80, 75, 5),
('NL06', 'Rekayasa Perangkat Lunak (RPL)', 'RPL', 8.33, 80, 75, 5),
('NL07', 'Arsitektur Komputer (Arkom)', 'SK', 8.33, 80, 75, 5),
('NL08', 'Sistem Operasi', 'SK', 8.33, 80, 75, 5),
('NL09', 'Jaringan Komputer (Jarkom)', 'SK', 8.33, 80, 75, 5),
('NL10', 'Teknik Digital', 'SK', 8.33, 80, 75, 5),
('NL11', 'Sistem Mikrokontroler', 'SK', 8.33, 80, 75, 5),
('NL12', 'Robotik', 'SK', 8.33, 80, 75, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin1', '$2y$10$y8AR72YHT10/VY5qQk04Me7eXk4zBJh5C/vFcsjNnaWbwTjnkWamu');

-- --------------------------------------------------------

--
-- Table structure for table `tb_riwayat`
--

CREATE TABLE `tb_riwayat` (
  `riwayat_id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `skor_rpl` decimal(5,2) NOT NULL,
  `skor_sk` decimal(5,2) NOT NULL,
  `hasil_rekomendasi` varchar(10) DEFAULT NULL,
  `tanggal_konsultasi` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_riwayat`
--

INSERT INTO `tb_riwayat` (`riwayat_id`, `user_id`, `skor_rpl`, `skor_sk`, `hasil_rekomendasi`, `tanggal_konsultasi`) VALUES
('rwy1', 'mhs1', 38.31, 28.10, 'RPL', '2025-10-10 01:22:06'),
('rwy2', 'mhs1', 38.31, 28.10, 'RPL', '2025-10-10 01:25:36'),
('rwy3', 'mhs2', 24.37, 24.37, 'RPL', '2025-10-10 01:27:50');

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `user_id` varchar(20) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `angkatan` varchar(4) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status_rekomendasi` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`user_id`, `nim`, `nama`, `email`, `angkatan`, `password`, `status_rekomendasi`, `created_at`) VALUES
('mhs1', '23080960001', 'bagus', 'bagus@gmail.com', '23', '$2y$10$elvvKfjAPpaqY1pb74Nsa.ymKcUWYuuYKR2KWHCrZjeK.w8eW86Rm', 1, '2025-10-09 18:21:08'),
('mhs2', '23080960002', 'faisal', 'faisal@gmail.com', '24', '$2y$10$g1MpFqjDduVErv5eaKFXNuyPLVggG1fMNZdWeFOMpkBGls5O4qLmG', 1, '2025-10-09 18:27:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jawaban_aktivitas`
--
ALTER TABLE `jawaban_aktivitas`
  ADD PRIMARY KEY (`jawaban_id`),
  ADD KEY `riwayat_id` (`riwayat_id`),
  ADD KEY `kode_aktivitas` (`kode_aktivitas`);

--
-- Indexes for table `jawaban_minat`
--
ALTER TABLE `jawaban_minat`
  ADD PRIMARY KEY (`jawaban_id`),
  ADD KEY `riwayat_id` (`riwayat_id`),
  ADD KEY `kode_minat` (`kode_minat`);

--
-- Indexes for table `jawaban_nilai`
--
ALTER TABLE `jawaban_nilai`
  ADD PRIMARY KEY (`jawaban_id`),
  ADD KEY `riwayat_id` (`riwayat_id`),
  ADD KEY `kode_nilai` (`kode_nilai`);

--
-- Indexes for table `kriteria_aktivitas`
--
ALTER TABLE `kriteria_aktivitas`
  ADD PRIMARY KEY (`kode_aktivitas`);

--
-- Indexes for table `kriteria_minat`
--
ALTER TABLE `kriteria_minat`
  ADD PRIMARY KEY (`kode_minat`);

--
-- Indexes for table `kriteria_nilai`
--
ALTER TABLE `kriteria_nilai`
  ADD PRIMARY KEY (`kode_nilai`);

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tb_riwayat`
--
ALTER TABLE `tb_riwayat`
  ADD PRIMARY KEY (`riwayat_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jawaban_aktivitas`
--
ALTER TABLE `jawaban_aktivitas`
  MODIFY `jawaban_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `jawaban_minat`
--
ALTER TABLE `jawaban_minat`
  MODIFY `jawaban_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `jawaban_nilai`
--
ALTER TABLE `jawaban_nilai`
  MODIFY `jawaban_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jawaban_aktivitas`
--
ALTER TABLE `jawaban_aktivitas`
  ADD CONSTRAINT `fk_jawaban_aktivitas_kriteria` FOREIGN KEY (`kode_aktivitas`) REFERENCES `kriteria_aktivitas` (`kode_aktivitas`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jawaban_aktivitas_riwayat` FOREIGN KEY (`riwayat_id`) REFERENCES `tb_riwayat` (`riwayat_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jawaban_minat`
--
ALTER TABLE `jawaban_minat`
  ADD CONSTRAINT `fk_jawaban_minat_kriteria` FOREIGN KEY (`kode_minat`) REFERENCES `kriteria_minat` (`kode_minat`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jawaban_minat_riwayat` FOREIGN KEY (`riwayat_id`) REFERENCES `tb_riwayat` (`riwayat_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jawaban_nilai`
--
ALTER TABLE `jawaban_nilai`
  ADD CONSTRAINT `fk_jawaban_nilai_kriteria` FOREIGN KEY (`kode_nilai`) REFERENCES `kriteria_nilai` (`kode_nilai`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jawaban_nilai_riwayat` FOREIGN KEY (`riwayat_id`) REFERENCES `tb_riwayat` (`riwayat_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_riwayat`
--
ALTER TABLE `tb_riwayat`
  ADD CONSTRAINT `tb_riwayat_fk_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
