-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2023 at 05:20 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_wppd`
--

-- --------------------------------------------------------

--
-- Table structure for table `ta_admin`
--

CREATE TABLE `ta_admin` (
  `admin_id` int(100) NOT NULL,
  `admin_kode` varchar(100) NOT NULL,
  `admin_nama` varchar(200) NOT NULL,
  `admin_password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ta_alternatif`
--

CREATE TABLE `ta_alternatif` (
  `alternatif_id` int(100) NOT NULL,
  `alternatif_kode` varchar(100) NOT NULL,
  `alternatif_nama` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ta_alternatif`
--

INSERT INTO `ta_alternatif` (`alternatif_id`, `alternatif_kode`, `alternatif_nama`) VALUES
(1, 'A01', 'Bangun Jembatan');

-- --------------------------------------------------------

--
-- Table structure for table `ta_faktor`
--

CREATE TABLE `ta_faktor` (
  `alternatif_kode` varchar(100) NOT NULL,
  `nilai_id` int(100) NOT NULL,
  `kriteria_kode` varchar(100) NOT NULL,
  `nilai_faktor` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ta_faktor`
--

INSERT INTO `ta_faktor` (`alternatif_kode`, `nilai_id`, `kriteria_kode`, `nilai_faktor`) VALUES
('A01', 11, 'C01', 5),
('A01', 12, 'C02', 3),
('A01', 13, 'C03', 3),
('A01', 14, 'C04', 1);


-- --------------------------------------------------------

--
-- Table structure for table `ta_kriteria`
--

CREATE TABLE `ta_kriteria` (
  `kriteria_id` int(100) NOT NULL,
  `kriteria_kode` varchar(100) NOT NULL,
  `kriteria_nama` varchar(200) NOT NULL,
  `kriteria_kategori` varchar(200) NOT NULL,
  `kriteria_bobot` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ta_kriteria`
--

INSERT INTO `ta_kriteria` (`kriteria_id`, `kriteria_kode`, `kriteria_nama`, `kriteria_kategori`, `kriteria_bobot`) VALUES
(1, 'C01', 'Anggaran', 'cost', 4),
(2, 'C02', 'Rencana Jangka Panjang Pembangunan Daerah', 'benefit', 6),
(3, 'C03', 'Tingkat Kebutuhan Mendesak', 'benefit', 10),
(4, 'C04', 'Tingkat Dampak atau Manfaat', 'benefit', 8);

-- --------------------------------------------------------

--
-- Table structure for table `ta_subkriteria`
--

CREATE TABLE `ta_subkriteria` (
  `subkriteria_id` int(100) NOT NULL,
  `subkriteria_kode` varchar(100) NOT NULL,
  `kriteria_kode` varchar(100) NOT NULL,
  `subkriteria_bobot` int(100) NOT NULL,
  `subkriteria_keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ta_subkriteria`
--

INSERT INTO `ta_subkriteria` (`subkriteria_id`, `subkriteria_kode`, `kriteria_kode`, `subkriteria_bobot`, `subkriteria_keterangan`) VALUES
(1, 'S01', 'C01', 5, '>10 miliar'),
(2, 'S02', 'C01', 3, '5-10 miliar'),
(3, 'S03', 'C01', 1, '<5 miliar'),
(4, 'S04', 'C02', 5, 'Sangat Penting'),
(5, 'S05', 'C02', 3, 'Penting'),
(6, 'S06', 'C02', 1, 'Kurang Penting'),
(7, 'S7', 'C03', 5, 'Sangat Mendesak'),
(8, 'S8', 'C03', 3, 'Mendesak'),
(9, 'S9', 'C03', 1, 'Kurang Mendesak'),
(10, 'S10', 'C04', 5, 'Sangat Besar'),
(11, 'S11', 'C04', 3, 'Besar'),
(12, 'S12', 'C04', 1, 'Kecil');


-- --------------------------------------------------------

--
-- Table structure for table `ta_user`
--

CREATE TABLE `ta_user` (
  `user_id` int(100) NOT NULL,
  `user_kode` varchar(100) NOT NULL,
  `user_nama` varchar(200) NOT NULL,
  `user_password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ta_user`
--

INSERT INTO `ta_user` (`user_id`, `user_kode`, `user_nama`, `user_password`) VALUES
(1, 'U001', 'Izra', 'izra28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ta_admin`
--
ALTER TABLE `ta_admin`
  ADD PRIMARY KEY (`admin_kode`),
  ADD UNIQUE KEY `admin_id` (`admin_id`);

--
-- Indexes for table `ta_alternatif`
--
ALTER TABLE `ta_alternatif`
  ADD PRIMARY KEY (`alternatif_kode`),
  ADD UNIQUE KEY `alternatif_id` (`alternatif_id`);

--
-- Indexes for table `ta_faktor`
--
ALTER TABLE `ta_faktor`
  ADD UNIQUE KEY `nilai_id` (`nilai_id`);

--
-- Indexes for table `ta_kriteria`
--
ALTER TABLE `ta_kriteria`
  ADD PRIMARY KEY (`kriteria_kode`),
  ADD UNIQUE KEY `kriteria_id` (`kriteria_id`);

--
-- Indexes for table `ta_subkriteria`
--
ALTER TABLE `ta_subkriteria`
  ADD PRIMARY KEY (`subkriteria_kode`),
  ADD UNIQUE KEY `subkriteria_id` (`subkriteria_id`),
  ADD KEY `ta_subkriteria_ibfk_1` (`kriteria_kode`);

--
-- Indexes for table `ta_user`
--
ALTER TABLE `ta_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ta_admin`
--
ALTER TABLE `ta_admin`
  MODIFY `admin_id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ta_alternatif`
--
ALTER TABLE `ta_alternatif`
  MODIFY `alternatif_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `ta_faktor`
--
ALTER TABLE `ta_faktor`
  MODIFY `nilai_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=287;

--
-- AUTO_INCREMENT for table `ta_kriteria`
--
ALTER TABLE `ta_kriteria`
  MODIFY `kriteria_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ta_subkriteria`
--
ALTER TABLE `ta_subkriteria`
  MODIFY `subkriteria_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ta_user`
--
ALTER TABLE `ta_user`
  MODIFY `user_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ta_subkriteria`
--
ALTER TABLE `ta_subkriteria`
  ADD CONSTRAINT `ta_subkriteria_ibfk_1` FOREIGN KEY (`kriteria_kode`) REFERENCES `ta_kriteria` (`kriteria_kode`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
