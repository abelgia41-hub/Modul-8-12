-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 04:04 PM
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
-- Database: `db_modul11`
--

-- --------------------------------------------------------

--
-- Table structure for table `t_dosen`
--

CREATE TABLE `t_dosen` (
  `idDosen` int(11) NOT NULL,
  `namaDosen` varchar(50) NOT NULL,
  `noHP` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_dosen`
--

INSERT INTO `t_dosen` (`idDosen`, `namaDosen`, `noHP`) VALUES
(1, 'Angger Binuko Paksi, M.Kom.', '00000000000'),
(2, 'Angger Binuko Paksi, M.Kom.', '1111111111111111'),
(3, 'Rahmania Kumalasari, S.Kom., M.Kom', '2222222222222222222'),
(5, 'Tri Lestariningsih, S.Kom., M.Kom', '3333333333333'),
(6, 'Tri Septianto, S.Kom., M.Kom.', '44444444444444444'),
(8, 'Dr. Nanik Nurhayati, S.Ag., M.Pd.', '008'),
(9, 'Dr. Nanik Nurhayati, S.Ag., M.Pd.', '1000');

-- --------------------------------------------------------

--
-- Table structure for table `t_mahasiswa`
--

CREATE TABLE `t_mahasiswa` (
  `npm` varchar(15) NOT NULL,
  `namaMhs` varchar(50) NOT NULL,
  `prodi` varchar(50) NOT NULL,
  `alamat` varchar(70) NOT NULL,
  `noHP` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_mahasiswa`
--

INSERT INTO `t_mahasiswa` (`npm`, `namaMhs`, `prodi`, `alamat`, `noHP`) VALUES
('0002', 'Abelgissss', 'Teknologi Informasi', 'Cilegon kota', '100'),
('02', 'Mujaer', 'Teknologi Informasi', 'Banten Kota cilegon', '110'),
('06', 'Aabel', 'Teknologi Informasi', 'banten cilegon', '13'),
('09', 'aabbel', 'Teknologi Informasi', 'cilegon banten', '15'),
('11111', 'Upet', 'Teknologi Informasi', 'Provinsi Banten kota cilegon', '19'),
('2', 'Abbelgis', 'Teknologi Informasi', 'Banten', '12'),
('253307002', 'Abelgis', 'Teknologi Informasi', 'Banten, Kota Cilegon', '15');

-- --------------------------------------------------------

--
-- Table structure for table `t_matakuliah`
--

CREATE TABLE `t_matakuliah` (
  `kodeMK` int(11) NOT NULL,
  `namaMK` varchar(70) NOT NULL,
  `sks` int(11) NOT NULL,
  `jam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_matakuliah`
--

INSERT INTO `t_matakuliah` (`kodeMK`, `namaMK`, `sks`, `jam`) VALUES
(1, 'DESAIN & PEMROGRAMAN WEB', 3, 8),
(2, 'Sistem Operasi', 3, 8),
(3, 'Sistem Komunikasi Optic', 3, 8),
(6, 'UI & UI DESIGN', 3, 10);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_dosen`
--
ALTER TABLE `t_dosen`
  ADD PRIMARY KEY (`idDosen`);

--
-- Indexes for table `t_mahasiswa`
--
ALTER TABLE `t_mahasiswa`
  ADD PRIMARY KEY (`npm`);

--
-- Indexes for table `t_matakuliah`
--
ALTER TABLE `t_matakuliah`
  ADD PRIMARY KEY (`kodeMK`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_dosen`
--
ALTER TABLE `t_dosen`
  MODIFY `idDosen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
