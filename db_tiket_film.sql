-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 06:25 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tiket_film`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
    `id` int NOT NULL,
    `transaksi_id` int NOT NULL,
    `jadwal_id` int NOT NULL,
    `jumlah` int NOT NULL,
    `harga_satuan` int NOT NULL,
    `subtotal` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `film`
--

CREATE TABLE `film` (
    `id` int NOT NULL,
    `judul` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
    `genre` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
    `durasi_menit` int NOT NULL,
    `rating_usia` varchar(5) COLLATE utf8mb4_general_ci NOT NULL,
    `sinopsis` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
    `id` int NOT NULL,
    `film_id` int NOT NULL,
    `studio` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
    `tanggal_tayang` date NOT NULL,
    `jam_tayang` time NOT NULL,
    `harga` int NOT NULL,
    `sisa_kursi` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
    `id` int NOT NULL,
    `kode_transaksi` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
    `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `user_id` int NOT NULL,
    `nama_pelanggan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
    `total` int NOT NULL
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
    `role` varchar(10) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pelanggan',
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
    ADD PRIMARY KEY (`id`),
    ADD KEY `transaksi_id` (`transaksi_id`),
    ADD KEY `jadwal_id` (`jadwal_id`);

--
-- Indexes for table `film`
--
ALTER TABLE `film`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
    ADD PRIMARY KEY (`id`),
    ADD KEY `film_id` (`film_id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
    ADD PRIMARY KEY (`id`),
    ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
    ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
    MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `film`
--
ALTER TABLE `film`
    MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
    MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
    MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
    MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
    ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE,
    ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`);

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
    ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
    ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
