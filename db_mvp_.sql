-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2026 at 09:53 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_mvp_`
--

-- --------------------------------------------------------

--
-- Table structure for table `background_check`
--

CREATE TABLE `background_check` (
  `id` int NOT NULL,
  `id_kandidat` int NOT NULL,
  `jenisVerifikasi` enum('Riwayat Kerja','Ijazah Pendidikan','SKCK','Referensi Atasan') NOT NULL,
  `instansiKontak` varchar(150) NOT NULL,
  `tanggalPengecekan` date NOT NULL,
  `hasilVerifikasi` enum('Terverifikasi','Dalam Proses','Bermasalah') NOT NULL DEFAULT 'Dalam Proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `background_check`
--

INSERT INTO `background_check` (`id`, `id_kandidat`, `jenisVerifikasi`, `instansiKontak`, `tanggalPengecekan`, `hasilVerifikasi`) VALUES
(1, 1, 'Riwayat Kerja', 'PT Teknologi Nusantara', '2026-11-18', 'Terverifikasi'),
(2, 1, 'SKCK', 'Polrestabes Bandung', '2026-11-19', 'Terverifikasi'),
(3, 2, 'Ijazah Pendidikan', 'Institut Teknologi Bandung', '2026-11-20', 'Terverifikasi'),
(4, 3, 'Referensi Atasan', 'Bapak Andrea (Lead Data Analyst)', '2026-11-22', 'Dalam Proses'),
(5, 4, 'Riwayat Kerja', 'CV Kreatif Digital', '2026-11-24', 'Bermasalah');

-- --------------------------------------------------------

--
-- Table structure for table `kandidat`
--

CREATE TABLE `kandidat` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `skorTes` int NOT NULL,
  `pengalamanTahun` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kandidat`
--

INSERT INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `background_check`
--
ALTER TABLE `background_check`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bgcheck_kandidat` (`id_kandidat`);

--
-- Indexes for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `background_check`
--
ALTER TABLE `background_check`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kandidat`
--
ALTER TABLE `kandidat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `background_check`
--
ALTER TABLE `background_check`
  ADD CONSTRAINT `fk_bgcheck_kandidat` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
