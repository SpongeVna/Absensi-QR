-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 12:33 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi-qr`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` time DEFAULT NULL,
  `status` enum('hadir','telat','izin','alfa') DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `user_id`, `tanggal`, `waktu`, `status`, `keterangan`) VALUES
(7, 2, '2025-07-07', '00:35:21', 'hadir', ''),
(8, 4, '2025-07-06', '00:35:25', 'hadir', ''),
(9, 4, '2025-07-06', '00:35:25', 'hadir', ''),
(10, 4, '2025-07-06', '00:36:06', 'hadir', ''),
(16, 4, '2025-07-07', '00:45:37', 'telat', ''),
(17, 5, '2025-07-07', '00:46:31', 'telat', ''),
(18, 2, '2025-07-09', '12:55:39', 'hadir', NULL),
(19, 43, '2025-07-09', '15:18:16', 'hadir', ''),
(20, 23, '2025-07-09', '15:18:29', 'alfa', 'Bekerja'),
(21, 54, '2025-07-09', '15:34:37', 'hadir', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `izin_mahasiswa`
--

CREATE TABLE `izin_mahasiswa` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `file_bukti` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diterima','ditolak') DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `izin_mahasiswa`
--

INSERT INTO `izin_mahasiswa` (`id`, `user_id`, `tanggal`, `alasan`, `file_bukti`, `status`) VALUES
(1, 43, '2025-07-09', 'Bekerja Overtime', 'TEMPLATE GANCI DIESNATALIES UPB (HIMATIF) (KURANG LOGO) - Copy.jpg', 'diterima'),
(2, 43, '2025-07-09', 'Bekerja Overtime', 'TEMPLATE GANCI DIESNATALIES UPB (HIMATIF) (KURANG LOGO) - Copy.jpg', 'menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('mahasiswa','admin') DEFAULT 'mahasiswa',
  `qr_code` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `qr_code`) VALUES
(1, 'Admin Sistem', 'admin', '$2y$10$4OT9PcC..5whwM71aqTQxeLH9Op9xLvzD1F9AdZVKT7bJxgLxroQS', 'admin', NULL),
(2, 'Muhammad Ilyas Ramadhan Syarif', '312310055', '$2y$10$Zst8AXaWaNYkL02lPp3LPOz471LMx/KuwMjeT9FBRmNalr1/hSD0G', 'mahasiswa', '312310055'),
(4, 'Novitasari', '312310082', '$2y$10$XyRJKkSTKKmWe8F7D3whXeFK5Wus/Q6kDELcV4BXdD89j.p9tAl4.', 'mahasiswa', '312310082'),
(5, 'Imam Permana', '312310061', '$2y$10$ZPfvEEPgHR363ph.BIlUouyjVMs8BlSnXPsmjpH6P4ZtkUsQ0MIhu', 'mahasiswa', '312310061'),
(21, 'Bimo Haryo Wibowo', '312310147', '$2y$10$tkZqFDvqHEGZ7pyhw/RhN.AZRWHTsFsnAaJk7kP66gDyexypUev6e', 'mahasiswa', '312310147'),
(22, 'Muhammad Agisna Yudiansyah', '312310505', '$2y$10$IFj99IzAeG99F69RJj9G7.RkgAwKyV8UDzTMT.N6FwVMyIRWTxHL.', 'mahasiswa', '312310505'),
(23, 'Azaria Andani', '312310510', '$2y$10$y5ECZ6HErS2Hx3UViNEnXexGnRcmIAn8ZwWAC0CCAxvcy4x49uU8G', 'mahasiswa', '312310510'),
(24, 'Didi Nugraha', '312310530', '$2y$10$H7pQ3ZoR26iyAFnmFICj6ubRqxEZNdAIFHOOBXfp5Ue8NUWEq2Ab6', 'mahasiswa', '312310530'),
(26, 'Abdurrofi Al Mubarok Niauri', '312310552', '$2y$10$jkQxXfOUr6KmB9iobOG05u9TIiQFe1zKZuGRKVoynHb5QQm4aK7F.', 'mahasiswa', '312310552'),
(27, 'Hendra Hermawan', '312310553', '$2y$10$UUlFuGcCTGgt6aOskwTo3u7zDCuOt53PhY8X59JDJ4cPtIbOcRA9a', 'mahasiswa', '312310553'),
(28, 'Abdan Shobirin', '312310623', '$2y$10$8sRE8uXqWHpDDxke9cK7HOJQdvlVNp3OHDSH2vGfLAbnDPK.4cwuW', 'mahasiswa', '312310623'),
(29, 'Muhammad Rifqi Bayu Sasongko', '312310628', '$2y$10$x1sjYdvToMB5mInM9gOZgOS5bt0KiKTy/UpWbPYvTxJyxYF9uC89a', 'mahasiswa', '312310628'),
(30, 'Choiryatun Nisa Latansa', '312310652', '$2y$10$9klt1ZBd3npwPHgTcdffWuoA6Q9DPNzTgeojq0xjlq6S9BHMn1ILa', 'mahasiswa', '312310652'),
(31, 'Riki Wahyudin', '312310667', '$2y$10$VVyGZTOOiTC17sw55gXTTu3OgAjdlE3Gr0CoQtA4SYQ.J8v7iMn5K', 'mahasiswa', '312310667'),
(32, 'Eko Apriliyani', '312310675', '$2y$10$xQW6f4ulcKqfnDbmLkBzSOiz.jrj3RUeNWUX2lNoqA3YYIQyDdd3W', 'mahasiswa', '312310675'),
(33, 'Dennis Yulianto', '312310695', '$2y$10$rNP.hiZnL6rHzLy2pnpfzOrWDez9y5FFkMn/v9bCAk8g9KkK7d32C', 'mahasiswa', '312310695'),
(34, 'Fatsaid Winantyo', '312310698', '$2y$10$StguVnSVDfl/1L.k6hks9ebwhU5fAvbYr6OmHLhYOl.m/hPe9BiIu', 'mahasiswa', '312310698'),
(35, 'Alik Zainul Muchibin', '312310737', '$2y$10$fw1yU6T16jkYrOAk98J0D.EWE8En9b/vY4R3Q.O5BzWBn82aThEQu', 'mahasiswa', '312310737'),
(36, 'Mizzu Fauzil Adhim', '312310798', '$2y$10$W3BQKAHk8vjP2co9rTWWsucYyaq1zXB/zQWiO7psZ0DQKE0eP7wJG', 'mahasiswa', '312310798'),
(37, 'Nurfiki Faturohman', '312310811', '$2y$10$tRLayY1yMgoVteC8xI.MQu1Rz4Pl1DMCxqFnKhTUN8S09vBI9SGvK', 'mahasiswa', '312310811'),
(38, 'Muhammad Nadi Bratalin', '312110127', '$2y$10$bFrGavh1Bo0bNkiWkmS/0uIMZU05vDGbLL13yVOWqDNcgLsYghSW2', 'mahasiswa', '312110127'),
(39, 'Ajie Rafli Pamungkas', '312110429', '$2y$10$PdDXdHyDIYT6zNBEmjy68Oc.5PJjwqqFCMBuQOrRRX.8UrXpnMYJy', 'mahasiswa', '312110429'),
(40, 'Egi Febriansyah', '312310001', '$2y$10$NBjE24Dlds3EM8GhIPo30.ijLID1kz5w85M204gguIQuLENNXwQuG', 'mahasiswa', '312310001'),
(41, 'Shandy Ardiansyah', '312310009', '$2y$10$fCmeBC.V7fqFMhYmxlXIwefEVbU67pA9Esq22cGfoiIn9GaVTUIWG', 'mahasiswa', '312310009'),
(42, 'Dedi Jaelani', '312310017', '$2y$10$pyiLQ/kiO60iTsb8zEfY6elLROm7ez7BinbSwoCVCGgsS/35ZZyJu', 'mahasiswa', '312310017'),
(43, 'Rizki Aprilia Rasmana', '312310020', '$2y$10$sSsGMdjnbSDAxEXS11eDz.FfIjjyIAUQh.vmvqXVAZ8GNuknq9SRm', 'mahasiswa', '312310020'),
(44, 'Choirul Anam', '312310033', '$2y$10$klAlrIt//1nNTiyZJxWR.uOmnqXEVHikQYZU9RhVBJZVr34w9HsTC', 'mahasiswa', '312310033'),
(45, 'Ahmad Gunawan', '312310036', '$2y$10$1QfX/p5ZwmrsXt6bgIoHk.pbv7aGb16t50vpzmjSlxJAEtKK60vUS', 'mahasiswa', '312310036'),
(46, 'Muhamad Gusdean Muftar', '312310047', '$2y$10$VKBnwGYDRAm.Ufg7VfYQ1uiGNGVkw5cQ33liSvAqmjZEUsyTOPucm', 'mahasiswa', '312310047'),
(47, 'Iman Safari', '312310053', '$2y$10$E9T6feJilGdF16rjYLg7oeUy1r3GCzoxAQQTXF4j1G4a7VR5rs/JG', 'mahasiswa', '312310053'),
(48, 'Mei Rahmawati', '312310056', '$2y$10$GFlXa.ibDEMWa6cQzGBuvuSwlNz.3FxYvbdiqOYsOUHAH6s7/7bci', 'mahasiswa', '312310056'),
(49, 'Dyna Permata Sari', '312310062', '$2y$10$q2hcMo.Pv2Bb8CXic.002OfwENX3ZeG9vIW1JAei2IhXAMiFGEbfG', 'mahasiswa', '312310062'),
(50, 'Hendrawan Oktavianto', '312310069', '$2y$10$PGl5cyUWkhdHjW2UV8pHde.fW3CqRwWVB2ydJr556u1PtvLyGKUb2', 'mahasiswa', '312310069'),
(51, 'Ridho Rahmat Ibrahim', '312310085', '$2y$10$5LU.y.RItJY8.acya5pH3ep4FhwBERtexTZ.CHKGHPWlGzKeBb4US', 'mahasiswa', '312310085'),
(52, 'Ghalih Raka Widhitomo', '312310092', '$2y$10$kNpKSm3CjJ7jADXR5iVRseX9YRV.VZ4/j/ecqQYL23ioBbDrWzbaW', 'mahasiswa', '312310092'),
(53, 'Bimo Haryo  Wibowo', '312310174', '$2y$10$TfPUCa/HX2c.COH/HWBzQ.N5NwK6fUFZ3wOSKlwUu4jpF833Tt1sy', 'mahasiswa', '312310174'),
(54, 'Ferlynda resty', '312310539', '$2y$10$PYPI4K2we3AC8cKc8fQcNevhV5jiZYRKXpq6pLvCGeVvixn77BfZS', 'mahasiswa', '312310539');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `izin_mahasiswa`
--
ALTER TABLE `izin_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `izin_mahasiswa`
--
ALTER TABLE `izin_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `izin_mahasiswa`
--
ALTER TABLE `izin_mahasiswa`
  ADD CONSTRAINT `izin_mahasiswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
