-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2024 at 04:59 AM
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
-- Database: `spto`
--

-- --------------------------------------------------------

--
-- Table structure for table `transaksis`
--

CREATE TABLE `transaksis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `UserID` bigint(20) UNSIGNED NOT NULL,
  `BarangID` bigint(20) UNSIGNED NOT NULL,
  `TransaksiStatus` varchar(255) NOT NULL,
  `TransaksiJumlah` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksis`
--

INSERT INTO `transaksis` (`id`, `UserID`, `BarangID`, `TransaksiStatus`, `TransaksiJumlah`, `created_at`, `updated_at`) VALUES
(1, 8, 4, 'Accepted', 3, '2024-06-17 20:10:38', '2024-06-21 05:29:40'),
(2, 8, 4, 'Pending', 4, '2024-06-17 20:12:19', '2024-06-17 20:12:19'),
(3, 8, 4, 'Pending', 5, '2024-06-17 20:13:21', '2024-06-17 20:13:21'),
(4, 8, 4, 'Pending', 55, '2024-06-17 20:13:40', '2024-06-17 20:13:40'),
(5, 8, 4, 'Declined', 5, '2024-06-23 18:18:34', '2024-06-23 18:19:48'),
(6, 8, 4, 'Accepted', 10, '2024-06-23 18:19:06', '2024-06-23 18:19:30'),
(7, 8, 4, 'Pending', 3, '2024-06-23 19:20:36', '2024-06-23 19:20:36'),
(8, 8, 4, 'Pending', 30, '2024-06-23 19:22:21', '2024-06-23 19:22:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `transaksis`
--
ALTER TABLE `transaksis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksis_userid_foreign` (`UserID`),
  ADD KEY `transaksis_barangid_foreign` (`BarangID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaksis`
--
ALTER TABLE `transaksis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksis`
--
ALTER TABLE `transaksis`
  ADD CONSTRAINT `transaksis_barangid_foreign` FOREIGN KEY (`BarangID`) REFERENCES `barangs` (`id`),
  ADD CONSTRAINT `transaksis_userid_foreign` FOREIGN KEY (`UserID`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
