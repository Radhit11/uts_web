-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 02:49 PM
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
-- Database: `db_pinjamin`
--

-- --------------------------------------------------------

--
-- Table structure for table `gedung_admin`
--

CREATE TABLE `gedung_admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gedung_admin`
--

INSERT INTO `gedung_admin` (`id`, `nama`, `deskripsi`, `gambar`, `fasilitas`, `status`) VALUES
(1, 'Gedung SBSN', 'Bisa digunakan untuk kegiatan akademik dan juga non akademik', 'gedung asbn.jpg', NULL, 'aktif'),
(2, 'Gedung PKM', 'Untuk kegiatan yang membutuhkan ruangan besar', 'gedungPKM.jpg', NULL, 'aktif'),
(3, 'Lapangan Uko', 'Lapangan olahraga ', 'lap uko.jpeg', NULL, 'aktif'),
(6, 'gedung C', 'Untuk seminar dan kegiatan akademik', 'gedung C.jpg', NULL, 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `informasi_admin`
--

CREATE TABLE `informasi_admin` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi_admin`
--

CREATE TABLE `notifikasi_admin` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `pesan` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `dibaca` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi_admin`
--

INSERT INTO `notifikasi_admin` (`id`, `user_id`, `pesan`, `waktu`, `dibaca`) VALUES
(1, 4, 'Pengajuan baru dari dadada untuk gedung Lapangan Uko', '2025-11-30 04:28:24', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_admin`
--

CREATE TABLE `pengajuan_admin` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `gedung_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `nama_peminjam` varchar(100) DEFAULT NULL,
  `no_wa` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_admin`
--

INSERT INTO `pengajuan_admin` (`id`, `user_id`, `gedung_id`, `tanggal`, `keperluan`, `status`, `tanggal_selesai`, `nama_peminjam`, `no_wa`) VALUES
(1, 4, NULL, '2025-11-27', 'Kegiatan: APIP | Instansi: APP | Peserta: 6', 'ditolak', NULL, NULL, NULL),
(2, 4, NULL, '2025-11-29', 'main futsal', 'disetujui', NULL, NULL, NULL),
(3, 4, NULL, '2025-11-20', 'adaddad', 'disetujui', NULL, NULL, NULL),
(4, 3, NULL, '2025-12-10', 'Untuk Seminar bang ', 'disetujui', NULL, NULL, NULL),
(5, 4, 3, '2025-12-03', 'olahraga', 'disetujui', NULL, NULL, NULL),
(6, 4, 6, '2025-12-16', 'acara keluarga\r\n', 'disetujui', '2025-12-25', NULL, NULL),
(7, 4, 6, '2025-12-01', 'main ', 'ditolak', '2025-12-03', 'radit', '08231312313'),
(8, 4, 6, '2025-12-10', 'dadadada', 'ditolak', '2025-12-18', 'dadad1213123123', '213123123'),
(9, 4, 3, '2222-02-22', 'dadadada', 'ditolak', '2222-02-23', 'dadada', '123123213');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `tipe_pengguna` enum('mahasiswa','dosen','umum') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `tipe_pengguna`) VALUES
(3, 'User', 'User@gmail.com', '$2y$10$IamU3n2OzcAgseri6Z/9W.qwtBj2rByyarjehymJnVKl.YRaM8v0G', 'user', 'mahasiswa'),
(4, 'Administrator', 'admin@pnp.ac.id', '$2y$10$ANz8aZgI08b.pL0jJwVmGuRjqXmgVM3NrW8ROuarLk9C5pv5N6Q7S', 'admin', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gedung_admin`
--
ALTER TABLE `gedung_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `informasi_admin`
--
ALTER TABLE `informasi_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi_admin`
--
ALTER TABLE `notifikasi_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notif_user_id` (`user_id`);

--
-- Indexes for table `pengajuan_admin`
--
ALTER TABLE `pengajuan_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_gedung_id` (`gedung_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gedung_admin`
--
ALTER TABLE `gedung_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `informasi_admin`
--
ALTER TABLE `informasi_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifikasi_admin`
--
ALTER TABLE `notifikasi_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengajuan_admin`
--
ALTER TABLE `pengajuan_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifikasi_admin`
--
ALTER TABLE `notifikasi_admin`
  ADD CONSTRAINT `fk_notifikasi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengajuan_admin`
--
ALTER TABLE `pengajuan_admin`
  ADD CONSTRAINT `fk_pengajuan_gedung` FOREIGN KEY (`gedung_id`) REFERENCES `gedung_admin` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pengajuan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
