-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 18, 2026 at 10:33 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `autowashdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `paket_layanan`
--

CREATE TABLE `paket_layanan` (
  `id_paket` int NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') NOT NULL,
  `deskripsi` text,
  `harga` decimal(12,2) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `paket_layanan`
--

INSERT INTO `paket_layanan` (`id_paket`, `nama_paket`, `jenis_kendaraan`, `deskripsi`, `harga`, `aktif`, `dibuat_pada`) VALUES
(1, 'Cuci Reguler Motor', 'Motor', 'Cuci bodi dan pengeringan kendaraan motor.', '15000.00', 1, '2026-12-13 09:00:11'),
(2, 'Cuci Premium Motor', 'Motor', 'Cuci bodi, detail ringan, dan pengeringan.', '25000.00', 1, '2026-12-13 09:00:11'),
(3, 'Cuci Reguler Mobil', 'Mobil', 'Cuci eksterior dan pengeringan kendaraan mobil.', '35000.00', 1, '2026-12-13 09:00:11'),
(4, 'Cuci Premium Mobil', 'Mobil', 'Cuci eksterior, interior ringan, dan pengeringan.', '55000.00', 1, '2026-12-13 09:00:11');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `pemesanan_id` int NOT NULL,
  `petugas_id` int NOT NULL,
  `metode` enum('Tunai') NOT NULL DEFAULT 'Tunai',
  `jumlah` decimal(12,2) NOT NULL,
  `tanggal_bayar` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `pemesanan_id`, `petugas_id`, `metode`, `jumlah`, `tanggal_bayar`) VALUES
(1, 1, 1, 'Tunai', '15000.00', '2026-12-18 03:26:22'),
(2, 4, 1, 'Tunai', '25000.00', '2026-12-18 15:54:37'),
(3, 7, 1, 'Tunai', '55000.00', '2026-12-18 16:06:33'),
(4, 8, 1, 'Tunai', '35000.00', '2026-12-18 16:11:50'),
(5, 15, 1, 'Tunai', '25000.00', '2026-12-15 09:40:00'),
(6, 16, 1, 'Tunai', '35000.00', '2026-12-16 11:45:00'),
(7, 17, 1, 'Tunai', '15000.00', '2026-12-17 15:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int NOT NULL,
  `kode_pemesanan` varchar(30) NOT NULL,
  `user_id` int DEFAULT NULL,
  `petugas_id` int DEFAULT NULL,
  `jenis_pemesanan` enum('Online','Langsung') NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') NOT NULL,
  `no_polisi` varchar(15) NOT NULL,
  `paket_id` int NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `tanggal_kedatangan` date NOT NULL,
  `jam_kedatangan` time NOT NULL,
  `status_pemesanan` enum('Menunggu','Dikonfirmasi','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  `status_pembayaran` enum('Belum Bayar','Lunas') NOT NULL DEFAULT 'Belum Bayar',
  `alasan_pembatalan` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `kode_pemesanan`, `user_id`, `petugas_id`, `jenis_pemesanan`, `nama_pelanggan`, `no_telepon`, `jenis_kendaraan`, `no_polisi`, `paket_id`, `nama_paket`, `harga`, `tanggal_kedatangan`, `jam_kedatangan`, `status_pemesanan`, `status_pembayaran`, `alasan_pembatalan`, `dibuat_pada`) VALUES
(1, 'AW-261213-322508', 2, 1, 'Online', 'Farel Saputra', '12345678', 'Motor', 'R 2020 AB', 1, 'Cuci Reguler Motor', '15000.00', '2026-12-15', '12:00:00', 'Selesai', 'Lunas', NULL, '2026-12-13 09:56:23'),
(2, 'AW-261213-CD0807', 2, NULL, 'Online', 'Farel Saputra', '12345678', 'Mobil', 'K 2122 KG', 4, 'Cuci Premium Mobil', '55000.00', '2026-12-14', '14:00:00', 'Dibatalkan', 'Belum Bayar', 'Dibatalkan oleh pelanggan', '2026-12-13 12:37:16'),
(3, 'AW-261213-BAF106', 2, NULL, 'Online', 'Farel Saputra', '12345678', 'Mobil', 'N 3120 CK', 3, 'Cuci Reguler Mobil', '35000.00', '2026-12-15', '10:00:00', 'Dibatalkan', 'Belum Bayar', 'Dibatalkan oleh pelanggan', '2026-12-13 18:54:02'),
(4, 'AW-261218-A1729A', 2, 1, 'Online', 'Farel Saputra', '12345678', 'Motor', 'L 5678 JJ', 2, 'Cuci Premium Motor', '25000.00', '2026-12-20', '13:00:00', 'Selesai', 'Lunas', NULL, '2026-12-17 20:25:13'),
(5, 'AW-261218-E14B3C', 4, NULL, 'Online', 'kevin', '081327665448', 'Motor', 'AB 6789 H', 1, 'Cuci Reguler Motor', '15000.00', '2026-12-18', '17:00:00', 'Dibatalkan', 'Belum Bayar', 'Dibatalkan oleh pelanggan', '2026-12-18 09:03:12'),
(6, 'AW-261218-C33FB3', 4, 1, 'Online', 'kevin', '081327665448', 'Mobil', 'B 6789 L', 3, 'Cuci Reguler Mobil', '35000.00', '2026-12-18', '17:00:00', 'Dibatalkan', 'Belum Bayar', 'ganti hari', '2026-12-18 09:04:11'),
(7, 'AW-261218-FFF490', NULL, 1, 'Langsung', 'tio', '081327665111', 'Mobil', 'YK 3977 G', 4, 'Cuci Premium Mobil', '55000.00', '2026-12-18', '16:15:00', 'Selesai', 'Lunas', NULL, '2026-12-18 09:06:07'),
(8, 'AW-261218-FEDC15', NULL, 1, 'Langsung', 'siti', '081327665112', 'Mobil', 'Z 9112 U', 3, 'Cuci Reguler Mobil', '35000.00', '2026-12-18', '17:00:00', 'Selesai', 'Lunas', NULL, '2026-12-18 09:09:09'),
(9, 'AW-261218-L00001', NULL, 1, 'Langsung', 'Rudi Hartono', '081234560004', 'Mobil', 'D 8821 KL', 4, 'Cuci Premium Mobil', '55000.00', '2026-12-18', '14:30:00', 'Dikonfirmasi', 'Belum Bayar', NULL, '2026-12-18 10:02:45'),
(10, 'AW-261218-L00002', NULL, 1, 'Langsung', 'Dewi Lestari', '', 'Motor', 'R 7712 MN', 1, 'Cuci Reguler Motor', '15000.00', '2026-12-18', '14:45:00', 'Dikonfirmasi', 'Belum Bayar', NULL, '2026-12-18 10:02:45'),
(11, 'AW-261218-L00003', NULL, 1, 'Langsung', 'Agus Setiawan', '081234560005', 'Motor', 'R 2305 QS', 2, 'Cuci Premium Motor', '25000.00', '2026-12-18', '13:15:00', 'Diproses', 'Belum Bayar', NULL, '2026-12-18 10:02:45'),
(12, 'AW-261218-L00004', NULL, 1, 'Langsung', 'Maya Anggraini', '081234560006', 'Mobil', 'B 4410 TU', 3, 'Cuci Reguler Mobil', '35000.00', '2026-12-18', '13:30:00', 'Diproses', 'Belum Bayar', NULL, '2026-12-18 10:02:45'),
(13, 'AW-261218-L00005', NULL, 1, 'Langsung', 'Hendra Wijaya', '081234560007', 'Motor', 'R 1188 VW', 1, 'Cuci Reguler Motor', '15000.00', '2026-12-18', '10:00:00', 'Selesai', 'Belum Bayar', NULL, '2026-12-18 10:02:45'),
(14, 'AW-261218-L00006', NULL, 1, 'Langsung', 'Lina Marlina', '', 'Mobil', 'R 6034 XZ', 4, 'Cuci Premium Mobil', '55000.00', '2026-12-18', '10:30:00', 'Selesai', 'Belum Bayar', NULL, '2026-12-18 10:02:45'),
(15, 'AW-261215-L00007', NULL, 1, 'Langsung', 'Eko Prasetyo', '081234560008', 'Motor', 'R 9921 AC', 2, 'Cuci Premium Motor', '25000.00', '2026-12-15', '09:00:00', 'Selesai', 'Lunas', NULL, '2026-12-18 10:02:45'),
(16, 'AW-261216-L00008', NULL, 1, 'Langsung', 'Sari Indah', '081234560009', 'Mobil', 'H 3347 BD', 3, 'Cuci Reguler Mobil', '35000.00', '2026-12-16', '11:00:00', 'Selesai', 'Lunas', NULL, '2026-12-18 10:02:45'),
(17, 'AW-261217-L00009', NULL, 1, 'Langsung', 'Tono Wibowo', '081234560010', 'Motor', 'R 4456 EF', 1, 'Cuci Reguler Motor', '15000.00', '2026-12-17', '15:20:00', 'Selesai', 'Lunas', NULL, '2026-12-18 10:02:45'),
(18, 'AW-261217-L00010', NULL, 1, 'Langsung', 'Nia Kurnia', '', 'Mobil', 'R 7001 GH', 4, 'Cuci Premium Mobil', '55000.00', '2026-12-17', '16:00:00', 'Dibatalkan', 'Belum Bayar', 'Pelanggan tidak jadi mencuci', '2026-12-18 10:02:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelanggan','petugas') NOT NULL DEFAULT 'pelanggan',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `no_telepon`, `password`, `role`, `dibuat_pada`) VALUES
(1, 'Petugas AutoWash', 'petugas1', '', '$2y$10$GZT/PcR6dQ5vEoJJv343kOsCKnQDGluPnGgFySNuraqv9Usv0ij2i', 'petugas', '2026-12-13 09:00:11'),
(2, 'Farel Saputra', 'farel', '12345678', '$2y$10$Tqk0sizmLpH.g6rO8XDstOewiMS5r4Cyy.ZnBIsEpXSKvDozIqQCW', 'pelanggan', '2026-12-13 09:06:50'),
(4, 'kevin', 'kevin', '081327665448', '$2y$10$OGVhEii16uSqbouB6YbQA.1FG/jHGGVDp.wHxEYZU./bfCjdls0mS', 'pelanggan', '2026-12-18 09:02:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `paket_layanan`
--
ALTER TABLE `paket_layanan`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `pemesanan_id` (`pemesanan_id`),
  ADD KEY `fk_pembayaran_petugas` (`petugas_id`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD UNIQUE KEY `kode_pemesanan` (`kode_pemesanan`),
  ADD KEY `fk_pemesanan_user` (`user_id`),
  ADD KEY `fk_pemesanan_petugas` (`petugas_id`),
  ADD KEY `fk_pemesanan_paket` (`paket_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `paket_layanan`
--
ALTER TABLE `paket_layanan`
  MODIFY `id_paket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pemesanan` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id_pemesanan`),
  ADD CONSTRAINT `fk_pembayaran_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `fk_pemesanan_paket` FOREIGN KEY (`paket_id`) REFERENCES `paket_layanan` (`id_paket`),
  ADD CONSTRAINT `fk_pemesanan_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pemesanan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
