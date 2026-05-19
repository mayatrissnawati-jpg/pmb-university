-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2026 at 09:10 AM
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
-- Database: `pmb-university`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `role` enum('admin','mahasiswa') DEFAULT 'mahasiswa',
  `foto` varchar(255) DEFAULT NULL,
  `ijazah` varchar(255) DEFAULT NULL,
  `status_berkas` enum('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  `hasil` enum('Belum Ada','Lulus','Tidak Lulus') DEFAULT 'Belum Ada',
  `pembayaran` enum('Belum Bayar','Sudah Bayar') DEFAULT 'Belum Bayar',
  `ospek` enum('Belum','Sudah') DEFAULT 'Belum',
  `nik` varchar(50) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `ktp` varchar(255) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `daftar_ulang` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `jurusan`, `role`, `foto`, `ijazah`, `status_berkas`, `hasil`, `pembayaran`, `ospek`, `nik`, `no_hp`, `alamat`, `ktp`, `bukti_pembayaran`, `daftar_ulang`, `created_at`) VALUES
(1, 'Maya Trisnawati', 'admin@gmail.com', '$2y$10$EqpSMVWNlNFDbiyTVEYGzeP3FeTcjFryXuBKk8j9RJ5qh4v2scqau', 'Teknik Informatika', 'mahasiswa', NULL, NULL, 'Diterima', 'Belum Ada', 'Belum Bayar', 'Belum', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-19 02:04:42'),
(2, 'Qilaa', 'qilaaa@gmail.com', '$2y$10$SONo8nX/S//Mi96f86QHlOcahWgsDhd8SFhfzjiobft4i2CCjYGaa', 'Sistem Informasi', 'admin', NULL, NULL, 'Menunggu', 'Belum Ada', 'Belum Bayar', 'Belum', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-19 02:04:42'),
(3, 'susi', 'susi@gmail.com', '$2y$10$kLgAgztUbe1r7ttIMl5kFuazkGARmAbLl8FO1yrz1C23ipLWGAZ1m', 'Akuntansi', 'mahasiswa', '1779171248_download.jpg', '1779171248_1601812904575_upload_5c4a0bfb5217fa77af4c2e7ef0437463.jpg', 'Menunggu', 'Belum Ada', 'Sudah Bayar', 'Belum', '2877655788', '086798753', 'Cirebon', '1779171248_KTM.jpeg', NULL, NULL, '2026-05-19 02:20:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
